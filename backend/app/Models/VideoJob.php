<?php

namespace App\Models;

use App\Enums\VideoJobStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class VideoJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'type',
        'status',
        'progress',
        'source_video_path',
        'source_face_path',
        'output_video_path',
        'error_message',
        'settings',
        'metadata',
        'started_at',
        'completed_at',
        'failed_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $job) {
            if (blank($job->uuid)) {
                $job->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function files(): HasMany
    {
        return $this->hasMany(VideoJobFile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusEnum(): Attribute
    {
        return Attribute::make(
            get: fn (): ?VideoJobStatus => VideoJobStatus::tryFrom((string) $this->status),
        );
    }

    public function markAsProcessing(): void
    {
        $this->forceFill([
            'status' => VideoJobStatus::PROCESSING->value,
            'started_at' => Carbon::now(),
            'failed_at' => null,
            'completed_at' => null,
            'error_message' => null,
        ])->save();
    }

    public function markAsCompleted(string $outputPath): void
    {
        $this->forceFill([
            'status' => VideoJobStatus::COMPLETED->value,
            'progress' => 100,
            'output_video_path' => $outputPath,
            'completed_at' => Carbon::now(),
            'failed_at' => null,
            'error_message' => null,
        ])->save();
    }

    public function markAsFailed(string $message): void
    {
        $this->forceFill([
            'status' => VideoJobStatus::FAILED->value,
            'failed_at' => Carbon::now(),
            'error_message' => $message,
        ])->save();
    }

    public function updateProgress(int $progress): void
    {
        $progress = max(0, min(100, $progress));

        $this->forceFill([
            'progress' => $progress,
        ])->save();
    }
}

