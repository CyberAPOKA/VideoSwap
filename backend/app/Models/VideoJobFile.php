<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoJobFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'video_job_id',
        'type',
        'path',
        'disk',
        'original_name',
        'mime_type',
        'size',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function videoJob(): BelongsTo
    {
        return $this->belongsTo(VideoJob::class);
    }
}

