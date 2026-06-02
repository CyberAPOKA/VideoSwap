<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\VideoJobResource;
use App\Models\VideoJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VideoJobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = VideoJob::query()
            ->latest()
            ->paginate((int) $request->integer('per_page', 20));

        return VideoJobResource::collection($jobs);
    }

    public function show(VideoJob $videoJob): VideoJobResource
    {
        return new VideoJobResource($videoJob);
    }

    public function result(VideoJob $videoJob): BinaryFileResponse
    {
        if ($videoJob->status !== 'completed' || blank($videoJob->output_video_path)) {
            abort(404);
        }

        $disk = 'local';
        $path = (string) $videoJob->output_video_path;

        if (! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        $absolutePath = Storage::disk($disk)->path($path);

        return response()->file($absolutePath, [
            'Content-Type' => 'video/mp4',
            'Content-Disposition' => 'inline; filename="videoswap-'.$videoJob->uuid.'.mp4"',
        ]);
    }
}

