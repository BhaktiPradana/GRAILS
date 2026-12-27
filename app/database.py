"""SQLite database layer with WAL mode and full relational schema for manufacturing troubleshooting."""
from __future__ import annotations

import json
import sqlite3
from contextlib import contextmanager
from datetime import datetime, timezone
from pathlib import Path
from typing import Any, Iterator

from app.config import settings


def utc_now() -> str:
    return datetime.now(timezone.utc).strftime("%Y-%m-%d %H:%M:%S")


def get_connection(db_path: Path | None = None) -> sqlite3.Connection:
    path = db_path or settings.db_path
    path.parent.mkdir(parents=True, exist_ok=True)
    conn = sqlite3.connect(str(path), check_same_thread=False)
    conn.row_factory = sqlite3.Row
    conn.execute("PRAGMA journal_mode=WAL;")
    conn.execute("PRAGMA foreign_keys=ON;")
    return conn


@contextmanager
def db_session(db_path: Path | None = None) -> Iterator[sqlite3.Connection]:
    conn = get_connection(db_path)
    try:
        yield conn
        conn.commit()
    except Exception:
        conn.rollback()
        raise
    finally:
        conn.close()


SCHEMA_SQL = """
CREATE TABLE IF NOT EXISTS machines (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT UNIQUE NOT NULL,
    name TEXT NOT NULL,
    line TEXT DEFAULT 'Production Line A',
    machine_type TEXT DEFAULT 'Assembly / Test',
    status TEXT DEFAULT 'operational',
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS failures (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT UNIQUE NOT NULL,
    machine_id INTEGER NOT NULL,
    severity TEXT DEFAULT 'medium',
    category TEXT DEFAULT 'General',
    failure_description TEXT NOT NULL,
    test_parameter TEXT DEFAULT '',
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS solutions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    failure_id INTEGER NOT NULL,
    root_cause TEXT DEFAULT '',
    solution_steps TEXT NOT NULL,
    preventive_action TEXT DEFAULT '',
    estimated_minutes INTEGER DEFAULT 15,
    verified_count INTEGER DEFAULT 1,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    FOREIGN KEY (failure_id) REFERENCES failures(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS knowledge_docs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    source_type TEXT DEFAULT 'sop',
    filename TEXT DEFAULT '',
    machine_id INTEGER,
    content TEXT NOT NULL,
    created_at TEXT NOT NULL,
    FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS datasets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    machine_id INTEGER,
    filename TEXT NOT NULL,
    columns_json TEXT NOT NULL,
    input_columns_json TEXT NOT NULL,
    output_columns_json TEXT NOT NULL,
    row_count INTEGER DEFAULT 0,
    metrics_json TEXT DEFAULT '{}',
    is_trained INTEGER DEFAULT 0,
    created_at TEXT NOT NULL,
    updated_at TEXT NOT NULL,
    FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS troubleshoot_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    session_id TEXT NOT NULL,
    machine_id INTEGER,
    query TEXT NOT NULL,
    matched_sources_json TEXT DEFAULT '[]',
    ai_response TEXT NOT NULL,
    model_used TEXT DEFAULT '',
    mode TEXT DEFAULT 'ollama',
    latency_ms INTEGER DEFAULT 0,
    helpful INTEGER,
    created_at TEXT NOT NULL,
    FOREIGN KEY (machine_id) REFERENCES machines(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS app_settings (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL,
    updated_at TEXT NOT NULL
);
"""


def init_db(db_path: Path | None = None) -> None:
    with db_session(db_path) as conn:
        conn.executescript(SCHEMA_SQL)
        defaults = {
            "deployment_mode": settings.app_env,
            "ollama_base_url": settings.ollama_base_url,
            "ollama_api_key": settings.ollama_api_key,
            "ollama_model": settings.ollama_model,
            "ollama_embed_model": settings.ollama_embed_model,
            "ollama_models_dir": settings.ollama_models_dir,
            "rag_top_k": str(settings.rag_top_k),
            "temperature": "0.2",
        }
        now = utc_now()
        for k, v in defaults.items():
            conn.execute(
                "INSERT OR IGNORE INTO app_settings (key, value, updated_at) VALUES (?, ?, ?)",
                (k, v, now),
            )


def get_runtime_settings(db_path: Path | None = None) -> dict[str, str]:
    with db_session(db_path) as conn:
        rows = conn.execute("SELECT key, value FROM app_settings").fetchall()
        return {row["key"]: row["value"] for row in rows}


def update_runtime_settings(updates: dict[str, Any], db_path: Path | None = None) -> dict[str, str]:
    now = utc_now()
    with db_session(db_path) as conn:
        for k, v in updates.items():
            if v is None:
                continue
            conn.execute(
                """
                INSERT INTO app_settings (key, value, updated_at)
                VALUES (?, ?, ?)
                ON CONFLICT(key) DO UPDATE SET value=excluded.value, updated_at=excluded.updated_at
                """,
                (k, str(v), now),
            )
    return get_runtime_settings(db_path)


def row_to_dict(row: sqlite3.Row | None) -> dict[str, Any] | None:
    if row is None:
        return None
    d = dict(row)
    for k in list(d.keys()):
        if k.endswith("_json") and isinstance(d[k], str):
            try:
                d[k[:-5]] = json.loads(d[k])
            except json.JSONDecodeError:
                d[k[:-5]] = None
    return d
