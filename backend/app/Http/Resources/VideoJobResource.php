<?php

namespace App\Http\Resources;

use App\Models\VideoJob;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin VideoJob
 */
class VideoJobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'type' => $this->type,
            'status' => $this->status,
            'progress' => $this->progress,

            'source_video_url' => null,
            'source_face_url' => null,
            'output_video_url' => $this->output_video_path ? route('video-jobs.result', $this->resource) : null,

            'error_message' => $this->error_message,
            'settings' => $this->settings,
            'metadata' => $this->metadata,
            'started_at' => $this->started_at?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'failed_at' => $this->failed_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

