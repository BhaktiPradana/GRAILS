from __future__ import annotations

import os
from dataclasses import dataclass
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parent.parent
DATA_DIR = BASE_DIR / "data"
UPLOAD_DIR = DATA_DIR / "uploads"
MODEL_DIR = DATA_DIR / "models"


def _load_dotenv(env_path: Path) -> None:
    if not env_path.exists():
        return
    for raw_line in env_path.read_text(encoding="utf-8").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, _, value = line.partition("=")
        key = key.strip()
        value = value.strip().strip('"').strip("'")
        if key and key not in os.environ:
            os.environ[key] = value


_load_dotenv(BASE_DIR / ".env")


@dataclass
class Settings:
    app_name: str = os.getenv("APP_NAME", "GRAILS 4.0 — Smart Manufacturing Intelligence")
    app_env: str = os.getenv("APP_ENV", "local")
    host: str = os.getenv("APP_HOST", "127.0.0.1")
    port: int = int(os.getenv("APP_PORT", "8000"))

    ollama_base_url: str = os.getenv("OLLAMA_BASE_URL", "http://127.0.0.1:11434").rstrip("/")
    ollama_api_key: str = os.getenv("OLLAMA_API_KEY", "")
    ollama_model: str = os.getenv("OLLAMA_MODEL", "llama3.1:8b")
    ollama_embed_model: str = os.getenv("OLLAMA_EMBED_MODEL", "nomic-embed-text")
    ollama_models_dir: str = os.getenv("OLLAMA_MODELS_DIR", "")
    ollama_timeout: float = float(os.getenv("OLLAMA_TIMEOUT", "120"))

    db_path: Path = Path(os.getenv("DB_PATH", str(DATA_DIR / "grails_next.db")))
    rag_top_k: int = int(os.getenv("RAG_TOP_K", "5"))
    default_dataset_csv: Path = Path(
        os.getenv("DEFAULT_DATASET_CSV", str(DATA_DIR / "datasets" / "datasets.csv"))
    )


settings = Settings()

DATA_DIR.mkdir(parents=True, exist_ok=True)
UPLOAD_DIR.mkdir(parents=True, exist_ok=True)
MODEL_DIR.mkdir(parents=True, exist_ok=True)
