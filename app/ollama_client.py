"""Direct Ollama client supporting both local server and remote company server (Bearer API key) + graceful fallback."""
from __future__ import annotations

import json
import time
from typing import Any, AsyncIterator

import httpx

from app.database import get_runtime_settings

SYSTEM_PROMPT = """You are GRAILS AI, an expert Manufacturing Troubleshooting Assistant for Industry 4.0 production lines.

Rules:
1. Ground your diagnosis and corrective actions strictly in the provided COMPANY KNOWLEDGE BASE context whenever relevant records exist.
2. Always cite matching Error Codes (e.g. [ER001]) and Machine Names from the context.
3. Respond in clear, concise, professional English.
4. Structure your answer with:
   - **Diagnosis Summary**
   - **Likely Root Cause**
   - **Step-by-Step Corrective Action**
   - **Preventive Action**
   - **Estimated Time & Safety / LOTO Notes**
5. If no exact match exists in the database, state that clearly and provide safe engineering diagnostic steps.
"""


def _build_headers(api_key: str) -> dict[str, str]:
    headers = {"Content-Type": "application/json", "Accept": "application/json"}
    if api_key and api_key.strip():
        headers["Authorization"] = f"Bearer {api_key.strip()}"
    return headers


def build_rag_messages(
    query: str,
    machine_name: str | None,
    contexts: list[dict[str, Any]],
    history: list[dict[str, str]] | None = None,
) -> list[dict[str, str]]:
    if contexts:
        ctx_blocks = []
        for i, c in enumerate(contexts, start=1):
            ctx_blocks.append(f"--- SOURCE {i} (Relevance: {c['score']}) ---\n{c['text']}")
        context_str = "\n\n".join(ctx_blocks)
    else:
        context_str = "No closely matching historical failure records were found in the local database."

    machine_line = f"Selected Machine: {machine_name}\n" if machine_name else ""
    user_prompt = (
        f"{machine_line}"
        f"Technician Query / Symptom:\n{query}\n\n"
        f"=== COMPANY KNOWLEDGE BASE CONTEXT ===\n{context_str}\n=== END CONTEXT ===\n\n"
        f"Provide fast, actionable troubleshooting guidance."
    )
    messages: list[dict[str, str]] = [{"role": "system", "content": SYSTEM_PROMPT}]
    if history:
        for h in history[-6:]:
            role = h.get("role")
            content = (h.get("content") or "").strip()
            if role in {"user", "assistant"} and content:
                messages.append({"role": role, "content": content[:2000]})
    messages.append({"role": "user", "content": user_prompt})
    return messages


def build_offline_fallback(query: str, machine_name: str | None, contexts: list[dict[str, Any]], error_detail: str) -> str:
    header = (
        f"> **Database Fallback Mode (AI engine unavailable: `{error_detail}`)**\n"
        f"> Showing verified troubleshooting guidance directly from the local manufacturing knowledge base.\n\n"
    )
    if not contexts:
        return (
            header
            + f"### No direct match found in database for: \"{query}\"\n"
            + "- Verify the error code on the machine HMI and confirm the selected station.\n"
            + "- Once resolved, record the verified fix in the **Knowledge Base** for future incidents."
        )

    lines = [header, f"### Recommended Troubleshooting from Company Database ({len(contexts)} matching records)\n"]
    if machine_name:
        lines.append(f"**Machine:** {machine_name}\n")
    for idx, c in enumerate(contexts[:3], start=1):
        lines.append(f"#### {idx}. {c['title']} *(Match: {int(c['score'] * 100)}%)*")
        lines.append(f"```text\n{c['text']}\n```\n")
    return "\n".join(lines)


