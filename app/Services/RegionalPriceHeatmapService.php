<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RegionalPriceHeatmapService
{
    /**
     * Aggregate anonymized city/corridor fuel price spreads without exposing any driver PII.
     *
     * @return list<array{
     *     city: string,
     *     province: string|null,
     *     station_count: int,
     *     min_price: float,
     *     avg_price: float,
     *     max_price: float,
     *     spread: float,
     *     intensity: 'low'|'moderate'|'high'
     * }>
     */
    public function buildCitySpreads(string $fuelType = 'diesel', ?string $citySearch = null): array
    {
        $query = DB::table('fuel_prices')
            ->join('stations', 'stations.id', '=', 'fuel_prices.station_id')
            ->where('fuel_prices.is_deleted', false)
            ->where('stations.is_deleted', false)
            ->where('fuel_prices.fuel_type', strtolower(trim($fuelType)))
            ->select('stations.city', 'stations.province')
            ->selectRaw('COUNT(DISTINCT stations.id) as station_count')
            ->selectRaw('MIN(fuel_prices.price) as min_price')
            ->selectRaw('AVG(fuel_prices.price) as avg_price')
            ->selectRaw('MAX(fuel_prices.price) as max_price')
            ->groupBy('stations.city', 'stations.province')
            ->orderByDesc(DB::raw('MAX(fuel_prices.price) - MIN(fuel_prices.price)'));

        if ($citySearch !== null && trim($citySearch) !== '') {
            $term = '%'.strtolower(trim($citySearch)).'%';
            $query->whereRaw('LOWER(stations.city) LIKE ?', [$term]);
        }

        return $query->get()->map(function (object $row): array {
            $min = round((float) $row->min_price, 2);
            $avg = round((float) $row->avg_price, 2);
            $max = round((float) $row->max_price, 2);
            $spread = round(max(0.0, $max - $min), 2);

            $intensity = $spread >= 5.0 ? 'high' : ($spread >= 2.5 ? 'moderate' : 'low');

            return [
                'city' => (string) $row->city,
                'province' => $row->province !== null ? (string) $row->province : null,
                'station_count' => (int) $row->station_count,
                'min_price' => $min,
                'avg_price' => $avg,
                'max_price' => $max,
                'spread' => $spread,
                'intensity' => $intensity,
            ];
        })->values()->all();
    }
}
