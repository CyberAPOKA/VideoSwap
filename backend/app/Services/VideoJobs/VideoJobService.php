<?php

namespace App\Services\VideoJobs;

use App\Enums\VideoJobFileType;
use App\Enums\VideoJobStatus;
use App\Enums\VideoJobType;
use App\Models\VideoJob;
use App\Models\VideoJobFile;
use App\Services\AiWorker\AiWorkerClient;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VideoJobService
{
    public function __construct(
        private readonly VideoJobStorageService $storage,
        private readonly AiWorkerClient $aiWorkerClient,
    ) {
    }

    /**
     * @param array{settings?:array|null,replace_all_faces?:bool|null} $options
     */
    public function createFaceSwapJob(UploadedFile $video, UploadedFile $face, array $options = []): VideoJob
    {
        return DB::transaction(function () use ($video, $face, $options) {
            $job = VideoJob::query()->create([
                'type' => VideoJobType::FACE_SWAP->value,
                'status' => VideoJobStatus::PENDING->value,
                'progress' => 0,
                'settings' => $options['settings'] ?? null,
                'metadata' => [
                    'replace_all_faces' => (bool) ($options['replace_all_faces'] ?? false),
                ],
            ]);

            $videoPath = $this->storage->storeVideo($job, $video);
            $facePath = $this->storage->storeFace($job, $face);
            $outputPath = $this->storage->outputVideoPath($job);

            $job->forceFill([
                'source_video_path' => $videoPath,
                'source_face_path' => $facePath,
                'output_video_path' => $outputPath,
            ])->save();

            $this->createFile($job, VideoJobFileType::SOURCE_VIDEO->value, $videoPath, $video);
            $this->createFile($job, VideoJobFileType::SOURCE_FACE->value, $facePath, $face);

            return $job;
        });
    }

    public function dispatchFaceSwapProcessing(VideoJob $job): void
    {
        $job->markAsProcessing();

        $callbackBaseUrl = env('BACKEND_INTERNAL_CALLBACK_BASE_URL');
        if (blank($callbackBaseUrl)) {
            $callbackBaseUrl = env('BACKEND_INTERNAL_URL', 'http://backend:8000/api/v1/internal');
        }

        $disk = $this->storage->disk();
        $videoAbsolutePath = Storage::disk($disk)->path((string) $job->source_video_path);
        $faceAbsolutePath = Storage::disk($disk)->path((string) $job->source_face_path);
        $outputAbsolutePath = Storage::disk($disk)->path($this->storage->outputVideoPath($job));

        $payload = [
            'job_id' => $job->uuid,
            'video_path' => $videoAbsolutePath,
            'face_path' => $faceAbsolutePath,
            'output_path' => $outputAbsolutePath,
            'callback_base_url' => (string) $callbackBaseUrl,
            'settings' => [
                'processors' => ['face_swapper', 'face_enhancer'],
                'keep_fps' => true,
                'execution_provider' => env('FACEFUSION_EXECUTION_PROVIDER', 'cpu'),
            ],
        ];

        $this->aiWorkerClient->processFaceSwap($job, $payload);
    }

    public function updateProgress(VideoJob $job, int $progress): VideoJob
    {
        $job->updateProgress($progress);

        return $job->refresh();
    }

    /**
     * @param array<string,mixed>|null $metadata
     */
    public function complete(VideoJob $job, string $outputVideoPath, ?array $metadata = null): VideoJob
    {
        $job->forceFill([
            'metadata' => array_merge($job->metadata ?? [], $metadata ?? []),
        ])->save();

        $job->markAsCompleted($outputVideoPath);

        VideoJobFile::query()->updateOrCreate(
            [
                'video_job_id' => $job->id,
                'type' => VideoJobFileType::OUTPUT_VIDEO->value,
            ],
            [
                'disk' => $this->storage->disk(),
                'path' => $outputVideoPath,
            ],
        );

        return $job->refresh();
    }

    public function fail(VideoJob $job, string $message): VideoJob
    {
        $job->markAsFailed($message);

        return $job->refresh();
    }

    private function createFile(VideoJob $job, string $type, string $path, UploadedFile $file): VideoJobFile
    {
        return VideoJobFile::query()->create([
            'video_job_id' => $job->id,
            'type' => $type,
            'disk' => $this->storage->disk(),
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'metadata' => null,
        ]);
    }
}

