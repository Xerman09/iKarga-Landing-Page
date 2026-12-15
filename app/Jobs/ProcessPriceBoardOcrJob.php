<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\PriceReport;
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

    public function handle(): void
    {
        $report = PriceReport::query()
            ->with(['station', 'user'])
            ->where('is_deleted', false)
            ->find($this->priceReportId);

        if ($report === null || $report->image_path === null) {
            return;
        }

        // Structured Gemini OCR extraction and guardrail evaluation wired in 5.2.3 & 5.3
        $report->touch();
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
