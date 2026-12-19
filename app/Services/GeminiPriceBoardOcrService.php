<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GeminiPriceBoardOcrService
{
    public const MIN_CONFIDENCE_THRESHOLD = 0.65;

    /**
     * Extract structured Philippine fuel prices from a stored price-board or receipt image via Gemini Vision.
     *
     * @return array{
     *     diesel: float|null,
     *     unleaded_91: float|null,
     *     premium_95: float|null,
     *     premium_97: float|null,
     *     kerosene: float|null,
     *     confidence_score: float
     * }
     */
    public function extractFromStoredImage(string $storagePath, string $disk = 'local'): array
    {
        if (! Storage::disk($disk)->exists($storagePath)) {
            throw new RuntimeException(sprintf('OCR image not found at path [%s].', $storagePath));
        }

        $bytes = Storage::disk($disk)->get($storagePath);
        if (! is_string($bytes) || $bytes === '') {
            throw new RuntimeException('Uploaded OCR image is empty.');
        }

        $mimeType = match (strtolower(pathinfo($storagePath, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return $this->extractFromImageBytes($bytes, $mimeType);
    }

    /**
     * @return array{
     *     diesel: float|null,
     *     unleaded_91: float|null,
     *     premium_95: float|null,
     *     premium_97: float|null,
     *     kerosene: float|null,
     *     confidence_score: float
     * }
     */
    public function extractFromImageBytes(string $imageBytes, string $mimeType = 'image/jpeg'): array
    {
        $apiKey = (string) config('services.gemini.api_key', '');
        if ($apiKey === '' || $apiKey === 'your_gemini_api_key_here') {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta/models'), '/');
        // Send the key in a header, never the query string, so it cannot leak into
        // exception messages, HTTP logs, or audit_logs via the request URL.
        $url = sprintf('%s/%s:generateContent', $baseUrl, $model);

        $prompt = 'Extract Philippine retail fuel prices per liter (PHP) from this gas station price pylon or receipt photo. '
            .'Return strictly valid JSON with keys: diesel, unleaded_91, premium_95, premium_97, kerosene (numeric or null if absent), '
            .'and confidence_score (float between 0.0 and 1.0). If the image is blurry or unreadable, return all grades as null and confidence_score 0.0.';

        $response = Http::timeout(25)
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $mimeType,
                                    'data' => base64_encode($imageBytes),
                                ],
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.0,
                    'responseMimeType' => 'application/json',
                ],
            ])
            ->throw();

        $rawText = (string) $response->json('candidates.0.content.parts.0.text', '');

        return $this->parseStructuredJson($rawText);
    }

    /**
     * @return array{
     *     diesel: float|null,
     *     unleaded_91: float|null,
     *     premium_95: float|null,
     *     premium_97: float|null,
     *     kerosene: float|null,
     *     confidence_score: float
     * }
     */
    public function parseStructuredJson(string $rawText): array
    {
        $cleaned = trim($rawText);
        if (str_starts_with($cleaned, '```')) {
            $cleaned = (string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $cleaned);
        }

        $decoded = json_decode($cleaned, true);
        if (! is_array($decoded)) {
            return [
                'diesel' => null,
                'unleaded_91' => null,
                'premium_95' => null,
                'premium_97' => null,
                'kerosene' => null,
                'confidence_score' => 0.0,
            ];
        }

        $normalizePrice = static function (mixed $val): ?float {
            if (! is_numeric($val)) {
                return null;
            }
            $num = round((float) $val, 2);

            return ($num >= 1.0 && $num <= 500.0) ? $num : null;
        };

        $confidence = isset($decoded['confidence_score']) && is_numeric($decoded['confidence_score'])
            ? max(0.0, min(1.0, round((float) $decoded['confidence_score'], 4)))
            : 0.0;

        return [
            'diesel' => $normalizePrice($decoded['diesel'] ?? null),
            'unleaded_91' => $normalizePrice($decoded['unleaded_91'] ?? null),
            'premium_95' => $normalizePrice($decoded['premium_95'] ?? null),
            'premium_97' => $normalizePrice($decoded['premium_97'] ?? null),
            'kerosene' => $normalizePrice($decoded['kerosene'] ?? null),
            'confidence_score' => $confidence,
        ];
    }
}
