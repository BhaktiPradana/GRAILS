"""End-to-end integration tests for GRAILS Next API, Hybrid RAG, and Predictive ML Engine."""
from __future__ import annotations

import os
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT))

# Use isolated test DB
os.environ["DB_PATH"] = str(ROOT / "data" / "test_grails_next.db")

from fastapi.testclient import TestClient  # noqa: E402
from app.main import app  # noqa: E402


def run_tests() -> None:
    test_db = Path(os.environ["DB_PATH"])
    if test_db.exists():
        test_db.unlink()

    with TestClient(app) as client:
        # 1. Health & Seeding
        r = client.get("/api/health")
        assert r.status_code == 200, r.text
        health = r.json()
        assert health["status"] == "ok"
        assert health["rag_chunks"] >= 18, f"Expected >=18 RAG chunks, got {health['rag_chunks']}"
        print(f"[PASS] Health & Seeding: {health}")

        # 2. Dashboard KPIs
        r = client.get("/api/dashboard/stats")
        assert r.status_code == 200
        kpis = r.json()["kpis"]
        assert kpis["machines"] == 15
        assert kpis["failures"] == 18
        assert kpis["solutions"] >= 20
        assert kpis["datasets"] >= 1
        print(f"[PASS] Dashboard KPIs: {kpis}")

        # 3. Troubleshoot RAG + Graceful Fallback (when Ollama unreachable in sandbox)
        r = client.post("/api/troubleshoot", json={"query": "ER001 screwing torque di luar batas"})
        assert r.status_code == 200, r.text
        ts = r.json()
        assert ts["sources"][0]["error_code"] == "ER001"
        assert ts["log_id"] > 0
        print(f"[PASS] Troubleshoot ER001 top match: {ts['sources'][0]['title']} (score={ts['sources'][0]['score']}, mode={ts['mode']})")

        # 4. Feedback recording
        r = client.post(f"/api/troubleshoot/{ts['log_id']}/feedback", json={"helpful": True})
        assert r.status_code == 200
        print("[PASS] Technician feedback saved")

        # 5. Add new Failure & Solution -> Auto RAG re-index
        r = client.post(
            "/api/failures",
            json={
                "code": "ER099",
                "machine_id": 1,
                "severity": "high",
                "category": "Pneumatic",
                "failure_description": "Air pressure drop on BB Screwing spindle actuator",
                "root_cause": "Leaking quick-connect fitting on manifold",
                "solution_steps": "Replace 6mm pneumatic fitting and verify 6.0 bar line pressure.",
            },
        )
        assert r.status_code == 200, r.text
        r2 = client.post("/api/troubleshoot", json={"query": "ER099 air pressure drop spindle"})
        assert r2.json()["sources"][0]["error_code"] == "ER099"
        print("[PASS] Dynamic Failure CRUD + Instant RAG Re-index")

        # 6. Upload SOP document -> Auto RAG re-index
        r = client.post(
            "/api/knowledge/upload",
            data={"title": "SOP Kalibrasi Spindle", "source_type": "sop"},
            files={"file": ("sop_spindle.md", b"# SOP Spindle\nSelalu lakukan LOTO sebelum mengganti toolbit BB Screwing.", "text/markdown")},
        )
        assert r.status_code == 200, r.text
        print(f"[PASS] SOP Upload & RAG Index: {r.json()}")

        # 7. Predictive ML Engine (Train + Forward + Inverse on real 999-row BB Screw dataset)
        ds_list = client.get("/api/datasets").json()
        ds_id = ds_list[0]["id"]
        tr = client.post(f"/api/datasets/{ds_id}/train")
        assert tr.status_code == 200, tr.text
        metrics = tr.json()["metrics"]
        print(f"[PASS] ML Training: forward_r2={metrics['forward_r2']}, inverse_r2={metrics['inverse_r2']}, rows={metrics['train_rows'] + metrics['test_rows']}")

        fwd = client.post(
            f"/api/datasets/{ds_id}/predict/forward",
            json={"values": {"Z1": 47.0, "Z2": 47.0, "Z3": 46.7, "Z4": 46.6, "Z5": 47.2, "Z6": 46.6, "Z7": 46.7}},
        )
        assert fwd.status_code == 200, fwd.text
        assert "screwingtorque1" in fwd.json()["predictions"]
        print(f"[PASS] Forward Prediction: torque1={fwd.json()['predictions']['screwingtorque1']}, depth1={fwd.json()['predictions']['screwingdepth1']}")

        inv = client.post(
            f"/api/datasets/{ds_id}/predict/inverse",
            json={"values": {"screwingtorque1": 0.82, "screwingdepth1": 8.37}},
        )
        assert inv.status_code == 200, inv.text
        assert "Z1" in inv.json()["recommended_inputs"]
        print(f"[PASS] Inverse Prediction: recommended Z1={inv.json()['recommended_inputs']['Z1']}")

        # 8. Settings update & API key masking
        st = client.put(
            "/api/settings",
            json={"deployment_mode": "company", "ollama_base_url": "https://ollama.company.local", "ollama_api_key": "secret_test_key_123456"},
        )
        assert st.status_code == 200
        st_data = st.json()
        assert st_data["deployment_mode"] == "company"
        assert st_data["has_api_key"] is True
        assert "ollama_api_key" not in st_data
        print(f"[PASS] Settings Update & Secret Masking: {st_data['ollama_api_key_masked']}")

    # Cleanup test DB
    for suffix in ["", "-shm", "-wal"]:
        p = Path(str(test_db) + suffix)
        if p.exists():
            p.unlink()
    print("\nALL TESTS PASSED SUCCESSFULLY!")


if __name__ == "__main__":
    run_tests()
