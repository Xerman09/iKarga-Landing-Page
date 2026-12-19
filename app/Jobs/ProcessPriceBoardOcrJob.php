<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\PriceReport;
use App\Models\Station;
use App\Services\DoeBaselineService;
use App\Services\GeminiPriceBoardOcrService;
use App\Services\PriceReportPublisherService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessPriceBoardOcrJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 4;

    public int $maxExceptions = 3;

    /**
     * Exponential retry backoff in seconds.
     *
     * @var list<int>
     */
    public array $backoff = [15, 60, 180, 600];

    public function __construct(
        public readonly int $priceReportId
    ) {
        $this->onQueue('ocr');
    }

    public function handle(
        GeminiPriceBoardOcrService $ocrService,
        PriceReportPublisherService $publisher,
        ?DoeBaselineService $baselines = null
    ): void {
        $baselines ??= app(DoeBaselineService::class);

        $report = PriceReport::query()
            ->with(['station', 'user'])
            ->where('is_deleted', false)
            ->find($this->priceReportId);

        if ($report === null || $report->image_path === null) {
            return;
        }

        $extracted = $ocrService->extractFromStoredImage($report->image_path);
        $confidence = $extracted['confidence_score'];

        $prices = array_filter([
            'diesel' => $extracted['diesel'],
            'unleaded_91' => $extracted['unleaded_91'],
            'premium_95' => $extracted['premium_95'],
            'premium_97' => $extracted['premium_97'],
            'kerosene' => $extracted['kerosene'],
        ], fn (?float $price): bool => $price !== null);

        $report->fill([
            'extracted_prices_json' => $prices,
            'confidence_score' => $confidence,
        ]);

        if ($prices === [] || $confidence < GeminiPriceBoardOcrService::MIN_CONFIDENCE_THRESHOLD) {
            $report->status = PriceReport::STATUS_QUARANTINED;
            $report->moderation_notes = 'Unreadable image or low OCR confidence; queued for moderator review.';
            $report->save();

            return;
        }

        // The model's confidence is self-reported and can be steered by text in the
        // image, so OCR only auto-publishes grades the DOE outlier guard can check.
        $unchecked = $this->gradesWithoutBaseline($report->station, array_keys($prices), $baselines);
        if ($unchecked !== []) {
            $report->status = PriceReport::STATUS_QUARANTINED;
            $report->moderation_notes = 'No active DOE baseline to verify OCR grades ('.implode(', ', $unchecked).'); queued for moderator review.';
            $report->save();

            return;
        }

        $report->save();

        $publisher->evaluateAndPublish(
            $report,
            $prices,
            'ocr_verified',
            PriceReportPublisherService::POINTS_OCR
        );
    }

    /**
     * @param  list<string>  $grades
     * @return list<string>
     */
    private function gradesWithoutBaseline(?Station $station, array $grades, DoeBaselineService $baselines): array
    {
        if ($station === null) {
            return $grades;
        }

        return array_values(array_filter(
            $grades,
            fn (string $grade): bool => $baselines->getActiveBaseline((string) $station->city, $grade, $station->brand) === null
        ));
    }

    /**
     * Dead-letter failed-job handler ensuring no OCR submission fails silently.
     */
    public function failed(Throwable $exception): void
    {
        Log::error('ProcessPriceBoardOcrJob moved to dead-letter queue.', [
            'price_report_id' => $this->priceReportId,
            'exception' => $exception->getMessage(),
        ]);

        $report = PriceReport::query()->find($this->priceReportId);
        if ($report !== null) {
            $report->status = PriceReport::STATUS_QUARANTINED;
            $report->moderation_notes = 'OCR pipeline failed after retries; requires manual review.';
            $report->save();
        }

        AuditLog::query()->create([
            'action' => 'ocr.job.dead_letter',
            'auditable_type' => PriceReport::class,
            'auditable_id' => $this->priceReportId,
            'new_values' => [
                'error' => mb_substr($exception->getMessage(), 0, 500),
            ],
        ]);
    }
}
