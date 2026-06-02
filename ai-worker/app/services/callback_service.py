import requests


class CallbackService:
    def __init__(self, callback_base_url: str):
        self.base_url = callback_base_url.rstrip("/")

    def update_progress(self, job_id: str, progress: int) -> None:
        requests.patch(
            f"{self.base_url}/video-jobs/{job_id}/progress",
            json={"progress": progress},
            timeout=30,
        ).raise_for_status()

    def completed(self, job_id: str, output_video_path: str, metadata=None) -> None:
        payload = {"output_video_path": output_video_path, "metadata": metadata or None}
        requests.patch(
            f"{self.base_url}/video-jobs/{job_id}/completed",
            json=payload,
            timeout=30,
        ).raise_for_status()

    def failed(self, job_id: str, error_message: str) -> None:
        requests.patch(
            f"{self.base_url}/video-jobs/{job_id}/failed",
            json={"error_message": error_message},
            timeout=30,
        ).raise_for_status()

