from __future__ import annotations

import json
import pickle
from pathlib import Path
from typing import Any

import numpy as np
import pandas as pd
from sklearn.metrics import mean_squared_error, r2_score
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler

from app.config import MODEL_DIR, UPLOAD_DIR
from app.database import db_session, row_to_dict, utc_now

# Engineering specification bounds per parameter family
DEFAULT_ENGINEERING_SPECS: dict[str, tuple[float, float, str]] = {
    "screwingtorque": (0.81, 0.99, "Nm"),
    "screwingdepth": (7.95, 8.95, "mm"),
}


def _numpy_kmeans(X: np.ndarray, k: int, n_iter: int = 20, seed: int = 42) -> tuple[np.ndarray, np.ndarray]:
    """Pure-NumPy K-Means++ clustering to initialize ANFIS Layer 1 premise centers without OpenMP deadlocks."""
    rng = np.random.default_rng(seed)
    n_samples = X.shape[0]
    centers = np.empty((k, X.shape[1]), dtype=float)
    centers[0] = X[rng.integers(0, n_samples)]

    for i in range(1, k):
        dists = np.min(np.sum((X[:, None, :] - centers[None, :i, :]) ** 2, axis=2), axis=1)
        probs = dists / (np.sum(dists) + 1e-12)
        centers[i] = X[rng.choice(n_samples, p=probs)]

    labels = np.zeros(n_samples, dtype=int)
    for _ in range(n_iter):
        dists = np.sum((X[:, None, :] - centers[None, :, :]) ** 2, axis=2)
        new_labels = np.argmin(dists, axis=1)
        if np.array_equal(new_labels, labels):
            break
        labels = new_labels
        for j in range(k):
            pts = X[labels == j]
            if len(pts) > 0:
                centers[j] = pts.mean(axis=0)
    return centers, labels


