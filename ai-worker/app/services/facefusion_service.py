import os
import subprocess

from app.core.config import settings
from app.schemas.face_swap import ProcessFaceSwapRequest
from app.services.file_service import FileService


class FaceFusionService:
    def __init__(self) -> None:
        self.files = FileService()

    def process(self, payload: ProcessFaceSwapRequest) -> str:
        facefusion_path = settings.facefusion_path

        if not os.path.exists(facefusion_path):
            raise FileNotFoundError(
                "FaceFusion não encontrado. Clone o projeto em ai-worker/facefusion "
                "e garanta que o arquivo exista em /app/facefusion/facefusion.py."
            )

        self.files.ensure_file_exists(payload.video_path)
        self.files.ensure_file_exists(payload.face_path)
        self.files.ensure_parent_directory(payload.output_path)
        self.files.remove_file_if_exists(payload.output_path)

        cfg = payload.settings or {}
        processors = cfg.get("processors") or ["face_swapper", "face_enhancer"]
        execution_provider = str(cfg.get("execution_provider") or settings.facefusion_execution_provider)
        output_video_fps = cfg.get("output_video_fps")
        output_video_quality = cfg.get("output_video_quality")

        cmd: list[str] = [
            "python",
            facefusion_path,
            "headless-run",
            "--source-paths",
            payload.face_path,
            "--target-path",
            payload.video_path,
            "--output-path",
            payload.output_path,
            "--processors",
            *[str(p) for p in processors],
            "--execution-providers",
            execution_provider,
        ]

        # FaceFusion já preserva FPS por padrão. Se quiser forçar, use output_video_fps.
        if output_video_fps is not None:
            cmd.extend(["--output-video-fps", str(output_video_fps)])

        if output_video_quality is not None:
            cmd.extend(["--output-video-quality", str(output_video_quality)])

        try:
            result = subprocess.run(
                cmd,
                cwd="/app/facefusion",
                capture_output=True,
                text=True,
                timeout=settings.facefusion_timeout_seconds,
            )
        except subprocess.TimeoutExpired as exc:
            raise TimeoutError(f"FaceFusion timeout após {settings.facefusion_timeout_seconds}s") from exc

        if result.returncode != 0:
            details = (result.stderr or result.stdout or "").strip()
            raise RuntimeError(f"FaceFusion falhou (code={result.returncode}). {details}")

        if not os.path.exists(payload.output_path):
            raise FileNotFoundError(f"Output não foi gerado: {payload.output_path}")

        return payload.output_path

