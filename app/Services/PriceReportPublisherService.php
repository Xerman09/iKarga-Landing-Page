<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\FuelPrice;
use App\Models\PriceReport;
use App\Models\Station;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PriceReportPublisherService
{
    public const POINTS_CONFIRM = 5;

    public const POINTS_MANUAL = 10;

    public const POINTS_OCR = 25;

    /** A user earns points for the same station and fuel grade at most once per window. */
    public const REWARD_COOLDOWN_HOURS = 6;

    /** Maximum number of rewarded reports per user in a rolling 24 hours. */
    public const DAILY_REWARDED_REPORT_CAP = 10;

    public function __construct(
        private readonly PriceReportSanityGuard $sanityGuard
    ) {}

    /**
     * Anti-farming: return the points a new report may earn, or 0 when the user
     * was already rewarded for this station and grade within the cooldown window
     * or has reached the rolling daily cap.
     */
    public function eligibleRewardPoints(PriceReport $report, int $basePoints): int
    {
        if ($basePoints <= 0) {
            return 0;
        }

        $rewarded = PriceReport::query()
            ->where('user_id', $report->user_id)
            ->whereKeyNot($report->getKey())
            ->where('reward_points_awarded', '>', 0);

        $recentSameTarget = (clone $rewarded)
            ->where('station_id', $report->station_id)
            ->where('fuel_type', $report->fuel_type)
            ->where('created_at', '>=', now()->subHours(self::REWARD_COOLDOWN_HOURS))
            ->exists();

        if ($recentSameTarget) {
            return 0;
        }

        $rewardedToday = (clone $rewarded)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        return $rewardedToday >= self::DAILY_REWARDED_REPORT_CAP ? 0 : $basePoints;
    }

    /**
     * Evaluate a price report against DOE sanity guardrails:
     * - Outliers are quarantined instead of publishing live.
     * - Valid reports auto-publish as Tier 2 (ocr_verified / crowdsourced) and credit reward points idempotently.
     *
     * @param  array<string, float>  $gradePrices
     */
    public function evaluateAndPublish(
        PriceReport $report,
        array $gradePrices,
        string $source = 'crowdsourced',
        int $rewardPoints = self::POINTS_MANUAL
    ): PriceReport {
        /** @var Station|null $station */
        $station = $report->station ?? Station::query()->find($report->station_id);
        if ($station === null || $gradePrices === []) {
            $report->status = PriceReport::STATUS_QUARANTINED;
            $report->moderation_notes = 'Missing station or extractable prices; queued for moderation.';
            $report->save();

            return $report;
        }

        $evaluation = $this->sanityGuard->evaluate($station, $gradePrices);
        if (! $evaluation['passed']) {
            $summary = collect($evaluation['outliers'])
                ->map(fn (array $o, string $g): string => sprintf('%s: ₱%.2f vs baseline ₱%.2f (±₱%.2f)', $g, $o['reported'], $o['baseline'], $o['deviation']))
                ->implode('; ');

            $report->status = PriceReport::STATUS_QUARANTINED;
            $report->moderation_notes = 'Outlier deviation from active city DOE baseline: '.$summary;
            $report->save();

            return $report;
        }

        return $this->publishApproved($report, $gradePrices, $source, $rewardPoints);
    }

    /**
     * Publish an approved report as Tier 2 FuelPrice rows and credit driver reward points idempotently.
     *
     * @param  array<string, float>  $gradePrices
     */
    public function publishApproved(
        PriceReport $report,
        array $gradePrices,
        string $source = 'crowdsourced',
        int $rewardPoints = self::POINTS_MANUAL,
        ?int $moderatorId = null
    ): PriceReport {
        return DB::transaction(function () use ($report, $gradePrices, $source, $rewardPoints, $moderatorId): PriceReport {
            /** @var PriceReport $locked */
            $locked = PriceReport::query()->lockForUpdate()->findOrFail($report->id);
            $now = now();

            foreach ($gradePrices as $grade => $price) {
                FuelPrice::query()->create([
                    'station_id' => $locked->station_id,
                    'fuel_type' => $grade,
                    'price' => number_format($price, 2, '.', ''),
                    'source' => $source,
                    'verified_at' => $now,
                    'expires_at' => $now->copy()->addDays(5),
                ]);
            }

            $locked->status = PriceReport::STATUS_APPROVED;
            if ($moderatorId !== null) {
                $locked->fill([
                    'moderated_by' => $moderatorId,
                    'moderated_at' => $now,
                ]);
            }

            // Idempotent reward point crediting (only credited once per report)
            if ($locked->reward_points_awarded === 0 && $rewardPoints > 0) {
                $locked->reward_points_awarded = $rewardPoints;

                User::query()
                    ->where('id', $locked->user_id)
                    ->increment('reward_points', $rewardPoints);
            }

            $locked->save();

            AuditLog::query()->create([
                'actor_id' => $moderatorId ?? $locked->user_id,
                'action' => 'price_report.published',
                'auditable_type' => PriceReport::class,
                'auditable_id' => $locked->id,
                'new_values' => [
                    'source' => $source,
                    'prices' => $gradePrices,
                    'reward_points_awarded' => $locked->reward_points_awarded,
                ],
            ]);

            return $locked;
        });
    }
}
