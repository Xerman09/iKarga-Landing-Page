<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\FuelPrice;
use App\Models\Station;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class FuelPriceResolver
{
    /**
     * Strict 4-tier precedence (lower number = higher priority).
     *
     * @var array<string, int>
     */
    public const SOURCE_TIERS = [
        'partner' => 1,
        'ocr_verified' => 2,
        'crowdsourced' => 2,
        'google_places' => 3,
        'estimated_tuesday_delta' => 4,
        'doe_baseline' => 4,
    ];

    /**
     * Human-readable labels for each price source.
     *
     * @var array<string, string>
     */
    public const SOURCE_LABELS = [
        'partner' => 'Partner Verified',
        'ocr_verified' => 'OCR Verified',
        'crowdsourced' => 'Driver Reported',
        'google_places' => 'Google Places',
        'estimated_tuesday_delta' => 'Estimated (Tuesday Update)',
        'doe_baseline' => 'DOE Weekly Baseline',
    ];

    public function __construct(
        private readonly DoeBaselineService $doeBaselineService
    ) {}

    /**
     * Resolve the winning price for a station and fuel grade using strict Tier 1 -> Tier 4 precedence.
     *
     * @param  Collection<int, FuelPrice>|null  $preloadedPrices
     * @return array{
     *     fuel_type: string,
     *     price: float,
     *     source: string,
     *     source_label: string,
     *     tier: int,
     *     verified_at: Carbon|null,
     *     expires_at: Carbon|null,
     *     is_estimated: bool
     * }|null
     */
    public function resolveForStation(
        Station $station,
        string $fuelType,
        ?Collection $preloadedPrices = null
    ): ?array {
        $normalizedGrade = strtolower(trim($fuelType));
        $now = now();

        $candidates = $preloadedPrices !== null
            ? $preloadedPrices->filter(function (FuelPrice $fp) use ($normalizedGrade, $now): bool {
                if ($fp->is_deleted || strtolower($fp->fuel_type) !== $normalizedGrade) {
                    return false;
                }

                $expiresAt = $this->toCarbon($fp->expires_at);

                return $expiresAt === null || $expiresAt->greaterThanOrEqualTo($now);
            })
            : FuelPrice::query()
                ->where('station_id', $station->id)
                ->where('fuel_type', $normalizedGrade)
                ->where('is_deleted', false)
                ->where(function ($q) use ($now): void {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
                })
                ->get();

        if ($candidates->isNotEmpty()) {
            /** @var FuelPrice $winner */
            $winner = $candidates
                ->sort(function (FuelPrice $a, FuelPrice $b): int {
                    $tierA = self::tierForSource($a->source);
                    $tierB = self::tierForSource($b->source);

                    if ($tierA !== $tierB) {
                        return $tierA <=> $tierB;
                    }

                    $timeA = ($a->verified_at ?? $a->updated_at ?? $a->created_at)?->getTimestamp() ?? 0;
                    $timeB = ($b->verified_at ?? $b->updated_at ?? $b->created_at)?->getTimestamp() ?? 0;

                    if ($timeA !== $timeB) {
                        return $timeB <=> $timeA;
                    }

                    return $b->id <=> $a->id;
                })
                ->first();

            $tier = self::tierForSource($winner->source);

            return [
                'fuel_type' => $normalizedGrade,
                'price' => round((float) $winner->price, 2),
                'source' => $winner->source,
                'source_label' => self::sourceLabel($winner->source),
                'tier' => $tier,
                'verified_at' => $this->toCarbon($winner->verified_at ?? $winner->updated_at),
                'expires_at' => $this->toCarbon($winner->expires_at),
                'is_estimated' => $tier >= 4,
            ];
        }

        // Tier 4 fallback: active city/brand DOE weekly baseline
        $baseline = $this->doeBaselineService->getActiveBaseline(
            $station->city,
            $normalizedGrade,
            $station->brand
        );

        if ($baseline === null) {
            return null;
        }

        $effectiveDate = $this->toCarbon($baseline->effective_date);

        return [
            'fuel_type' => $normalizedGrade,
            'price' => round((float) $baseline->prevailing_price, 2),
            'source' => 'doe_baseline',
            'source_label' => self::sourceLabel('doe_baseline'),
            'tier' => 4,
            'verified_at' => $effectiveDate !== null
                ? $effectiveDate->copy()->setTimezone('Asia/Manila')->setTime(6, 0)
                : $this->toCarbon($baseline->updated_at),
            'expires_at' => null,
            'is_estimated' => true,
        ];
    }

    /**
     * Resolve all available fuel grades for a station in a single query.
     *
     * @return array<string, array{
     *     fuel_type: string,
     *     price: float,
     *     source: string,
     *     source_label: string,
     *     tier: int,
     *     verified_at: Carbon|null,
     *     expires_at: Carbon|null,
     *     is_estimated: bool
     * }>
     */
    public function resolveAllGrades(Station $station): array
    {
        $preloaded = $station->relationLoaded('fuelPrices')
            ? $station->fuelPrices
            : $station->fuelPrices()->where('is_deleted', false)->get();

        $resolved = [];

        foreach (DoeBaselineService::FUEL_GRADES as $grade) {
            $entry = $this->resolveForStation($station, $grade, $preloaded);
            if ($entry !== null) {
                $resolved[$grade] = $entry;
            }
        }

        return $resolved;
    }

    public static function tierForSource(string $source): int
    {
        return self::SOURCE_TIERS[$source] ?? 4;
    }

    public static function sourceLabel(string $source): string
    {
        return self::SOURCE_LABELS[$source] ?? ucwords(str_replace('_', ' ', $source));
    }

    private function toCarbon(mixed $value): ?Carbon
    {
        if ($value instanceof Carbon) {
            return $value;
        }

        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value);
        }

        if (is_string($value) && $value !== '') {
            return Carbon::parse($value);
        }

        return null;
    }
}
