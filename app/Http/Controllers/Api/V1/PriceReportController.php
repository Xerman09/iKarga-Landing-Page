<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StorePriceReportRequest;
use App\Jobs\ProcessPriceBoardOcrJob;
use App\Models\PriceReport;
use App\Models\Station;
use App\Models\User;
use App\Services\ImageSanitizerService;
use App\Services\PriceReportPublisherService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

class PriceReportController extends Controller
{
    public function __construct(
        private readonly ImageSanitizerService $imageSanitizer,
        private readonly PriceReportPublisherService $publisher
    ) {}

    public function store(StorePriceReportRequest $request, Station $station): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->is_banned) {
            return ApiResponse::error(
                'ACCOUNT_BANNED',
                'Your account is suspended from submitting price reports.',
                403
            );
        }

        if ($station->is_deleted) {
            return ApiResponse::error('STATION_NOT_FOUND', 'Station not found.', 404);
        }

        $idempotencyKey = $request->header('Idempotency-Key');
        if (is_string($idempotencyKey) && trim($idempotencyKey) !== '') {
            $existing = PriceReport::query()
                ->where('idempotency_key', trim($idempotencyKey))
                ->first();

            // Keys are globally unique, so a key owned by someone else is a conflict.
            // Never replay another user's report.
            if ($existing !== null && ! $user->owns($existing->user_id)) {
                return ApiResponse::error(
                    'IDEMPOTENCY_KEY_CONFLICT',
                    'This Idempotency-Key has already been used. Send a new key.',
                    409
                );
            }

            if ($existing !== null) {
                return ApiResponse::success([
                    'id' => $existing->id,
                    'status' => $existing->status,
                    'points_awarded' => $existing->reward_points_awarded,
                    'idempotent_replay' => true,
                ]);
            }
        }

        $validated = $request->validated();
        $uploadedImage = $request->file('image');
        $imagePath = null;

        if ($uploadedImage instanceof UploadedFile) {
            $imagePath = $this->imageSanitizer->stripExifAndStore($uploadedImage);
        }

        $mode = (string) ($validated['mode'] ?? ($imagePath !== null ? 'photo' : 'manual'));

        $report = PriceReport::query()->create([
            'user_id' => $user->id,
            'station_id' => $station->id,
            'fuel_type' => $validated['fuel_type'] ?? null,
            'reported_price' => isset($validated['reported_price'])
                ? number_format((float) $validated['reported_price'], 2, '.', '')
                : null,
            'source' => $imagePath !== null ? 'ocr_verified' : 'crowdsourced',
            'image_path' => $imagePath,
            'status' => PriceReport::STATUS_PENDING,
            'idempotency_key' => is_string($idempotencyKey) && trim($idempotencyKey) !== ''
                ? trim($idempotencyKey)
                : null,
            'reward_points_awarded' => 0,
        ]);

        if ($imagePath !== null) {
            ProcessPriceBoardOcrJob::dispatch($report->id);
        } elseif (isset($validated['fuel_type'], $validated['reported_price'])) {
            $points = $this->publisher->eligibleRewardPoints(
                $report,
                $mode === 'confirm'
                    ? PriceReportPublisherService::POINTS_CONFIRM
                    : PriceReportPublisherService::POINTS_MANUAL
            );

            $report = $this->publisher->evaluateAndPublish(
                $report,
                [(string) $validated['fuel_type'] => (float) $validated['reported_price']],
                'crowdsourced',
                $points
            );
        }

        return ApiResponse::created([
            'id' => $report->id,
            'station_id' => $station->id,
            'mode' => $mode,
            'status' => $report->status,
            'image_stored' => $imagePath !== null,
            'points_awarded' => $report->reward_points_awarded,
        ]);
    }
}
