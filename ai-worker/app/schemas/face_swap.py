from pydantic import BaseModel, Field


class ProcessFaceSwapRequest(BaseModel):
    job_id: str = Field(..., min_length=1)
    video_path: str = Field(..., min_length=1)
    face_path: str = Field(..., min_length=1)
    output_path: str = Field(..., min_length=1)
    callback_base_url: str | None = None
    settings: dict | None = None


class ProcessFaceSwapResponse(BaseModel):
    success: bool
    job_id: str
    output_path: str | None
    message: str

