<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

class DetourSavingsCalculator
{
    public const DEFAULT_REFILL_LITERS = 30.0;

    public const DEFAULT_EFFICIENCY_KM_PER_LITER = 10.0;

    /**
     * Calculate round-trip detour fuel cost, gross savings vs. area average, and Net Savings.
     *
     * @return array{
     *     one_way_distance_km: float,
     *     round_trip_distance_km: float,
     *     refill_liters: float,
     *     vehicle_km_per_liter: float,
     *     detour_fuel_liters: float,
     *     detour_fuel_cost: float,
     *     area_average_price: float,
     *     station_price: float,
     *     gross_savings: float,
     *     net_savings: float,
     *     is_worth_detour: bool
     * }
     */
    public function calculate(
        float $driverLat,
        float $driverLng,
        float $stationLat,
        float $stationLng,
        float $stationPrice,
        float $areaAveragePrice,
        float $refillLiters = self::DEFAULT_REFILL_LITERS,
        float $kmPerLiter = self::DEFAULT_EFFICIENCY_KM_PER_LITER,
        ?float $oneWayDistanceKm = null
    ): array {
        if ($refillLiters <= 0.0) {
            throw new InvalidArgumentException('Refill liters must be greater than zero.');
        }

        if ($kmPerLiter <= 0.0) {
            throw new InvalidArgumentException('Vehicle efficiency (km/L) must be greater than zero.');
        }

        if ($stationPrice <= 0.0) {
            throw new InvalidArgumentException('Station price must be greater than zero.');
        }

        $oneWayKm = $oneWayDistanceKm !== null
            ? max(0.0, $oneWayDistanceKm)
            : LocalStationCacheService::haversineKm($driverLat, $driverLng, $stationLat, $stationLng);

        $roundTripKm = $oneWayKm * 2.0;
        $detourFuelLiters = $roundTripKm / $kmPerLiter;
        $detourFuelCost = round($detourFuelLiters * $stationPrice, 2);
        $grossSavings = round(($areaAveragePrice - $stationPrice) * $refillLiters, 2);
        $netSavings = round($grossSavings - $detourFuelCost, 2);

        return [
            'one_way_distance_km' => round($oneWayKm, 3),
            'round_trip_distance_km' => round($roundTripKm, 3),
            'refill_liters' => round($refillLiters, 2),
            'vehicle_km_per_liter' => round($kmPerLiter, 2),
            'detour_fuel_liters' => round($detourFuelLiters, 3),
            'detour_fuel_cost' => $detourFuelCost,
            'area_average_price' => round($areaAveragePrice, 2),
            'station_price' => round($stationPrice, 2),
            'gross_savings' => $grossSavings,
            'net_savings' => $netSavings,
            'is_worth_detour' => $netSavings > 0.0,
        ];
    }
}
