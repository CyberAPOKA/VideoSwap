from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    app_env: str = "local"
    backend_internal_url: str = "http://backend:8000/api/v1/internal"

    facefusion_path: str = "/app/facefusion/facefusion.py"
    facefusion_execution_provider: str = "cpu"
    facefusion_timeout_seconds: int = 3600

    model_config = SettingsConfigDict(env_prefix="", extra="ignore")


settings = Settings()