class TakagiSugenoANFIS:
    """
    5-Layer Adaptive Neuro-Fuzzy Inference System (Jang, 1993):
      Layer 1: Gaussian Membership Functions  mu(x) = exp(-0.5 * ((x - c) / sigma)^2)
      Layer 2: Rule Firing Strength           w_r = prod_i mu_{r,i}(x_i)
      Layer 3: Normalized Firing Strength     w_bar_r = w_r / sum_k w_k
      Layer 4: First-Order Sugeno Consequent  f_r(x) = p_{r,0} + sum_i p_{r,i} * x_i
      Layer 5: Weighted Output Summation      y_hat = sum_r w_bar_r * f_r(x)

    Hybrid Learning: Ridge LSE (forward pass) + Gradient Descent (backward pass).
    """

    def __init__(self, n_rules: int = 6, epochs: int = 25, lr: float = 0.015, l2_reg: float = 1e-3, random_state: int = 42):
        self.n_rules = n_rules
        self.epochs = epochs
        self.lr = lr
        self.l2_reg = l2_reg
        self.random_state = random_state

        self.x_scaler = StandardScaler()
        self.y_scaler = StandardScaler()
        self.centers: np.ndarray | None = None
        self.sigmas: np.ndarray | None = None
        self.consequents: np.ndarray | None = None
        self.loss_history: list[float] = []

    def _layer1_to_3(self, X: np.ndarray) -> tuple[np.ndarray, np.ndarray, np.ndarray]:
        diff = X[:, None, :] - self.centers[None, :, :]
        sig = np.maximum(self.sigmas[None, :, :], 0.15)
        sq_dist = np.sum((diff / sig) ** 2, axis=2)
        w = np.exp(-0.5 * sq_dist / max(1.0, X.shape[1] * 0.5))
        w = np.maximum(w, 1e-12)
        w_bar = w / np.sum(w, axis=1, keepdims=True)
        return diff, w, w_bar

    def _build_design_matrix(self, X: np.ndarray, w_bar: np.ndarray) -> np.ndarray:
        n_samples, n_features = X.shape
        X_aug = np.hstack([X, np.ones((n_samples, 1))])
        return (w_bar[:, :, None] * X_aug[:, None, :]).reshape(n_samples, self.n_rules * (n_features + 1))

    def _solve_consequents_lse(self, A: np.ndarray, Y: np.ndarray) -> np.ndarray:
        reg = self.l2_reg * np.eye(A.shape[1])
        return np.linalg.solve(A.T @ A + reg, A.T @ Y)

    def fit(self, X_raw: np.ndarray, Y_raw: np.ndarray) -> "TakagiSugenoANFIS":
        X = self.x_scaler.fit_transform(X_raw)
        Y = self.y_scaler.fit_transform(Y_raw)
        n_samples, n_features = X.shape
        n_rules = min(self.n_rules, max(2, n_samples // 10))
        self.n_rules = n_rules

        self.centers, labels = _numpy_kmeans(X, n_rules, seed=self.random_state)
        self.sigmas = np.ones((n_rules, n_features), dtype=float)
        for r in range(n_rules):
            pts = X[labels == r]
            self.sigmas[r] = np.maximum(np.std(pts, axis=0), 0.35) if len(pts) > 2 else np.ones(n_features)

        self.loss_history = []
        step = self.lr
        best_loss = float("inf")
        best_state = None
        scale_factor = max(1.0, n_features * 0.5)

        for epoch in range(self.epochs):
            diff, _, w_bar = self._layer1_to_3(X)
            A = self._build_design_matrix(X, w_bar)
            self.consequents = self._solve_consequents_lse(A, Y)

            err = (A @ self.consequents) - Y
            rmse = float(np.sqrt(np.mean(err ** 2)))
            self.loss_history.append(round(rmse, 6))

            if rmse < best_loss:
                best_loss = rmse
                best_state = (self.centers.copy(), self.sigmas.copy(), self.consequents.copy())
                step = min(step * 1.05, 0.08)
            else:
                step = max(step * 0.85, 1e-4)

            if epoch == self.epochs - 1:
                break

            X_aug = np.hstack([X, np.ones((n_samples, 1))])
            P = self.consequents.reshape(n_rules, n_features + 1, -1)
            f_rules = np.einsum("nd,rdm->nrm", X_aug, P)
            dL_dwbar = np.einsum("nm,nrm->nr", err, f_rules) * (2.0 / (n_samples * Y.shape[1]))
            dL_dlogw = w_bar * (dL_dwbar - np.sum(w_bar * dL_dwbar, axis=1, keepdims=True))

            sig = np.maximum(self.sigmas[None, :, :], 0.15)
            grad_c = np.clip(np.sum(dL_dlogw[:, :, None] * (diff / (scale_factor * (sig ** 2))), axis=0), -1.0, 1.0)
            grad_s = np.clip(np.sum(dL_dlogw[:, :, None] * ((diff ** 2) / (scale_factor * (sig ** 3))), axis=0), -1.0, 1.0)

            self.centers -= step * grad_c
            self.sigmas = np.clip(self.sigmas - step * grad_s, 0.2, 5.0)

        if best_state is not None:
            self.centers, self.sigmas, self.consequents = best_state
        return self

    def predict(self, X_raw: np.ndarray) -> tuple[np.ndarray, np.ndarray]:
        X = self.x_scaler.transform(X_raw)
        _, _, w_bar = self._layer1_to_3(X)
        A = self._build_design_matrix(X, w_bar)
        Y_hat = self.y_scaler.inverse_transform(A @ self.consequents)
        return Y_hat, w_bar


def _resolve_spec_bounds(col_name: str, stats: dict[str, float]) -> dict[str, Any]:
    low_name = col_name.lower()
    for prefix, (smin, smax, unit) in DEFAULT_ENGINEERING_SPECS.items():
        if low_name.startswith(prefix):
            return {"spec_min": smin, "spec_max": smax, "unit": unit, "source": "engineering_spec"}
    return {
        "spec_min": stats["min"],
        "spec_max": stats["max"],
        "unit": "mm" if low_name.startswith("z") else "",
        "source": "dataset_range",
    }


def _recommended_error_code(col_name: str) -> tuple[str, int]:
    low = col_name.lower()
    if "torque" in low:
        return "ER001", 1
    if "depth" in low or low.startswith("z"):
        return "ER002", 2
    return "ER001", 1


class PredictiveEngine:
    def _model_path(self, dataset_id: int) -> Path:
        return MODEL_DIR / f"dataset_{dataset_id}_anfis.pkl"

    def _load_dataframe(self, filename: str) -> pd.DataFrame:
        file_path = UPLOAD_DIR / filename
        if not file_path.exists():
            raise FileNotFoundError(f"Dataset file not found: {filename}")
        df = pd.read_excel(file_path) if file_path.suffix.lower() in {".xlsx", ".xls"} else pd.read_csv(file_path)
        df = df.dropna(axis=1, how="all").dropna(how="all")
        df.columns = [str(c).strip() for c in df.columns]
        return df

    def train_dataset(
        self,
        dataset_id: int,
        input_columns: list[str] | None = None,
        output_columns: list[str] | None = None,
        n_rules: int = 6,
        epochs: int = 25,
    ) -> dict[str, Any]:
        with db_session() as conn:
            row = conn.execute("SELECT * FROM datasets WHERE id = ?", (dataset_id,)).fetchone()
            if not row:
                raise ValueError(f"Dataset {dataset_id} not found")
            ds = row_to_dict(row)

        df = self._load_dataframe(ds["filename"])
        in_cols = input_columns or ds["input_columns"]
        out_cols = output_columns or ds["output_columns"]

        missing = [c for c in in_cols + out_cols if c not in df.columns]
        if missing:
            raise ValueError(f"Missing columns in dataset: {missing}")

        clean_df = df[in_cols + out_cols].apply(pd.to_numeric, errors="coerce").dropna()
        if len(clean_df) < 12:
            raise ValueError("At least 12 valid numeric rows are required to train ANFIS.")

        X = clean_df[in_cols].values
        Y = clean_df[out_cols].values
        X_tr, X_te, Y_tr, Y_te = train_test_split(X, Y, test_size=0.2, random_state=42)

        forward_anfis = TakagiSugenoANFIS(n_rules=n_rules, epochs=epochs, lr=0.015, l2_reg=1e-3).fit(X_tr, Y_tr)
        Y_pred, _ = forward_anfis.predict(X_te)

        inverse_anfis = TakagiSugenoANFIS(n_rules=n_rules, epochs=epochs, lr=0.015, l2_reg=1e-3).fit(Y_tr, X_tr)
        X_pred, _ = inverse_anfis.predict(Y_te)

        feature_stats: dict[str, dict[str, Any]] = {}
        for col in in_cols + out_cols:
            series = clean_df[col]
            base = {
                "min": round(float(series.min()), 4),
                "max": round(float(series.max()), 4),
                "mean": round(float(series.mean()), 4),
                "median": round(float(series.median()), 4),
            }
            feature_stats[col] = {**base, **_resolve_spec_bounds(col, base)}

        metrics = {
            "algorithm": "5-Layer Takagi-Sugeno ANFIS (Hybrid LSE + Gradient Descent)",
            "n_rules": forward_anfis.n_rules,
            "epochs": epochs,
            "membership_function": "Gaussian (Adaptive Centers & Sigmas)",
            "forward_r2": round(float(r2_score(Y_te, Y_pred, multioutput="uniform_average")), 4),
            "forward_rmse": round(float(np.sqrt(mean_squared_error(Y_te, Y_pred))), 4),
            "forward_initial_loss": forward_anfis.loss_history[0] if forward_anfis.loss_history else None,
            "forward_final_loss": forward_anfis.loss_history[-1] if forward_anfis.loss_history else None,
            "inverse_r2": round(float(r2_score(X_te, X_pred, multioutput="uniform_average")), 4),
            "inverse_rmse": round(float(np.sqrt(mean_squared_error(X_te, X_pred))), 4),
            "train_rows": int(len(X_tr)),
            "test_rows": int(len(X_te)),
            "feature_stats": feature_stats,
        }

        bundle = {
            "dataset_id": dataset_id,
            "input_columns": in_cols,
            "output_columns": out_cols,
            "forward_anfis": forward_anfis,
            "inverse_anfis": inverse_anfis,
            "feature_stats": feature_stats,
            "metrics": metrics,
        }
        with open(self._model_path(dataset_id), "wb") as f:
            pickle.dump(bundle, f)

        with db_session() as conn:
            conn.execute(
                """
                UPDATE datasets
                SET input_columns_json = ?, output_columns_json = ?, row_count = ?,
                    metrics_json = ?, is_trained = 1, updated_at = ?
                WHERE id = ?
                """,
                (json.dumps(in_cols), json.dumps(out_cols), len(clean_df), json.dumps(metrics), utc_now(), dataset_id),
            )

        return {"dataset_id": dataset_id, "input_columns": in_cols, "output_columns": out_cols, "metrics": metrics}

    def _load_bundle(self, dataset_id: int) -> dict[str, Any]:
        path = self._model_path(dataset_id)
        if not path.exists():
            self.train_dataset(dataset_id)
        with open(path, "rb") as f:
            return pickle.load(f)

    def _evaluate_specs(self, values_map: dict[str, float], stats: dict[str, dict[str, Any]]) -> list[dict[str, Any]]:
        alerts = []
        for col, val in values_map.items():
            s = stats[col]
            smin, smax = float(s["spec_min"]), float(s["spec_max"])
            if val < smin or val > smax:
                direction = "LOW" if val < smin else "HIGH"
                deviation = round(val - smin, 4) if val < smin else round(val - smax, 4)
                err_code, failure_id = _recommended_error_code(col)
                unit = s.get("unit", "")
                alerts.append({
                    "parameter": col,
                    "predicted": val,
                    "spec_min": smin,
                    "spec_max": smax,
                    "unit": unit,
                    "direction": direction,
                    "deviation": deviation,
                    "error_code": err_code,
                    "failure_id": failure_id,
                    "message": f"{col} = {val} {unit} ({direction} — spec {smin}..{smax})".strip(),
                })
        return alerts

    def predict_forward(self, dataset_id: int, values: dict[str, float]) -> dict[str, Any]:
        bundle = self._load_bundle(dataset_id)
        in_cols, out_cols, stats = bundle["input_columns"], bundle["output_columns"], bundle["feature_stats"]

        x_row = np.array([[float(values.get(col, stats[col]["mean"])) for col in in_cols]])
        y_pred_arr, w_bar = bundle["forward_anfis"].predict(x_row)
        predictions = {col: round(float(val), 4) for col, val in zip(out_cols, y_pred_arr[0])}
        alerts = self._evaluate_specs(predictions, stats)

        return {
            "dataset_id": dataset_id,
            "algorithm": "5-Layer Takagi-Sugeno ANFIS",
            "mode": "forward",
            "inputs": {col: round(float(values.get(col, stats[col]["mean"])), 4) for col in in_cols},
            "predictions": predictions,
            "specs": {col: {"min": stats[col]["spec_min"], "max": stats[col]["spec_max"], "unit": stats[col].get("unit", "")} for col in out_cols},
            "rule_activations": [round(float(v), 4) for v in w_bar[0]],
            "status": "OUT_OF_SPEC" if alerts else "IN_SPEC",
            "out_of_spec_count": len(alerts),
            "anomalies": alerts,
        }

    def predict_inverse(self, dataset_id: int, values: dict[str, float]) -> dict[str, Any]:
        bundle = self._load_bundle(dataset_id)
        in_cols, out_cols, stats = bundle["input_columns"], bundle["output_columns"], bundle["feature_stats"]

        y_row = np.array([[float(values.get(col, stats[col]["mean"])) for col in out_cols]])
        x_pred_arr, w_bar = bundle["inverse_anfis"].predict(y_row)
        recommended_inputs = {col: round(float(val), 4) for col, val in zip(in_cols, x_pred_arr[0])}
        alerts = self._evaluate_specs(recommended_inputs, stats)

        return {
            "dataset_id": dataset_id,
            "algorithm": "5-Layer Takagi-Sugeno ANFIS",
            "mode": "inverse",
            "target_outputs": {col: round(float(values.get(col, stats[col]["mean"])), 4) for col in out_cols},
            "recommended_inputs": recommended_inputs,
            "specs": {col: {"min": stats[col]["spec_min"], "max": stats[col]["spec_max"], "unit": stats[col].get("unit", "")} for col in in_cols},
            "rule_activations": [round(float(v), 4) for v in w_bar[0]],
            "status": "OUT_OF_SPEC" if alerts else "IN_SPEC",
            "out_of_spec_count": len(alerts),
            "anomalies": alerts,
        }


predictive_engine = PredictiveEngine()
