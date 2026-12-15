<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\DoeBaseline;
use App\Models\FuelPrice;
use App\Models\Station;
use App\Services\DoeBaselineService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ApplyTuesdayPriceAdjustmentJob implements ShouldQueue
{
    use Queueable;

    /**
     * Tier 1-2 sources that take precedence over estimated Tuesday deltas.
     *
     * @var list<string>
     */
    private const PROTECTED_TIER_SOURCES = [
        'partner',
        'ocr_verified',
        'crowdsourced',
    ];

    public int $tries = 3;

    /**
     * @var list<int>
     */
    public array $backoff = [30, 120, 300];

    /**
     * @param  array<string, float>  $deltas  Keyed by fuel_type (e.g. ['diesel' => -4.00, 'unleaded_91' => -0.40])
     */
    public function __construct(
        public readonly array $deltas = [],
        public readonly ?string $effectiveAtIso = null
    ) {
        $this->onQueue('pricing');
    }

    public function handle(DoeBaselineService $doeBaselineService): void
    {
        $effectiveAt = $this->effectiveAtIso !== null
            ? Carbon::parse($this->effectiveAtIso)
            : now('Asia/Manila');

        $resolvedDeltas = $this->deltas !== []
            ? $this->deltas
            : $this->loadLatestDoeDeltas();

        if ($resolvedDeltas === []) {
            return;
        }

        Station::query()
            ->where('is_deleted', false)
            ->chunkById(100, function ($stations) use ($resolvedDeltas, $effectiveAt, $doeBaselineService): void {
                foreach ($stations as $station) {
                    foreach ($resolvedDeltas as $fuelType => $delta) {
                        $deltaFloat = (float) $delta;
                        if (abs($deltaFloat) < 0.001) {
                            continue;
                        }

                        if ($this->hasFresherTierOneOrTwoPrice($station, $fuelType, $effectiveAt)) {
                            continue;
                        }

                        $basePrice = $this->resolveBasePrice($station, $fuelType, $doeBaselineService);
                        if ($basePrice === null) {
                            continue;
                        }

                        $adjusted = max(1.00, round($basePrice + $deltaFloat, 2));

                        FuelPrice::query()->create([
                            'station_id' => $station->id,
                            'fuel_type' => $fuelType,
                            'price' => number_format($adjusted, 2, '.', ''),
                            'source' => 'estimated_tuesday_delta',
                            'verified_at' => $effectiveAt,
                            'expires_at' => $effectiveAt->copy()->addDays(7),
                        ]);
                    }
                }
            });
    }

    private function hasFresherTierOneOrTwoPrice(Station $station, string $fuelType, Carbon $effectiveAt): bool
    {
        return FuelPrice::query()
            ->where('station_id', $station->id)
            ->where('fuel_type', $fuelType)
            ->where('is_deleted', false)
            ->whereIn('source', self::PROTECTED_TIER_SOURCES)
            ->where('verified_at', '>=', $effectiveAt)
            ->exists();
    }

    private function resolveBasePrice(Station $station, string $fuelType, DoeBaselineService $doeBaselineService): ?float
    {
        $latest = FuelPrice::query()
            ->where('station_id', $station->id)
            ->where('fuel_type', $fuelType)
            ->where('is_deleted', false)
            ->orderByDesc('verified_at')
            ->orderByDesc('id')
            ->first();

        if ($latest !== null) {
            return (float) $latest->price;
        }

        $baseline = $doeBaselineService->getActiveBaseline($station->city, $fuelType, $station->brand);

        return $baseline !== null ? (float) $baseline->prevailing_price : null;
    }

    /**
     * @return array<string, float>
     */
    private function loadLatestDoeDeltas(): array
    {
        $deltas = [];

        foreach (DoeBaselineService::FUEL_GRADES as $grade) {
            $latest = DoeBaseline::query()
                ->where('is_deleted', false)
                ->where('fuel_type', $grade)
                ->where('weekly_delta', '!=', 0)
                ->orderByDesc('effective_date')
                ->orderByDesc('id')
                ->first();

            if ($latest !== null) {
                $deltas[$grade] = (float) $latest->weekly_delta;
            }
        }

        return $deltas;
    }
}
