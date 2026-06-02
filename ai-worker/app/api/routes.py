import logging

from fastapi import APIRouter, HTTPException

from app.core.config import settings
from app.schemas.face_swap import ProcessFaceSwapRequest, ProcessFaceSwapResponse
from app.services.callback_service import CallbackService
from app.services.facefusion_service import FaceFusionService

router = APIRouter()
logger = logging.getLogger("videoswap.ai-worker")


@router.get("/")
def root():
    return {"service": "VideoSwap AI Worker", "status": "running"}


@router.get("/health")
def health():
    return {"status": "ok"}


@router.post("/process-face-swap", response_model=ProcessFaceSwapResponse)
def process_face_swap(payload: ProcessFaceSwapRequest):
    callback_base_url = payload.callback_base_url or settings.backend_internal_url
    callbacks = CallbackService(callback_base_url)
    facefusion = FaceFusionService()

    try:
        callbacks.update_progress(payload.job_id, 5)
        callbacks.update_progress(payload.job_id, 20)

        output_path = facefusion.process(payload)

        callbacks.update_progress(payload.job_id, 100)
        callbacks.completed(
            payload.job_id,
            output_video_path=output_path.replace("/var/www/storage/app/private/", "", 1)
            if output_path.startswith("/var/www/storage/app/private/")
            else output_path,
            metadata={"execution_provider": settings.facefusion_execution_provider},
        )

        return ProcessFaceSwapResponse(
            success=True,
            job_id=payload.job_id,
            output_path=output_path,
            message="Processing completed",
        )
    except Exception as exc:  # noqa: BLE001
        logger.exception("Face swap failed for job_id=%s", payload.job_id)
        try:
            callbacks.failed(payload.job_id, str(exc))
        except Exception:  # noqa: BLE001
            pass

        detail = "Falha ao processar face swap"
        if settings.app_env == "local":
            detail = f"{detail}: {exc}"

        raise HTTPException(status_code=500, detail=detail) from exc

