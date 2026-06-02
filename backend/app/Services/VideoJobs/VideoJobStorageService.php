<?php

namespace App\Services\VideoJobs;

use App\Models\VideoJob;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoJobStorageService
{
    public function __construct(
        private readonly string $disk = 'local',
    ) {
    }

    public function disk(): string
    {
        return $this->disk;
    }

    public function inputVideoPath(VideoJob $job, string $extension): string
    {
        $extension = ltrim($extension, '.');

        return "video-jobs/{$job->uuid}/input/video.{$extension}";
    }

    public function inputFacePath(VideoJob $job, string $extension): string
    {
        $extension = ltrim($extension, '.');

        return "video-jobs/{$job->uuid}/input/face.{$extension}";
    }

    public function outputVideoPath(VideoJob $job): string
    {
        return "video-jobs/{$job->uuid}/output/result.mp4";
    }

    public function ensureDirectories(VideoJob $job): void
    {
        Storage::disk($this->disk)->makeDirectory("video-jobs/{$job->uuid}/input");
        Storage::disk($this->disk)->makeDirectory("video-jobs/{$job->uuid}/output");
    }

    public function storeVideo(VideoJob $job, UploadedFile $file): string
    {
        $this->ensureDirectories($job);

        $ext = $file->getClientOriginalExtension() ?: 'mp4';
        $path = $this->inputVideoPath($job, $ext);

        Storage::disk($this->disk)->putFileAs(Str::beforeLast($path, '/'), $file, basename($path));

        return $path;
    }

    public function storeFace(VideoJob $job, UploadedFile $file): string
    {
        $this->ensureDirectories($job);

        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $path = $this->inputFacePath($job, $ext);

        Storage::disk($this->disk)->putFileAs(Str::beforeLast($path, '/'), $file, basename($path));

        return $path;
    }
}

