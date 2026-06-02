<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompleteVideoJobRequest;
use App\Http\Requests\FailVideoJobRequest;
use App\Http\Requests\UpdateVideoJobProgressRequest;
use App\Http\Resources\VideoJobResource;
use App\Models\VideoJob;
use App\Services\VideoJobs\VideoJobService;
use Illuminate\Http\JsonResponse;

class InternalVideoJobController extends Controller
{
    public function __construct(
        private readonly VideoJobService $videoJobService,
    ) {
    }

    public function progress(UpdateVideoJobProgressRequest $request, VideoJob $videoJob): JsonResponse
    {
        $job = $this->videoJobService->updateProgress($videoJob, (int) $request->validated('progress'));

        return (new VideoJobResource($job))->response();
    }

    public function completed(CompleteVideoJobRequest $request, VideoJob $videoJob): JsonResponse
    {
        $job = $this->videoJobService->complete(
            $videoJob,
            (string) $request->validated('output_video_path'),
            $request->validated('metadata'),
        );

        return (new VideoJobResource($job))->response();
    }

    public function failed(FailVideoJobRequest $request, VideoJob $videoJob): JsonResponse
    {
        $job = $this->videoJobService->fail($videoJob, (string) $request->validated('error_message'));

        return (new VideoJobResource($job))->response();
    }
}

