<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NearbyStationsRequest;
use App\Models\FuelPrice;
use App\Models\Station;
use App\Models\StationPromo;
use App\Services\DetourSavingsCalculator;
use App\Services\FuelPriceResolver;
use App\Services\LocalStationCacheService;
use App\Support\ApiResponse;
use App\Support\CurrencyFormatter;
use App\Support\DateFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class StationController extends Controller
{
    public function __construct(
        private readonly LocalStationCacheService $stationCache,
        private readonly FuelPriceResolver $priceResolver,
        private readonly DetourSavingsCalculator $detourCalculator
    ) {}

    public function nearby(NearbyStationsRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $lat = (float) $validated['lat'];
        $lng = (float) $validated['lng'];
        $fuelType = (string) ($validated['fuel_type'] ?? 'diesel');
        $radiusKm = (float) ($validated['radius_km'] ?? 5.0);
        $sort = (string) ($validated['sort'] ?? 'net_savings');
        $refillLiters = (float) ($validated['refill_liters'] ?? DetourSavingsCalculator::DEFAULT_REFILL_LITERS);
        $kmPerLiter = (float) ($validated['km_per_liter'] ?? DetourSavingsCalculator::DEFAULT_EFFICIENCY_KM_PER_LITER);
        $page = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? 20);

        $user = $request->user();
        $timezone = $user !== null ? $user->timezone : DateFormatter::DEFAULT_TIMEZONE;
        $currency = $user !== null ? $user->currency : 'PHP';

        $nearby = $this->stationCache->findNearby($lat, $lng, $radiusKm, [
            'is_24_hours' => array_key_exists('is_24_hours', $validated) ? (bool) $validated['is_24_hours'] : null,
            'brand' => $validated['brand'] ?? null,
            'payment_method' => $validated['payment_method'] ?? null,
        ]);

        // Batch-load active fuel prices in a single query (zero N+1)
        $stationIds = $nearby->map(fn (array $item): int => (int) $item['station']->id)->all();
        /** @var Collection<int, Collection<int, FuelPrice>> $pricesByStation */
        $pricesByStation = FuelPrice::query()
            ->whereIn('station_id', $stationIds)
            ->where('fuel_type', $fuelType)
            ->where('is_deleted', false)
            ->get()
            ->groupBy('station_id');

        $resolvedEntries = $nearby->map(function (array $item) use ($fuelType, $pricesByStation): array {
            $station = $item['station'];
            /** @var Collection<int, FuelPrice> $stationPrices */
            $stationPrices = $pricesByStation->get($station->id, collect());
            $resolvedPrice = $this->priceResolver->resolveForStation($station, $fuelType, $stationPrices);

            return [
                'station' => $station,
                'distance_km' => $item['distance_km'],
                'resolved_price' => $resolvedPrice,
            ];
        });

        $pricedEntries = $resolvedEntries->filter(fn (array $entry): bool => $entry['resolved_price'] !== null);
        $areaAveragePrice = $pricedEntries->isNotEmpty()
            ? round((float) $pricedEntries->avg(fn (array $entry): float => $entry['resolved_price']['price']), 2)
            : null;
        $lowestPrice = $pricedEntries->isNotEmpty()
            ? (float) $pricedEntries->min(fn (array $entry): float => $entry['resolved_price']['price'])
            : null;

        $enriched = $resolvedEntries->map(function (array $entry) use (
            $lat,
            $lng,
            $areaAveragePrice,
            $lowestPrice,
            $refillLiters,
            $kmPerLiter,
            $timezone,
            $currency
        ): array {
            $station = $entry['station'];
            $distanceKm = $entry['distance_km'];
            $priceData = $entry['resolved_price'];

            $detour = null;
            if ($priceData !== null && $areaAveragePrice !== null && $station->latitude !== null && $station->longitude !== null) {
                $detour = $this->detourCalculator->calculate(
                    driverLat: $lat,
                    driverLng: $lng,
                    stationLat: (float) $station->latitude,
                    stationLng: (float) $station->longitude,
                    stationPrice: $priceData['price'],
                    areaAveragePrice: $areaAveragePrice,
                    refillLiters: $refillLiters,
                    kmPerLiter: $kmPerLiter,
                    oneWayDistanceKm: $distanceKm
                );
            }

            return [
                'id' => $station->id,
                'google_place_id' => $station->google_place_id,
                'name' => $station->name,
                'brand' => $station->brand,
                'address' => $station->address,
                'city' => $station->city,
                'province' => $station->province,
                'latitude' => $station->latitude !== null ? (float) $station->latitude : null,
                'longitude' => $station->longitude !== null ? (float) $station->longitude : null,
                'is_partner_verified' => $station->is_partner_verified,
                'is_24_hours' => $station->is_24_hours,
                'amenities' => $station->amenities_json ?? [],
                'payment_methods' => $station->payment_methods_json ?? [],
                'distance_km' => $distanceKm,
                'is_lowest_nearby' => $priceData !== null && $lowestPrice !== null && abs($priceData['price'] - $lowestPrice) < 0.001,
                'price' => $priceData !== null ? [
                    'fuel_type' => $priceData['fuel_type'],
                    'amount' => $priceData['price'],
                    'formatted' => CurrencyFormatter::format($priceData['price'], $currency),
                    'source' => $priceData['source'],
                    'source_label' => $priceData['source_label'],
                    'tier' => $priceData['tier'],
                    'is_estimated' => $priceData['is_estimated'],
                    'updated_at_human' => $priceData['verified_at'] !== null
                        ? DateFormatter::format($priceData['verified_at'], $timezone)
                        : null,
                ] : null,
                'detour_savings' => $detour !== null ? array_merge($detour, [
                    'gross_savings_formatted' => CurrencyFormatter::format($detour['gross_savings'], $currency),
                    'detour_fuel_cost_formatted' => CurrencyFormatter::format($detour['detour_fuel_cost'], $currency),
                    'net_savings_formatted' => CurrencyFormatter::format($detour['net_savings'], $currency),
                ]) : null,
            ];
        });

        $sorted = match ($sort) {
            'price' => $enriched->sortBy(fn (array $item): float => $item['price']['amount'] ?? INF),
            'distance' => $enriched->sortBy('distance_km'),
            default => $enriched->sortByDesc(fn (array $item): float => $item['detour_savings']['net_savings'] ?? -INF),
        };

        $sortedValues = $sorted->values();
        $total = $sortedValues->count();
        $slice = $sortedValues->forPage($page, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            items: $slice,
            total: $total,
            perPage: $perPage,
            currentPage: $page,
            options: ['path' => $request->url(), 'query' => $request->query()]
        );

        return ApiResponse::paginated($paginator, [
            'fuel_type' => $fuelType,
            'radius_km' => $radiusKm,
            'sort' => $sort,
            'area_average_price' => $areaAveragePrice,
            'area_average_formatted' => $areaAveragePrice !== null
                ? CurrencyFormatter::format($areaAveragePrice, $currency)
                : null,
        ]);
    }

    public function show(Request $request, Station $station): JsonResponse
    {
        if ($station->is_deleted) {
            return ApiResponse::error('STATION_NOT_FOUND', 'Station not found.', 404);
        }

        $user = $request->user();
        $timezone = $user !== null ? $user->timezone : DateFormatter::DEFAULT_TIMEZONE;
        $currency = $user !== null ? $user->currency : 'PHP';
        $now = now();

        $station->load([
            'fuelPrices' => fn ($query) => $query->where('is_deleted', false),
            'promos' => fn ($query) => $query
                ->where('is_deleted', false)
                ->where('is_active', true)
                ->where(function ($q) use ($now): void {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($q) use ($now): void {
                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                }),
        ]);

        $resolvedGrades = $this->priceResolver->resolveAllGrades($station);

        $formattedGrades = [];
        $primarySourceLabel = null;
        $primaryTier = 99;
        $freshestTimestamp = null;

        foreach ($resolvedGrades as $grade => $priceData) {
            $updatedAtHuman = $priceData['verified_at'] !== null
                ? DateFormatter::format($priceData['verified_at'], $timezone)
                : null;

            $formattedGrades[$grade] = [
                'fuel_type' => $priceData['fuel_type'],
                'amount' => $priceData['price'],
                'formatted' => CurrencyFormatter::format($priceData['price'], $currency),
                'source' => $priceData['source'],
                'source_label' => $priceData['source_label'],
                'tier' => $priceData['tier'],
                'is_estimated' => $priceData['is_estimated'],
                'updated_at_human' => $updatedAtHuman,
            ];

            if ($priceData['tier'] < $primaryTier) {
                $primaryTier = $priceData['tier'];
                $primarySourceLabel = $priceData['source_label'];
            }

            if ($priceData['verified_at'] !== null && ($freshestTimestamp === null || $priceData['verified_at']->greaterThan($freshestTimestamp))) {
                $freshestTimestamp = $priceData['verified_at'];
            }
        }

        $activePromos = $station->promos->map(function (StationPromo $promo) use ($timezone, $currency): array {
            return [
                'id' => $promo->id,
                'title' => $promo->title,
                'description' => $promo->description,
                'fuel_type' => $promo->fuel_type,
                'discount_per_liter' => round((float) $promo->discount_per_liter, 2),
                'discount_formatted' => CurrencyFormatter::format((float) $promo->discount_per_liter, $currency),
                'target_segment' => $promo->target_segment,
                'starts_at_human' => $promo->starts_at ? DateFormatter::format($promo->starts_at, $timezone) : null,
                'ends_at_human' => $promo->ends_at ? DateFormatter::format($promo->ends_at, $timezone) : null,
            ];
        })->values()->all();

        return ApiResponse::success([
            'id' => $station->id,
            'google_place_id' => $station->google_place_id,
            'name' => $station->name,
            'brand' => $station->brand,
            'address' => $station->address,
            'city' => $station->city,
            'province' => $station->province,
            'latitude' => $station->latitude !== null ? (float) $station->latitude : null,
            'longitude' => $station->longitude !== null ? (float) $station->longitude : null,
            'is_partner_verified' => $station->is_partner_verified,
            'is_24_hours' => $station->is_24_hours,
            'amenities' => $station->amenities_json ?? [],
            'payment_methods' => $station->payment_methods_json ?? [],
            'price_source_label' => $primarySourceLabel,
            'freshness_timestamp' => $freshestTimestamp !== null
                ? DateFormatter::format($freshestTimestamp, $timezone)
                : null,
            'fuel_prices' => $formattedGrades,
            'active_promos' => $activePromos,
        ]);
    }
}
