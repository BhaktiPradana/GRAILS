# GRAILS 4.0 — Smart Manufacturing & Autonomous Diagnostics Platform

[![Python](https://img.shields.io/badge/Python-3.11+-3776AB?style=flat-square&logo=python&logoColor=white)](https://www.python.org)
[![FastAPI](https://img.shields.io/badge/FastAPI-0.115+-009688?style=flat-square&logo=fastapi&logoColor=white)](https://fastapi.tiangolo.com)
[![ANFIS](https://img.shields.io/badge/ANFIS-5--Layer%20Takagi--Sugeno-0284C7?style=flat-square)](app/predictive_engine.py)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat-square&logo=docker&logoColor=white)](Dockerfile)
[![License: MIT](https://img.shields.io/badge/License-MIT-10B981?style=flat-square)](LICENSE)

**GRAILS 4.0** is a unified Industry 4.0 manufacturing intelligence platform combining a **5-Layer Takagi-Sugeno ANFIS (Adaptive Neuro-Fuzzy Inference System)** with **Hybrid RAG & local/enterprise Ollama AI** for rapid 1-click fault resolution, progressive escalation, and real-time out-of-spec detection.

---

## Core Capabilities

- **1-Click Active Issue Board & Progressive Escalation**: Operators click any machine fault card (`ER001`–`ER018`+) to launch an instant resolution pop-up without typing chat prompts. If the issue persists, one click escalates to the next distinct corrective step backed by AI and verified history.
- **5-Layer Takagi-Sugeno ANFIS Digital Twin**: True hybrid learning (Ridge Least Squares Estimation forward pass + Gradient Descent backward pass with adaptive Gaussian membership functions) for both **Forward** (`Z1..Z7` → torque/depth) and **Inverse** (`torque/depth` → `Z1..Z7`) inference, complete with automatic **Out-of-Spec Alerts** (`0.81–0.99 Nm`, `7.95–8.95 mm`).
- **Hybrid RAG Knowledge Registry**: Automatically indexes machine failures, verified solutions, and uploaded SOP/Manual documents (`.txt`, `.md`, `.csv`, `.xlsx`) with zero external vector database overhead.
- **Backend-Managed Local & Enterprise AI Switching**: Seamlessly transitions from local Ollama (`127.0.0.1:11434`) to a remote company server with Bearer API key authentication strictly via `.env` and backend configuration, with built-in database fallback resilience.

---

## Architecture

```mermaid
flowchart LR
    OP[Operator / Engineer] --> UI[GRAILS 4.0 Web Interface]
    UI --> API[FastAPI Backend :8000]
    API --> DB[(SQLite WAL Knowledge DB)]
    API --> RAG[Hybrid RAG Indexer]
    API --> ANFIS[5-Layer Takagi-Sugeno ANFIS\nForward & Inverse + Spec Alerts]
    API --> LLM[Ollama Runtime\nLocal or Company Server]
```

---

## Quick Start

### Local Development (Windows / Linux / macOS)

```bash
cp .env.example .env
pip install -r requirements.txt
python -m uvicorn app.main:app --host 127.0.0.1 --port 8000 --reload
```

Or on Windows PowerShell:

```powershell
.\start.ps1
```

Open **http://127.0.0.1:8000** in your browser (interactive OpenAPI docs at **http://127.0.0.1:8000/docs**).

### Docker Deployment (Company Server)

```bash
cp .env.example .env
# Edit .env with company OLLAMA_BASE_URL, OLLAMA_MODEL, and OLLAMA_API_KEY
docker compose up -d --build
```

---

## Security

- Secrets and API keys are strictly externalized via `.env` (gitignored) and never exposed in client-side UI.
- Runtime databases, trained binary artifacts, and uploaded files are excluded from version control.
- See [SECURITY.md](SECURITY.md) for responsible vulnerability disclosure.

## License

Distributed under the MIT License. See [LICENSE](LICENSE) for details.
