<?php

namespace App\Services\AiWorker;

use App\Models\VideoJob;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class AiWorkerClient
{
    public function __construct(
        private readonly ?string $baseUrl = null,
    ) {
    }

    protected function http(): PendingRequest
    {
        $baseUrl = $this->baseUrl ?? config('services.ai_worker.url') ?? env('AI_WORKER_URL');
        $timeoutSeconds = (int) env('AI_WORKER_TIMEOUT_SECONDS', 3600);

        return Http::baseUrl(rtrim((string) $baseUrl, '/'))
            ->timeout($timeoutSeconds)
            ->connectTimeout(10);
    }

    public function processFaceSwap(VideoJob $job, array $payload): array
    {
        $response = $this->http()->post('/process-face-swap', $payload);

        if (! $response->successful()) {
            throw new \RuntimeException('AI worker request failed: '.$response->status().' '.$response->body());
        }

        return (array) $response->json();
    }
}

