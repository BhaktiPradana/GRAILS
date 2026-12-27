"""FastAPI application for GRAILS Next — Generative AI for Manufacturing Troubleshooting."""
from __future__ import annotations

import json
import uuid
from contextlib import asynccontextmanager
from pathlib import Path
from typing import Any

import pandas as pd
from fastapi import FastAPI, File, Form, HTTPException, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import FileResponse, StreamingResponse
from fastapi.staticfiles import StaticFiles
from pydantic import BaseModel, Field

from app.config import BASE_DIR, UPLOAD_DIR, settings
from app.database import db_session, get_runtime_settings, init_db, row_to_dict, update_runtime_settings, utc_now
from app.ollama_client import ollama_client
from app.predictive_engine import predictive_engine
from app.rag_engine import rag_engine
from app.seed import seed_database


@asynccontextmanager
async def lifespan(_: FastAPI):
    init_db()
    seed_database()
    rag_engine.rebuild_index()
    yield


app = FastAPI(
    title=settings.app_name,
    version="2.0.0",
    description="Generative AI & Predictive Troubleshooting Platform for Manufacturing (Ollama + Hybrid RAG + ML)",
    lifespan=lifespan,
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

STATIC_DIR = BASE_DIR / "static"
if STATIC_DIR.exists():
    app.mount("/static", StaticFiles(directory=str(STATIC_DIR)), name="static")


# ---------- Pydantic Schemas ----------

class TroubleshootRequest(BaseModel):
    query: str = Field(..., min_length=2)
    machine_id: int | None = None
    session_id: str | None = None
    model: str | None = None
    top_k: int | None = None
    history: list[dict[str, str]] = Field(default_factory=list)


class MachineCreate(BaseModel):
    code: str = Field(..., min_length=2)
    name: str = Field(..., min_length=2)
    line: str = "Production Line A"
    machine_type: str = "Assembly / Test"
    status: str = "operational"


class FailureCreate(BaseModel):
    code: str = Field(..., min_length=2)
    machine_id: int
    severity: str = "medium"
    category: str = "General"
    failure_description: str = Field(..., min_length=3)
    test_parameter: str = ""
    root_cause: str = ""
    solution_steps: str = ""
    preventive_action: str = ""
    estimated_minutes: int = 15


class SolutionCreate(BaseModel):
    failure_id: int
    root_cause: str = ""
    solution_steps: str = Field(..., min_length=3)
    preventive_action: str = ""
    estimated_minutes: int = 15


class FeedbackRequest(BaseModel):
    helpful: bool


class IssueResolveStepRequest(BaseModel):
    attempt: int = Field(1, ge=1)
    tried_steps: list[str] = Field(default_factory=list)
    incident_id: str | None = None
    note: str = ""


class IssueResolvedRequest(BaseModel):
    incident_id: str | None = None
    attempt: int = 1
    solution_id: int | None = None
    final_action: str = ""


class SettingsUpdate(BaseModel):
    deployment_mode: str | None = None
    ollama_base_url: str | None = None
    ollama_api_key: str | None = None
    ollama_model: str | None = None
    ollama_embed_model: str | None = None
    ollama_models_dir: str | None = None
    rag_top_k: int | None = None
    temperature: float | None = None


class TrainRequest(BaseModel):
    input_columns: list[str] | None = None
    output_columns: list[str] | None = None


class PredictRequest(BaseModel):
    values: dict[str, float]


# ---------- UI Entry ----------

@app.get("/", include_in_schema=False)
async def serve_ui():
    index_file = STATIC_DIR / "index.html"
    if index_file.exists():
        return FileResponse(str(index_file))
    return {"status": "ok", "message": "GRAILS Next API is running. Visit /docs for OpenAPI."}


# ---------- Health & Ollama ----------

@app.get("/api/health")
async def health():
    return {
        "status": "ok",
        "service": "GRAILS Next",
        "version": "2.0.0",
        "rag_chunks": len(rag_engine.chunks),
    }


@app.get("/api/ollama/status")
async def ollama_status():
    return await ollama_client.check_status()


# ---------- Dashboard Overview ----------

@app.get("/api/dashboard/stats")
async def dashboard_stats():
    with db_session() as conn:
        total_machines = conn.execute("SELECT COUNT(*) FROM machines").fetchone()[0]
        total_failures = conn.execute("SELECT COUNT(*) FROM failures").fetchone()[0]
        total_solutions = conn.execute("SELECT COUNT(*) FROM solutions").fetchone()[0]
        total_docs = conn.execute("SELECT COUNT(*) FROM knowledge_docs").fetchone()[0]
        total_datasets = conn.execute("SELECT COUNT(*) FROM datasets").fetchone()[0]
        total_logs = conn.execute("SELECT COUNT(*) FROM troubleshoot_logs").fetchone()[0]
        helpful_logs = conn.execute("SELECT COUNT(*) FROM troubleshoot_logs WHERE helpful = 1").fetchone()[0]

        by_machine = [
            dict(r)
            for r in conn.execute(
                """
                SELECT m.name, m.code, COUNT(f.id) AS failure_count
                FROM machines m
                LEFT JOIN failures f ON f.machine_id = m.id
                GROUP BY m.id
                ORDER BY failure_count DESC, m.id ASC
                LIMIT 10
                """
            ).fetchall()
        ]

        by_severity = [
            dict(r)
            for r in conn.execute(
                "SELECT severity, COUNT(*) AS count FROM failures GROUP BY severity"
            ).fetchall()
        ]

        recent_logs = [
            row_to_dict(r)
            for r in conn.execute(
                """
                SELECT l.id, l.session_id, l.query, l.model_used, l.mode,
                       l.latency_ms, l.helpful, l.created_at,
                       COALESCE(m.name, 'All Machines') AS machine_name
                FROM troubleshoot_logs l
                LEFT JOIN machines m ON m.id = l.machine_id
                ORDER BY l.id DESC
                LIMIT 10
                """
            ).fetchall()
        ]

    return {
        "kpis": {
            "machines": total_machines,
            "failures": total_failures,
            "solutions": total_solutions,
            "knowledge_docs": total_docs,
            "datasets": total_datasets,
            "troubleshoot_sessions": total_logs,
            "helpful_sessions": helpful_logs,
            "rag_chunks": len(rag_engine.chunks),
        },
        "failures_by_machine": by_machine,
        "failures_by_severity": by_severity,
        "recent_logs": recent_logs,
    }


# ---------- AI Troubleshooting (RAG + Ollama) ----------

def _resolve_machine_name(machine_id: int | None) -> str | None:
    if not machine_id:
        return None
    with db_session() as conn:
        row = conn.execute("SELECT name FROM machines WHERE id = ?", (machine_id,)).fetchone()
        return row["name"] if row else None


@app.post("/api/troubleshoot")
async def troubleshoot(req: TroubleshootRequest):
    cfg = get_runtime_settings()
    top_k = req.top_k or int(cfg.get("rag_top_k", "5"))
    machine_name = _resolve_machine_name(req.machine_id)
    rag_query = req.query
    if req.history:
        last_user = next((h.get("content", "") for h in reversed(req.history) if h.get("role") == "user"), "")
        if len(req.query.split()) <= 5 and last_user:
            rag_query = f"{last_user} {req.query}"
    contexts = rag_engine.search(rag_query, machine_id=req.machine_id, top_k=top_k)

    result = await ollama_client.chat(
        query=req.query,
        machine_name=machine_name,
        contexts=contexts,
        model_override=req.model,
        history=req.history,
    )

    session_id = req.session_id or str(uuid.uuid4())[:8]
    with db_session() as conn:
        cur = conn.execute(
            """
            INSERT INTO troubleshoot_logs
            (session_id, machine_id, query, matched_sources_json, ai_response, model_used, mode, latency_ms, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            """,
            (
                session_id,
                req.machine_id,
                req.query,
                json.dumps([{"chunk_id": c["chunk_id"], "title": c["title"], "score": c["score"], "error_code": c["error_code"]} for c in contexts]),
                result["response"],
                result["model_used"],
                result["mode"],
                result["latency_ms"],
                utc_now(),
            ),
        )
        log_id = cur.lastrowid

    return {
        "log_id": log_id,
        "session_id": session_id,
        "machine_name": machine_name,
        "sources": contexts,
        **result,
    }


@app.post("/api/troubleshoot/stream")
async def troubleshoot_stream(req: TroubleshootRequest):
    cfg = get_runtime_settings()
    top_k = req.top_k or int(cfg.get("rag_top_k", "5"))
    machine_name = _resolve_machine_name(req.machine_id)
    rag_query = req.query
    if req.history:
        last_user = next((h.get("content", "") for h in reversed(req.history) if h.get("role") == "user"), "")
        if len(req.query.split()) <= 5 and last_user:
            rag_query = f"{last_user} {req.query}"
    contexts = rag_engine.search(rag_query, machine_id=req.machine_id, top_k=top_k)
    session_id = req.session_id or str(uuid.uuid4())[:8]

    async def event_generator():
        yield f"data: {json.dumps({'type': 'sources', 'sources': contexts, 'session_id': session_id})}\n\n"
        async for event in ollama_client.stream_chat(
            query=req.query,
            machine_name=machine_name,
            contexts=contexts,
            model_override=req.model,
            history=req.history,
        ):
            if event["type"] == "done":
                with db_session() as conn:
                    cur = conn.execute(
                        """
                        INSERT INTO troubleshoot_logs
                        (session_id, machine_id, query, matched_sources_json, ai_response, model_used, mode, latency_ms, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                        """,
                        (
                            session_id,
                            req.machine_id,
                            req.query,
                            json.dumps([{"chunk_id": c["chunk_id"], "title": c["title"], "score": c["score"], "error_code": c["error_code"]} for c in contexts]),
                            event["full_response"],
                            event["model_used"],
                            event["mode"],
                            event["latency_ms"],
                            utc_now(),
                        ),
                    )
                    event["log_id"] = cur.lastrowid
            yield f"data: {json.dumps(event)}\n\n"

    return StreamingResponse(event_generator(), media_type="text/event-stream")


@app.post("/api/troubleshoot/{log_id}/feedback")
async def troubleshoot_feedback(log_id: int, req: FeedbackRequest):
    with db_session() as conn:
        row = conn.execute("SELECT id FROM troubleshoot_logs WHERE id = ?", (log_id,)).fetchone()
        if not row:
            raise HTTPException(status_code=404, detail="Log not found")
        conn.execute(
            "UPDATE troubleshoot_logs SET helpful = ? WHERE id = ?",
            (1 if req.helpful else 0, log_id),
        )
    return {"status": "ok", "log_id": log_id, "helpful": req.helpful}


# ---------- 1-Click Automated Issue Resolution & Progressive Escalation ----------

@app.post("/api/issues/{failure_id}/resolve-step")
async def resolve_issue_step(failure_id: int, req: IssueResolveStepRequest):
    with db_session() as conn:
        failure = conn.execute(
            """
            SELECT f.*, m.name AS machine_name, m.code AS machine_code, m.line AS machine_line
            FROM failures f
            JOIN machines m ON m.id = f.machine_id
            WHERE f.id = ?
            """,
            (failure_id,),
        ).fetchone()
        if not failure:
            raise HTTPException(status_code=404, detail="Issue not found")
        f = dict(failure)
        solutions = [
            dict(s)
            for s in conn.execute(
                "SELECT * FROM solutions WHERE failure_id = ? ORDER BY verified_count DESC, id ASC",
                (failure_id,),
            ).fetchall()
        ]

    incident_id = req.incident_id or f"INC-{uuid.uuid4().hex[:6].upper()}"
    db_solution = solutions[req.attempt - 1] if req.attempt <= len(solutions) else None

    rag_query = f"{f['code']} {f['machine_name']} {f['failure_description']} {f['test_parameter']}"
    contexts = rag_engine.search(rag_query, machine_id=f["machine_id"], top_k=4)

    if req.attempt == 1:
        prompt = (
            f"AUTOMATICALLY PROVIDE PRIMARY CORRECTIVE ACTION (Attempt #1) for the following production issue:\n"
            f"- Error Code: {f['code']}\n"
            f"- Machine: {f['machine_name']} ({f['machine_line']})\n"
            f"- Parameter: {f['test_parameter'] or '-'}\n"
            f"- Issue: {f['failure_description']}\n"
            + (
                f"- Primary Verified Solution in Database: Root Cause: {db_solution['root_cause']} | Action: {db_solution['solution_steps']}\n"
                if db_solution
                else ""
            )
            + "Provide concise, numbered, actionable corrective steps in English."
        )
    else:
        tried_text = "\n".join(f"  {i+1}. {t[:350]}" for i, t in enumerate(req.tried_steps)) or "  (Previous attempt did not resolve the issue)"
        next_db_hint = (
            f"\n- Next Alternative Solution #{req.attempt} in Database: Root Cause: {db_solution['root_cause']} | Action: {db_solution['solution_steps']}\n"
            if db_solution
            else "\n- All standard database solutions have been tried and the issue PERSISTS. Provide deeper engineering root-cause escalation (mechanical, sensor, calibration, electrical, or senior engineer escalation).\n"
        )
        prompt = (
            f"PROGRESSIVE ESCALATION (Attempt #{req.attempt}) — ISSUE PERSISTS AFTER PREVIOUS ATTEMPT(S):\n"
            f"- Error Code: {f['code']} | Machine: {f['machine_name']}\n"
            f"- Issue: {f['failure_description']}\n"
            f"- Previously attempted actions that FAILED:\n{tried_text}\n"
            f"{next_db_hint}"
            + (f"- Operator note: {req.note}\n" if req.note.strip() else "")
            + "DO NOT repeat previously failed steps. Provide the NEXT distinct, deeper corrective recommendation in English."
        )

    ai_result = await ollama_client.chat(
        query=prompt,
        machine_name=f["machine_name"],
        contexts=contexts,
    )

    if ai_result["mode"] == "database_fallback":
        if db_solution:
            ai_result["response"] = (
                f"### Recommended Action #{req.attempt} — [{f['code']}] {f['machine_name']}\n\n"
                f"**Root Cause:**\n{db_solution['root_cause'] or 'Identified from historical production records'}\n\n"
                f"**Corrective Steps:**\n{db_solution['solution_steps']}\n\n"
                f"**Preventive Action:**\n{db_solution['preventive_action'] or 'Inspect during scheduled preventive maintenance.'}\n\n"
                f"**Estimated Time:** ~{db_solution['estimated_minutes']} min *(Verified {db_solution['verified_count']}x)*"
            )
        else:
            ai_result["response"] = (
                f"### Technical Escalation #{req.attempt} — [{f['code']}] {f['machine_name']}\n\n"
                f"All {len(solutions)} standard database solutions have been attempted, yet the issue persists.\n\n"
                f"**Next Escalation Steps:**\n"
                f"1. Inspect sensors, wiring harnesses, and connectors linked to `{f['test_parameter'] or f['category']}`.\n"
                f"2. Verify mechanical calibration, pneumatic pressure, and power stability on **{f['machine_name']}**.\n"
                f"3. Run an ANFIS parameter check in **Predictive Twin** to verify spec compliance.\n"
                f"4. Apply Lockout/Tagout (LOTO) and escalate to Senior Maintenance Engineering."
            )

    with db_session() as conn:
        cur = conn.execute(
            """
            INSERT INTO troubleshoot_logs
            (session_id, machine_id, query, matched_sources_json, ai_response, model_used, mode, latency_ms, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            """,
            (
                incident_id,
                f["machine_id"],
                f"[AUTO #{req.attempt}] {f['code']} - {f['failure_description']}",
                json.dumps([{"chunk_id": c["chunk_id"], "title": c["title"], "score": c["score"]} for c in contexts]),
                ai_result["response"],
                ai_result["model_used"],
                ai_result["mode"],
                ai_result["latency_ms"],
                utc_now(),
            ),
        )
        log_id = cur.lastrowid

    return {
        "incident_id": incident_id,
        "log_id": log_id,
        "attempt": req.attempt,
        "total_db_solutions": len(solutions),
        "solution_id": db_solution["id"] if db_solution else None,
        "failure": f,
        "sources": contexts,
        **ai_result,
    }


@app.post("/api/issues/{failure_id}/mark-resolved")
async def mark_issue_resolved(failure_id: int, req: IssueResolvedRequest):
    with db_session() as conn:
        if req.solution_id:
            conn.execute(
                "UPDATE solutions SET verified_count = verified_count + 1, updated_at = ? WHERE id = ?",
                (utc_now(), req.solution_id),
            )
        if req.incident_id:
            conn.execute(
                "UPDATE troubleshoot_logs SET helpful = 1 WHERE session_id = ?",
                (req.incident_id,),
            )
    return {"status": "resolved", "failure_id": failure_id, "attempt": req.attempt}


# ---------- Machines, Failures & Solutions CRUD ----------

@app.get("/api/machines")
async def list_machines():
    with db_session() as conn:
        rows = conn.execute("SELECT * FROM machines ORDER BY id ASC").fetchall()
        return [dict(r) for r in rows]


@app.post("/api/machines")
async def create_machine(payload: MachineCreate):
    now = utc_now()
    try:
        with db_session() as conn:
            cur = conn.execute(
                """
                INSERT INTO machines (code, name, line, machine_type, status, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?)
                """,
                (payload.code.strip().upper(), payload.name.strip(), payload.line, payload.machine_type, payload.status, now, now),
            )
            row = conn.execute("SELECT * FROM machines WHERE id = ?", (cur.lastrowid,)).fetchone()
            return dict(row)
    except Exception as exc:
        raise HTTPException(status_code=400, detail=str(exc))


@app.get("/api/failures")
async def list_failures(machine_id: int | None = None, q: str | None = None):
    with db_session() as conn:
        sql = """
            SELECT f.*, m.name AS machine_name, m.code AS machine_code
            FROM failures f
            JOIN machines m ON m.id = f.machine_id
            WHERE 1=1
        """
        params: list[Any] = []
        if machine_id:
            sql += " AND f.machine_id = ?"
            params.append(machine_id)
        if q:
            sql += " AND (LOWER(f.code) LIKE ? OR LOWER(f.failure_description) LIKE ? OR LOWER(m.name) LIKE ?)"
            like = f"%{q.lower()}%"
            params.extend([like, like, like])
        sql += " ORDER BY f.id DESC"
        failures = [dict(r) for r in conn.execute(sql, params).fetchall()]

        for f in failures:
            sols = conn.execute(
                "SELECT * FROM solutions WHERE failure_id = ? ORDER BY verified_count DESC, id ASC",
                (f["id"],),
            ).fetchall()
            f["solutions"] = [dict(s) for s in sols]
        return failures


@app.post("/api/failures")
async def create_failure(payload: FailureCreate):
    now = utc_now()
    try:
        with db_session() as conn:
            cur = conn.execute(
                """
                INSERT INTO failures (code, machine_id, severity, category, failure_description, test_parameter, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                """,
                (
                    payload.code.strip().upper(),
                    payload.machine_id,
                    payload.severity,
                    payload.category,
                    payload.failure_description.strip(),
                    payload.test_parameter.strip(),
                    now,
                    now,
                ),
            )
            fid = cur.lastrowid
            if payload.solution_steps.strip():
                conn.execute(
                    """
                    INSERT INTO solutions (failure_id, root_cause, solution_steps, preventive_action, estimated_minutes, verified_count, created_at, updated_at)
                    VALUES (?, ?, ?, ?, ?, 1, ?, ?)
                    """,
                    (
                        fid,
                        payload.root_cause.strip(),
                        payload.solution_steps.strip(),
                        payload.preventive_action.strip(),
                        payload.estimated_minutes,
                        now,
                        now,
                    ),
                )
        rag_engine.rebuild_index()
        return {"status": "created", "id": fid, "rag_chunks": len(rag_engine.chunks)}
    except Exception as exc:
        raise HTTPException(status_code=400, detail=str(exc))


@app.post("/api/solutions")
async def create_solution(payload: SolutionCreate):
    now = utc_now()
    with db_session() as conn:
        exists = conn.execute("SELECT id FROM failures WHERE id = ?", (payload.failure_id,)).fetchone()
        if not exists:
            raise HTTPException(status_code=404, detail="Failure not found")
        cur = conn.execute(
            """
            INSERT INTO solutions (failure_id, root_cause, solution_steps, preventive_action, estimated_minutes, verified_count, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, 1, ?, ?)
            """,
            (
                payload.failure_id,
                payload.root_cause.strip(),
                payload.solution_steps.strip(),
                payload.preventive_action.strip(),
                payload.estimated_minutes,
                now,
                now,
            ),
        )
        sid = cur.lastrowid
    rag_engine.rebuild_index()
    return {"status": "created", "id": sid, "rag_chunks": len(rag_engine.chunks)}


# ---------- Knowledge Base Document Upload (SOP, Manual, CSV, MD, TXT) ----------

@app.get("/api/knowledge")
async def list_knowledge_docs():
    with db_session() as conn:
        rows = conn.execute(
            """
            SELECT d.id, d.title, d.source_type, d.filename, d.machine_id,
                   LENGTH(d.content) AS char_length, d.created_at,
                   COALESCE(m.name, 'All Machines') AS machine_name
            FROM knowledge_docs d
            LEFT JOIN machines m ON m.id = d.machine_id
            ORDER BY d.id DESC
            """
        ).fetchall()
        return [dict(r) for r in rows]


@app.post("/api/knowledge/upload")
async def upload_knowledge_doc(
    title: str = Form(...),
    source_type: str = Form("sop"),
    machine_id: int | None = Form(None),
    file: UploadFile = File(...),
):
    raw_bytes = await file.read()
    filename = Path(file.filename or "document.txt").name
    ext = Path(filename).suffix.lower()

    if ext in {".txt", ".md", ".csv", ".json", ".log"}:
        content = raw_bytes.decode("utf-8", errors="ignore")
    elif ext in {".xlsx", ".xls"}:
        tmp_path = UPLOAD_DIR / f"doc_{uuid.uuid4().hex[:8]}_{filename}"
        tmp_path.write_bytes(raw_bytes)
        df = pd.read_excel(tmp_path).dropna(how="all")
        content = df.to_csv(index=False)
    else:
        raise HTTPException(status_code=400, detail="Unsupported file format. Use .txt, .md, .csv, .json, or .xlsx")

    with db_session() as conn:
        cur = conn.execute(
            """
            INSERT INTO knowledge_docs (title, source_type, filename, machine_id, content, created_at)
            VALUES (?, ?, ?, ?, ?, ?)
            """,
            (title.strip(), source_type, filename, machine_id, content, utc_now()),
        )
        doc_id = cur.lastrowid

    total_chunks = rag_engine.rebuild_index()
    return {"status": "indexed", "id": doc_id, "filename": filename, "rag_chunks": total_chunks}


# ---------- Predictive Datasets & Forward/Inverse ML Engine ----------

@app.get("/api/datasets")
async def list_datasets():
    with db_session() as conn:
        rows = conn.execute(
            """
            SELECT d.*, COALESCE(m.name, 'General') AS machine_name
            FROM datasets d
            LEFT JOIN machines m ON m.id = d.machine_id
            ORDER BY d.id DESC
            """
        ).fetchall()
        return [row_to_dict(r) for r in rows]


@app.post("/api/datasets/upload")
async def upload_dataset(
    name: str = Form(...),
    machine_id: int | None = Form(None),
    input_columns: str = Form(""),
    output_columns: str = Form(""),
    file: UploadFile = File(...),
):
    filename = f"ds_{uuid.uuid4().hex[:8]}_{Path(file.filename or 'data.csv').name}"
    dest = UPLOAD_DIR / filename
    dest.write_bytes(await file.read())

    try:
        df = pd.read_excel(dest) if dest.suffix.lower() in {".xlsx", ".xls"} else pd.read_csv(dest)
        df = df.dropna(axis=1, how="all").dropna(how="all")
        cols = [str(c).strip() for c in df.columns]
        df.columns = cols
        if dest.suffix.lower() == ".csv":
            df.to_csv(dest, index=False)
    except Exception as exc:
        dest.unlink(missing_ok=True)
        raise HTTPException(status_code=400, detail=f"Failed to parse dataset: {exc}")

    numeric_cols = [c for c in cols if pd.api.types.is_numeric_dtype(df[c])]
    in_cols = [c.strip() for c in input_columns.split(",") if c.strip()] or numeric_cols[: max(1, len(numeric_cols) // 3)]
    out_cols = [c.strip() for c in output_columns.split(",") if c.strip()] or [c for c in numeric_cols if c not in in_cols]

    now = utc_now()
    with db_session() as conn:
        cur = conn.execute(
            """
            INSERT INTO datasets (name, machine_id, filename, columns_json, input_columns_json, output_columns_json, row_count, metrics_json, is_trained, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, '{}', 0, ?, ?)
            """,
            (name.strip(), machine_id, filename, json.dumps(cols), json.dumps(in_cols), json.dumps(out_cols), len(df), now, now),
        )
        ds_id = cur.lastrowid

    return {"status": "uploaded", "id": ds_id, "columns": cols, "input_columns": in_cols, "output_columns": out_cols, "row_count": len(df)}


@app.post("/api/datasets/{dataset_id}/train")
async def train_dataset(dataset_id: int, req: TrainRequest | None = None):
    try:
        return predictive_engine.train_dataset(
            dataset_id,
            input_columns=req.input_columns if req else None,
            output_columns=req.output_columns if req else None,
        )
    except Exception as exc:
        raise HTTPException(status_code=400, detail=str(exc))


@app.post("/api/datasets/{dataset_id}/predict/forward")
async def predict_forward(dataset_id: int, req: PredictRequest):
    try:
        return predictive_engine.predict_forward(dataset_id, req.values)
    except Exception as exc:
        raise HTTPException(status_code=400, detail=str(exc))


@app.post("/api/datasets/{dataset_id}/predict/inverse")
async def predict_inverse(dataset_id: int, req: PredictRequest):
    try:
        return predictive_engine.predict_inverse(dataset_id, req.values)
    except Exception as exc:
        raise HTTPException(status_code=400, detail=str(exc))


# ---------- Runtime Server & Ollama Settings ----------

@app.get("/api/settings")
async def get_settings():
    cfg = get_runtime_settings()
    # Mask API key when returning to UI
    masked = dict(cfg)
    raw_key = cfg.get("ollama_api_key", "")
    masked["ollama_api_key_masked"] = (raw_key[:6] + "..." + raw_key[-4:]) if len(raw_key) > 12 else ("***" if raw_key else "")
    masked["has_api_key"] = bool(raw_key.strip())
    masked.pop("ollama_api_key", None)
    return masked


@app.put("/api/settings")
async def save_settings(payload: SettingsUpdate):
    updates = {k: v for k, v in payload.model_dump().items() if v is not None}
    if "ollama_base_url" in updates:
        updates["ollama_base_url"] = str(updates["ollama_base_url"]).rstrip("/")
    update_runtime_settings(updates)
    return await get_settings()
