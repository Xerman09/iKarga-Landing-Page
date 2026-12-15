<?php

declare(strict_types=1);

namespace App\Livewire\Partner;

use App\Models\FuelPrice;
use App\Models\Station;
use App\Models\User;
use App\Services\DoeBaselineService;
use App\Services\FuelPriceResolver;
use App\Services\LocalStationCacheService;
use App\Support\CurrencyFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\On;
use Livewire\Component;

class CompetitiveBenchmarking extends Component
{
    public int $stationId;

    public int $radiusKm = 5;

    public ?string $errorMessage = null;

    public function mount(int $stationId): void
    {
        $this->stationId = $stationId;
        $this->resolveAuthorizedStation();
    }

    public function setRadius(int $km): void
    {
        $this->radiusKm = in_array($km, [3, 4, 5], true) ? $km : 5;
    }

    #[On('partner-prices-updated')]
    public function refreshBenchmarks(): void
    {
        // Triggers Livewire re-render on price publication
    }

    public function render(
        LocalStationCacheService $stationCache,
        FuelPriceResolver $priceResolver
    ): View {
        $station = $this->resolveAuthorizedStation();

        /** @var User $user */
        $user = Auth::user();
        $currency = $user->currency ?: 'PHP';

        $rows = [];
        $neighborCount = 0;

        if ($station->latitude !== null && $station->longitude !== null) {
            $neighbors = $stationCache
                ->findNearby((float) $station->latitude, (float) $station->longitude, (float) $this->radiusKm)
                ->filter(fn (array $item): bool => (int) $item['station']->id !== (int) $station->id)
                ->values();

            $neighborCount = $neighbors->count();
            $neighborIds = $neighbors->map(fn (array $item): int => (int) $item['station']->id)->all();

            /** @var Collection<int, Collection<int, FuelPrice>> $pricesByStation */
            $pricesByStation = FuelPrice::query()
                ->whereIn('station_id', array_merge([$station->id], $neighborIds))
                ->where('is_deleted', false)
                ->get()
                ->groupBy('station_id');

            /** @var Collection<int, FuelPrice> $ownPrices */
            $ownPrices = $pricesByStation->get($station->id, collect());

            foreach (DoeBaselineService::FUEL_GRADES as $grade) {
                $ownResolved = $priceResolver->resolveForStation($station, $grade, $ownPrices);
                $neighborGradePrices = [];

                foreach ($neighbors as $item) {
                    $neighbor = $item['station'];
                    /** @var Collection<int, FuelPrice> $nPrices */
                    $nPrices = $pricesByStation->get($neighbor->id, collect());
                    $resolved = $priceResolver->resolveForStation($neighbor, $grade, $nPrices);
                    if ($resolved !== null) {
                        $neighborGradePrices[] = $resolved['price'];
                    }
                }

                if ($ownResolved === null && $neighborGradePrices === []) {
                    continue;
                }

                $min = $neighborGradePrices !== [] ? min($neighborGradePrices) : null;
                $max = $neighborGradePrices !== [] ? max($neighborGradePrices) : null;
                $avg = $neighborGradePrices !== []
                    ? round(array_sum($neighborGradePrices) / count($neighborGradePrices), 2)
                    : null;

                $ownAmount = $ownResolved['price'] ?? null;
                $deltaVsAvg = ($ownAmount !== null && $avg !== null)
                    ? round($ownAmount - $avg, 2)
                    : null;

                $rows[] = [
                    'grade' => $grade,
                    'label' => LivePricePublisher::GRADE_LABELS[$grade],
                    'sample_size' => count($neighborGradePrices),
                    'own_formatted' => $ownAmount !== null ? CurrencyFormatter::format($ownAmount, $currency) : '—',
                    'min_formatted' => $min !== null ? CurrencyFormatter::format($min, $currency) : '—',
                    'avg_formatted' => $avg !== null ? CurrencyFormatter::format($avg, $currency) : '—',
                    'max_formatted' => $max !== null ? CurrencyFormatter::format($max, $currency) : '—',
                    'delta_vs_avg' => $deltaVsAvg,
                    'delta_formatted' => $deltaVsAvg !== null
                        ? ($deltaVsAvg > 0 ? '+' : '').CurrencyFormatter::format($deltaVsAvg, $currency)
                        : '—',
                ];
            }
        }

        return view('livewire.partner.competitive-benchmarking', [
            'rows' => $rows,
            'neighborCount' => $neighborCount,
            'hasCoordinates' => $station->latitude !== null && $station->longitude !== null,
        ]);
    }

    private function resolveAuthorizedStation(): Station
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $station = Station::query()
            ->where('is_deleted', false)
            ->findOrFail($this->stationId);

        Gate::forUser($user)->authorize('managePrices', $station);

        return $station;
    }
}
