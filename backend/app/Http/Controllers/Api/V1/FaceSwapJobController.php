<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFaceSwapJobRequest;
use App\Http\Resources\VideoJobResource;
use App\Services\VideoJobs\VideoJobService;
use Illuminate\Http\JsonResponse;

class FaceSwapJobController extends Controller
{
    public function __construct(
        private readonly VideoJobService $videoJobService,
    ) {
    }

    public function store(StoreFaceSwapJobRequest $request): JsonResponse
    {
        $job = $this->videoJobService->createFaceSwapJob(
            $request->file('video'),
            $request->file('face'),
            [
                'replace_all_faces' => $request->boolean('replace_all_faces'),
                'settings' => $request->input('settings'),
            ],
        );

        $this->videoJobService->dispatchFaceSwapProcessing($job);

        return (new VideoJobResource($job->refresh()))
            ->response()
            ->setStatusCode(201);
    }
}

