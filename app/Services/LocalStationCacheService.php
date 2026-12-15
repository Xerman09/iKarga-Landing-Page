<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Station;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Local PostGIS station cache query service.
 *
 * Mobile and web map-pan endpoints MUST exclusively read through this service
 * and NEVER call Google Places API directly on user map interactions.
 */
class LocalStationCacheService
{
    /**
     * Query stations within radius_km from the local PostGIS/DB cache.
     *
     * @param  array{
     *     is_24_hours?: bool|null,
     *     brand?: string|null,
     *     payment_method?: string|null
     * }  $filters
     * @return Collection<int, array{station: Station, distance_km: float}>
     */
    public function findNearby(
        float $latitude,
        float $longitude,
        float $radiusKm = 5.0,
        array $filters = []
    ): Collection {
        $radiusMeters = max(100.0, min(50000.0, $radiusKm * 1000.0));
        $query = Station::query()->where('is_deleted', false);

        $this->applyAttributeFilters($query, $filters);

        if (DB::getDriverName() === 'pgsql') {
            $stations = $query
                ->select('stations.*')
                ->selectRaw(
                    'ST_Distance(location, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography) AS distance_meters',
                    [$longitude, $latitude]
                )
                ->whereRaw(
                    'ST_DWithin(location, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography, ?)',
                    [$longitude, $latitude, $radiusMeters]
                )
                ->orderBy('distance_meters')
                ->get();

            return $stations->map(function (Station $station): array {
                $distanceMeters = (float) ($station->getAttribute('distance_meters') ?? 0.0);

                return [
                    'station' => $station,
                    'distance_km' => round($distanceMeters / 1000.0, 3),
                ];
            })->values();
        }

        // Cross-driver fallback for SQLite test environments (bounding box + Haversine)
        $latDelta = $radiusKm / 111.0;
        $lngDelta = $radiusKm / max(1.0, 111.0 * cos(deg2rad($latitude)));

        $candidates = $query
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereBetween('latitude', [$latitude - $latDelta, $latitude + $latDelta])
            ->whereBetween('longitude', [$longitude - $lngDelta, $longitude + $lngDelta])
            ->get();

        return $candidates
            ->map(function (Station $station) use ($latitude, $longitude): array {
                $distanceKm = self::haversineKm(
                    $latitude,
                    $longitude,
                    (float) $station->latitude,
                    (float) $station->longitude
                );

                return [
                    'station' => $station,
                    'distance_km' => round($distanceKm, 3),
                ];
            })
            ->filter(fn (array $item): bool => $item['distance_km'] <= $radiusKm)
            ->sortBy('distance_km')
            ->values();
    }

    /**
     * Build the exact PostGIS ST_DWithin / ST_Distance query SQL for EXPLAIN ANALYZE verification.
     */
    public static function postgisExplainSql(): string
    {
        return <<<'SQL'
EXPLAIN ANALYZE
SELECT id, name, brand,
       ST_Distance(location, ST_SetSRID(ST_MakePoint(120.9842, 14.5995), 4326)::geography) AS distance_meters
FROM stations
WHERE is_deleted = false
  AND ST_DWithin(location, ST_SetSRID(ST_MakePoint(120.9842, 14.5995), 4326)::geography, 5000)
ORDER BY distance_meters ASC
LIMIT 20;
SQL;
    }

    public static function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1 - $a)));

        return $earthRadiusKm * $c;
    }

    /**
     * @param  Builder<Station>  $query
     * @param  array{
     *     is_24_hours?: bool|null,
     *     brand?: string|null,
     *     payment_method?: string|null
     * }  $filters
     */
    private function applyAttributeFilters(Builder $query, array $filters): void
    {
        if (isset($filters['is_24_hours'])) {
            $query->where('is_24_hours', $filters['is_24_hours']);
        }

        if (isset($filters['brand']) && trim($filters['brand']) !== '') {
            $query->whereRaw('LOWER(brand) = ?', [strtolower(trim($filters['brand']))]);
        }

        if (isset($filters['payment_method']) && trim($filters['payment_method']) !== '') {
            $method = trim($filters['payment_method']);
            $query->whereJsonContains('payment_methods_json', $method);
        }
    }
}
