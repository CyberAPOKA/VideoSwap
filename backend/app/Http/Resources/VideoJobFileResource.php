<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $type
 * @property string $disk
 * @property string $path
 * @property string|null $original_name
 * @property string|null $mime_type
 * @property int|null $size
 * @property array|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 */
class VideoJobFileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $disk = (string) ($this->disk ?? 'local');
        $path = (string) $this->path;

        return [
            'id' => $this->id,
            'type' => $this->type,
            'disk' => $disk,
            'path' => $path,
            'url' => Storage::disk($disk)->exists($path) ? Storage::disk($disk)->url($path) : null,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'metadata' => $this->metadata,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}

