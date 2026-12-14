<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiVisionService
{
    public function isConfigured(): bool
    {
        return filled(config('services.gemini.key'));
    }

    /**
     * Send an image and prompt to Gemini and decode its JSON response.
     *
     * @return array{ok: true, data: array<string, mixed>, model: string}|array{ok: false, reason: string, status: int|null}
     */
    public function analyzeImageJson(
        string $prompt,
        string $imageBytes,
        string $mimeType,
        float $temperature = 0.2,
        int $maxOutputTokens = 900,
        string $logContext = 'SIGANA Gemini vision'
    ): array {
        if (! $this->isConfigured()) {
            return ['ok' => false, 'reason' => 'not_configured', 'status' => 503];
        }

        $primaryModel = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');
        $fallbackModels = (array) config('services.gemini.fallback_models', []);
        $candidateModels = array_values(array_unique(array_filter(array_merge([$primaryModel], $fallbackModels))));

        $payload = [
            'contents' => [[
                'parts' => [
                    ['text' => $prompt],
                    ['inline_data' => [
                        'mime_type' => $mimeType,
                        'data' => base64_encode($imageBytes),
                    ]],
                ],
            ]],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => $temperature,
                'maxOutputTokens' => $maxOutputTokens,
            ],
        ];

        $retryableStatuses = [404, 500, 502, 503, 504];
        $lastReason = 'connection';
        $lastStatus = 503;

        foreach ($candidateModels as $model) {
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($model).':generateContent';
            $response = null;

            for ($attempt = 1; $attempt <= 2; $attempt++) {
                try {
                    $response = Http::connectTimeout(8)
                        ->timeout(20)
                        ->withOptions(['force_ip_resolve' => 'v4'])
                        ->withHeaders(['x-goog-api-key' => (string) config('services.gemini.key')])
                        ->post($url, $payload);
                } catch (ConnectionException $exception) {
                    $lastReason = 'connection';
                    $lastStatus = 503;
                    Log::warning("{$logContext} connection error on model {$model}.", [
                        'attempt' => $attempt,
                        'error' => $exception->getMessage(),
                    ]);

                    if ($attempt < 2) {
                        usleep(400_000);
                        continue;
                    }

                    $response = null;
                    break;
                }

                if ($response->successful()) {
                    $text = data_get($response->json(), 'candidates.0.content.parts.0.text');
                    $decoded = is_string($text) ? json_decode($text, true) : null;

                    if (! is_array($decoded)) {
                        return ['ok' => false, 'reason' => 'invalid_json', 'status' => 422];
                    }

                    return ['ok' => true, 'data' => $decoded, 'model' => $model];
                }

                $status = $response->status();
                $lastReason = 'http';
                $lastStatus = $status;

                Log::warning("{$logContext} provider returned an unsuccessful response.", [
                    'model' => $model,
                    'status' => $status,
                    'attempt' => $attempt,
                ]);

                // Non-retryable client errors (e.g. 400, 401, 403, 429): stop immediately.
                if (! in_array($status, $retryableStatuses, true)) {
                    return ['ok' => false, 'reason' => 'http', 'status' => $status];
                }

                // If 404 (model unavailable), jump straight to next fallback model.
                if ($status === 404) {
                    break;
                }

                if ($attempt < 2) {
                    usleep(500_000);
                }
            }
        }

        return ['ok' => false, 'reason' => $lastReason, 'status' => $lastStatus];
    }
}
