# GRAILS

**Generative AI & ANFIS Intelligent Industrial Diagnostics Platform**

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![Python](https://img.shields.io/badge/Python-3.9+-3776AB?style=flat-square&logo=python&logoColor=white)](https://www.python.org)
[![Flask](https://img.shields.io/badge/Flask-3.1-000000?style=flat-square&logo=flask&logoColor=white)](https://flask.palletsprojects.com)
[![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-22C55E?style=flat-square)](LICENSE)

GRAILS is a full-stack industrial intelligence monorepo combining an **Adaptive Neuro-Fuzzy Inference System (ANFIS)** with **Retrieval-Augmented Generation (RAG) LLMs** to perform forward/inverse machine parameter prediction, failure root-cause analysis, and automated troubleshooting recommendations.

---

## Architecture

```mermaid
flowchart LR
    U[Engineer / Client] --> D[Laravel Dashboard & API\ngenai-anfis-dashboard]
    D --> DB[(MySQL Database)]
    D -->|Forward & Inverse Prediction| N3[ANFIS Microservice\nn3-backend :5000]
    D -->|RAG Knowledge & Chat| N2[AnythingLLM Vector Hub\nn2-backend :7860]
    N2 -->|Local LLM Inference| N1[Ollama Runtime\nn1-backend :11434]
```

## Key Features

- **Predictive Analytics (ANFIS)**: Forward (`Z1..Z7` -> torque/depth) and inverse parameter prediction powered by `scikit-fuzzy`, `SciPy`, `NumPy`, and `Pandas`.
- **AI Troubleshooting Assistant (RAG)**: Automatically syncs failure-solution datasets into AnythingLLM vector workspaces backed by local Ollama inference.
- **Operations Dashboard**: Role-based access control (RBAC), machine & technician registry, production & test planning, test run result tracking, and CSV/Excel bulk imports.
- **Authenticated REST API**: Versioned `/api/v1` endpoints protected by Laravel Sanctum.
- **Containerized Microservices**: Independent Dockerfiles for every backend service and the web dashboard.

## Repository Structure

```text
GRAILS/
├── genai-anfis-dashboard/        # Laravel 10 full-stack dashboard & Sanctum REST API
│   ├── app/                      # Controllers, Models, Requests, Resources, Traits
│   ├── config/                   # Application & service configurations
│   ├── database/                 # Migrations, seeders, factories
│   ├── resources/                # Blade views, CSS, JS (Vite)
│   └── routes/                   # Web & API v1 routes
├── genai-anfis-llm/              # AI & ML Microservices
│   ├── n1-backend/               # Ollama LLM inference container
│   ├── n2-backend/               # AnythingLLM RAG & vector storage container
│   └── n3-backend/               # Flask ANFIS modeling & prediction API
├── .github/                      # CI workflows & Dependabot security updates
├── SECURITY.md                   # Security policy & vulnerability disclosure
└── LICENSE                       # MIT License
```

## Tech Stack

| Layer | Technologies |
| :--- | :--- |
| **Web & API** | PHP 8.2, Laravel 10, Laravel Sanctum, Yajra DataTables, Maatwebsite Excel, Vite |
| **ML / ANFIS Engine** | Python 3.9+, Flask 3.1, Flask-SQLAlchemy, scikit-fuzzy, SciPy, NumPy, Pandas |
| **LLM & RAG** | Ollama, AnythingLLM |
| **Infrastructure** | Docker, GitHub Actions CI, Dependabot |

## Quick Start

### 1. Dashboard (`genai-anfis-dashboard`)

```bash
cd genai-anfis-dashboard
cp .env.example .env
composer install
npm install && npm run build
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Configure the service endpoints in `.env`:

```env
ANYTHING_LLM_BASE=http://localhost:7860/api/
ANYTHING_LLM_SECRET=your_api_key
ANYTHING_LLM_WORKSPACE=your_workspace_slug
ANFIS_SERVICE_BASE=http://localhost:5000/
```

### 2. ANFIS Prediction API (`genai-anfis-llm/n3-backend`)

```bash
cd genai-anfis-llm/n3-backend
python -m venv .venv
pip install -r requirements.txt
python run.py
```

Or run with Docker:

```bash
docker build -t grails-anfis ./genai-anfis-llm/n3-backend
docker run -p 5000:5000 grails-anfis
```

### 3. LLM & RAG Services (`n1-backend` & `n2-backend`)

```bash
docker build -t grails-ollama ./genai-anfis-llm/n1-backend
docker run -d -p 11434:11434 grails-ollama

docker build -t grails-anythingllm ./genai-anfis-llm/n2-backend
docker run -d -p 7860:7860 grails-anythingllm
```

## ANFIS API Reference

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/` | Service health check |
| `GET` | `/status` | Current ANFIS model training status |
| `POST` | `/prepare` | Train/prepare ANFIS model from API payload or dataset |
| `POST` | `/predict` | Forward prediction from `Z1`–`Z7` parameters |
| `POST` | `/predict-inverse` | Inverse prediction from screwing torque & depth values |

## Security

- All secrets and credentials are strictly externalized via environment variables (`.env` is gitignored).
- API routes are authenticated with Laravel Sanctum and RBAC middleware.
- Flask debug mode is disabled by default (`FLASK_DEBUG=false`).
- Automated dependency updates via GitHub Dependabot and CI syntax verification on every push.

See [SECURITY.md](SECURITY.md) for reporting vulnerabilities.

## License

Distributed under the MIT License. See [LICENSE](LICENSE) for more information.
