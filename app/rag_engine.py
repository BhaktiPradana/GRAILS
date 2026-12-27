"""Hybrid RAG engine combining TF-IDF cosine similarity, exact error-code/machine boosting, and chunked SOP docs."""
from __future__ import annotations

import re
from dataclasses import dataclass, asdict
from typing import Any

import numpy as np
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

from app.database import db_session


@dataclass
class KnowledgeChunk:
    chunk_id: str
    source_type: str  # "failure_solution" | "knowledge_doc" | "dataset"
    title: str
    machine_id: int | None
    machine_name: str
    error_code: str
    severity: str
    text: str
    metadata: dict[str, Any]


class HybridRAGEngine:
    """In-memory hybrid index rebuilt automatically from SQLite whenever knowledge changes."""

    def __init__(self) -> None:
        self.chunks: list[KnowledgeChunk] = []
        self.vectorizer: TfidfVectorizer | None = None
        self.matrix = None
        self.is_indexed: bool = False

    def rebuild_index(self) -> int:
        chunks: list[KnowledgeChunk] = []

        with db_session() as conn:
            # 1. Index Failures + Solutions (grouped by failure)
            failures = conn.execute(
                """
                SELECT f.id, f.code, f.machine_id, f.severity, f.category,
                       f.failure_description, f.test_parameter,
                       m.name AS machine_name, m.code AS machine_code, m.line AS machine_line
                FROM failures f
                JOIN machines m ON m.id = f.machine_id
                ORDER BY f.code ASC
                """
            ).fetchall()

            for f in failures:
                sols = conn.execute(
                    """
                    SELECT id, root_cause, solution_steps, preventive_action,
                           estimated_minutes, verified_count
                    FROM solutions
                    WHERE failure_id = ?
                    ORDER BY verified_count DESC, id ASC
                    """,
                    (f["id"],),
                ).fetchall()

                sol_lines = []
                for idx, s in enumerate(sols, start=1):
                    sol_lines.append(
                        f"Option {idx} (Verified {s['verified_count']}x, ~{s['estimated_minutes']} min):\n"
                        f"  - Root Cause: {s['root_cause'] or 'See action steps'}\n"
                        f"  - Action Steps: {s['solution_steps']}\n"
                        f"  - Preventive Action: {s['preventive_action'] or 'Standard PM'}"
                    )

                text = (
                    f"Error Code: {f['code']} | Machine: {f['machine_name']} ({f['machine_code']}, {f['machine_line']})\n"
                    f"Category: {f['category']} | Severity: {f['severity']} | Parameter: {f['test_parameter']}\n"
                    f"Problem Description: {f['failure_description']}\n"
                    + ("\n".join(sol_lines) if sol_lines else "No verified solution recorded yet.")
                )

                chunks.append(
                    KnowledgeChunk(
                        chunk_id=f"failure:{f['id']}",
                        source_type="failure_solution",
                        title=f"[{f['code']}] {f['machine_name']} — {f['failure_description'][:70]}",
                        machine_id=f["machine_id"],
                        machine_name=f["machine_name"],
                        error_code=f["code"],
                        severity=f["severity"],
                        text=text,
                        metadata={
                            "failure_id": f["id"],
                            "category": f["category"],
                            "test_parameter": f["test_parameter"],
                            "solution_count": len(sols),
                        },
                    )
                )

            # 2. Index Uploaded SOP / Manual Documents (chunked into ~900 char windows)
            docs = conn.execute(
                """
                SELECT d.id, d.title, d.source_type, d.filename, d.machine_id, d.content,
                       COALESCE(m.name, 'All Machines') AS machine_name
                FROM knowledge_docs d
                LEFT JOIN machines m ON m.id = d.machine_id
                """
            ).fetchall()

            for d in docs:
                content = d["content"].strip()
                if not content:
                    continue
                for part_idx, segment in enumerate(_chunk_text(content, chunk_size=900, overlap=150), start=1):
                    chunks.append(
                        KnowledgeChunk(
                            chunk_id=f"doc:{d['id']}:{part_idx}",
                            source_type="knowledge_doc",
                            title=f"{d['title']} (Part {part_idx})",
                            machine_id=d["machine_id"],
                            machine_name=d["machine_name"],
                            error_code="",
                            severity="info",
                            text=f"Document: {d['title']} ({d['source_type']}) | Machine: {d['machine_name']}\n{segment}",
                            metadata={"doc_id": d["id"], "filename": d["filename"], "part": part_idx},
                        )
                    )

        self.chunks = chunks
        if chunks:
            self.vectorizer = TfidfVectorizer(
                lowercase=True,
                ngram_range=(1, 2),
                stop_words="english",
                sublinear_tf=True,
            )
            self.matrix = self.vectorizer.fit_transform([c.text for c in chunks])
        else:
            self.vectorizer = None
            self.matrix = None

        self.is_indexed = True
        return len(chunks)

    def search(
        self,
        query: str,
        machine_id: int | None = None,
        top_k: int = 5,
    ) -> list[dict[str, Any]]:
        if not self.is_indexed:
            self.rebuild_index()
        if not self.chunks or self.vectorizer is None or self.matrix is None:
            return []

        q_vec = self.vectorizer.transform([query])
        scores = cosine_similarity(q_vec, self.matrix).flatten()

        query_lower = query.lower()
        code_matches = set(re.findall(r"\ber\d{2,5}\b", query_lower))
        query_tokens = set(re.findall(r"[a-z0-9_]{3,}", query_lower))

        boosted = np.zeros_like(scores)
        for idx, chunk in enumerate(self.chunks):
            score = float(scores[idx])

            # Exact error code boost (e.g., ER001)
            if chunk.error_code and chunk.error_code.lower() in code_matches:
                score += 1.25

            # Machine filter boost
            if machine_id is not None and chunk.machine_id == machine_id:
                score += 0.35

            # Exact token overlap bonus (helps Indonesian + English mixed manufacturing terms)
            text_lower = chunk.text.lower()
            overlap = sum(1 for tok in query_tokens if tok in text_lower)
            if query_tokens:
                score += 0.25 * (overlap / len(query_tokens))

            boosted[idx] = score

        top_indices = np.argsort(boosted)[::-1][:top_k]
        results = []
        for idx in top_indices:
            final_score = float(boosted[idx])
            if final_score <= 0.02:
                continue
            chunk = self.chunks[int(idx)]
            item = asdict(chunk)
            item["score"] = round(min(final_score, 1.0), 4)
            results.append(item)

        return results


def _chunk_text(text: str, chunk_size: int = 900, overlap: int = 150) -> list[str]:
    if len(text) <= chunk_size:
        return [text]
    parts = []
    start = 0
    while start < len(text):
        end = min(start + chunk_size, len(text))
        parts.append(text[start:end])
        if end == len(text):
            break
        start = max(0, end - overlap)
    return parts


rag_engine = HybridRAGEngine()
