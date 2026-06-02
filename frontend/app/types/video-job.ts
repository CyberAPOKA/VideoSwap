export type VideoJobStatus = "pending" | "processing" | "completed" | "failed";

export type VideoJobFileType = "source_video" | "source_face" | "output_video";

export interface VideoJobFile {
  id: number;
  type: VideoJobFileType | string;
  disk: string;
  path: string;
  url: string | null;
  original_name: string | null;
  mime_type: string | null;
  size: number | null;
  metadata: Record<string, unknown> | null;
  created_at: string | null;
}

export interface VideoJob {
  uuid: string;
  type: string;
  status: VideoJobStatus;
  progress: number;
  source_video_url: string | null;
  source_face_url: string | null;
  output_video_url: string | null;
  error_message: string | null;
  settings: Record<string, unknown> | null;
  metadata: Record<string, unknown> | null;
  started_at: string | null;
  completed_at: string | null;
  failed_at: string | null;
  created_at: string | null;
  updated_at: string | null;
}