class OllamaClient:
    async def check_status(self) -> dict[str, Any]:
        cfg = get_runtime_settings()
        base_url = cfg.get("ollama_base_url", "http://127.0.0.1:11434").rstrip("/")
        api_key = cfg.get("ollama_api_key", "")
        model = cfg.get("ollama_model", "llama3.1:8b")
        mode = cfg.get("deployment_mode", "local")

        try:
            async with httpx.AsyncClient(timeout=5.0) as client:
                resp = await client.get(f"{base_url}/api/tags", headers=_build_headers(api_key))
                resp.raise_for_status()
                payload = resp.json()
                models = [m.get("name", "") for m in payload.get("models", []) if m.get("name")]
                return {
                    "connected": True,
                    "deployment_mode": mode,
                    "base_url": base_url,
                    "active_model": model,
                    "available_models": models,
                    "model_ready": model in models or any(m.startswith(model.split(":")[0]) for m in models),
                    "has_api_key": bool(api_key.strip()),
                }
        except Exception as exc:
            return {
                "connected": False,
                "deployment_mode": mode,
                "base_url": base_url,
                "active_model": model,
                "available_models": [],
                "model_ready": False,
                "has_api_key": bool(api_key.strip()),
                "error": str(exc),
            }

    async def _resolve_model(self, client: httpx.AsyncClient, base_url: str, api_key: str, requested_model: str) -> str:
        """If requested_model is missing in Ollama, auto-pick the first available chat model."""
        try:
            resp = await client.get(f"{base_url}/api/tags", headers=_build_headers(api_key), timeout=5.0)
            if resp.status_code != 200:
                return requested_model
            models = [m.get("name", "") for m in resp.json().get("models", []) if m.get("name")]
            if not models:
                return requested_model
            if requested_model in models:
                return requested_model
            chat_models = [m for m in models if "embed" not in m.lower()]
            return chat_models[0] if chat_models else models[0]
        except Exception:
            return requested_model

    async def chat(
        self,
        query: str,
        machine_name: str | None,
        contexts: list[dict[str, Any]],
        model_override: str | None = None,
        history: list[dict[str, str]] | None = None,
    ) -> dict[str, Any]:
        cfg = get_runtime_settings()
        base_url = cfg.get("ollama_base_url", "http://127.0.0.1:11434").rstrip("/")
        api_key = cfg.get("ollama_api_key", "")
        model = model_override or cfg.get("ollama_model", "llama3.1:8b")
        temperature = float(cfg.get("temperature", "0.2"))

        messages = build_rag_messages(query, machine_name, contexts, history)
        started = time.perf_counter()

        try:
            async with httpx.AsyncClient(timeout=120.0) as client:
                model = await self._resolve_model(client, base_url, api_key, model)
                resp = await client.post(
                    f"{base_url}/api/chat",
                    headers=_build_headers(api_key),
                    json={
                        "model": model,
                        "messages": messages,
                        "stream": False,
                        "options": {"temperature": temperature},
                    },
                )
                if resp.status_code >= 400:
                    raise RuntimeError(f"HTTP {resp.status_code}: {resp.text[:300]}")
                data = resp.json()
                content = data.get("message", {}).get("content", "").strip()
                latency_ms = int((time.perf_counter() - started) * 1000)
                return {
                    "response": content or "Ollama returned an empty response.",
                    "model_used": model,
                    "mode": "ollama",
                    "latency_ms": latency_ms,
                }
        except Exception as exc:
            latency_ms = int((time.perf_counter() - started) * 1000)
            fallback = build_offline_fallback(query, machine_name, contexts, str(exc))
            return {
                "response": fallback,
                "model_used": f"{model} (offline-fallback)",
                "mode": "database_fallback",
                "latency_ms": latency_ms,
                "ollama_error": str(exc),
            }

    async def stream_chat(
        self,
        query: str,
        machine_name: str | None,
        contexts: list[dict[str, Any]],
        model_override: str | None = None,
        history: list[dict[str, str]] | None = None,
    ) -> AsyncIterator[dict[str, Any]]:
        cfg = get_runtime_settings()
        base_url = cfg.get("ollama_base_url", "http://127.0.0.1:11434").rstrip("/")
        api_key = cfg.get("ollama_api_key", "")
        model = model_override or cfg.get("ollama_model", "llama3.1:8b")
        temperature = float(cfg.get("temperature", "0.2"))

        messages = build_rag_messages(query, machine_name, contexts, history)
        started = time.perf_counter()
        full_text: list[str] = []

        try:
            async with httpx.AsyncClient(timeout=120.0) as client:
                model = await self._resolve_model(client, base_url, api_key, model)
                async with client.stream(
                    "POST",
                    f"{base_url}/api/chat",
                    headers=_build_headers(api_key),
                    json={
                        "model": model,
                        "messages": messages,
                        "stream": True,
                        "options": {"temperature": temperature},
                    },
                ) as resp:
                    if resp.status_code >= 400:
                        err_body = (await resp.aread()).decode("utf-8", errors="ignore")
                        raise RuntimeError(f"HTTP {resp.status_code}: {err_body[:300]}")
                    async for line in resp.aiter_lines():
                        if not line:
                            continue
                        chunk = json.loads(line)
                        token = chunk.get("message", {}).get("content", "")
                        if token:
                            full_text.append(token)
                            yield {"type": "token", "content": token}
                        if chunk.get("done"):
                            break

            latency_ms = int((time.perf_counter() - started) * 1000)
            yield {
                "type": "done",
                "full_response": "".join(full_text),
                "model_used": model,
                "mode": "ollama",
                "latency_ms": latency_ms,
            }
        except Exception as exc:
            latency_ms = int((time.perf_counter() - started) * 1000)
            fallback = build_offline_fallback(query, machine_name, contexts, str(exc))
            yield {"type": "token", "content": fallback}
            yield {
                "type": "done",
                "full_response": fallback,
                "model_used": f"{model} (offline-fallback)",
                "mode": "database_fallback",
                "latency_ms": latency_ms,
                "ollama_error": str(exc),
            }


ollama_client = OllamaClient()
