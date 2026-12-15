<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\RefuelLog;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class FleetSavingsAggregator
{
    /**
     * Aggregate actual spend vs. city baseline spend per unit and across the entire fleet
     * using constant-query SQL aggregation (zero N+1 queries even at 500+ vehicles).
     *
     * @return array{
     *     vehicle_count: int,
     *     refuel_count: int,
     *     total_liters: float,
     *     actual_spend: float,
     *     baseline_spend: float,
     *     total_savings: float,
     *     savings_rate_pct: float,
     *     per_unit: list<array{
     *         vehicle_id: int,
     *         plate_number: string,
     *         vehicle_type: string,
     *         fuel_type: string,
     *         driver_name: string|null,
     *         refuel_count: int,
     *         liters: float,
     *         actual_spend: float,
     *         baseline_spend: float,
     *         savings: float
     *     }>
     * }
     */
    public function summarizeFleet(int $fleetId, ?Carbon $from = null, ?Carbon $to = null): array
    {
        $vehicles = Vehicle::query()
            ->with('assignedDriver:id,name')
            ->where('fleet_id', $fleetId)
            ->where('is_deleted', false)
            ->orderBy('plate_number')
            ->get();

        $logQuery = RefuelLog::query()
            ->selectRaw('vehicle_id')
            ->selectRaw('COUNT(*) as refuel_count')
            ->selectRaw('SUM(liters) as total_liters')
            ->selectRaw('SUM(total_amount) as actual_spend')
            ->selectRaw('SUM(liters * baseline_price) as baseline_spend')
            ->selectRaw('SUM(savings_amount) as total_savings')
            ->where('fleet_id', $fleetId)
            ->where('is_deleted', false)
            ->whereNotNull('vehicle_id');

        if ($from !== null) {
            $logQuery->where('created_at', '>=', $from);
        }

        if ($to !== null) {
            $logQuery->where('created_at', '<=', $to);
        }

        /** @var Collection<int, object> $aggregates */
        $aggregates = $logQuery
            ->groupBy('vehicle_id')
            ->get()
            ->keyBy('vehicle_id');

        $fleetRefuels = 0;
        $fleetLiters = 0.0;
        $fleetActual = 0.0;
        $fleetBaseline = 0.0;
        $fleetSavings = 0.0;
        $perUnit = [];

        foreach ($vehicles as $vehicle) {
            $row = $aggregates->get($vehicle->id);

            $refuelCount = $row !== null ? (int) $row->refuel_count : 0;
            $liters = $row !== null ? round((float) $row->total_liters, 2) : 0.0;
            $actual = $row !== null ? round((float) $row->actual_spend, 2) : 0.0;
            $baseline = $row !== null ? round((float) $row->baseline_spend, 2) : 0.0;
            $savings = $row !== null ? round((float) $row->total_savings, 2) : 0.0;

            $fleetRefuels += $refuelCount;
            $fleetLiters += $liters;
            $fleetActual += $actual;
            $fleetBaseline += $baseline;
            $fleetSavings += $savings;

            $driver = $vehicle->assignedDriver;

            $perUnit[] = [
                'vehicle_id' => (int) $vehicle->id,
                'plate_number' => $vehicle->plate_number,
                'vehicle_type' => $vehicle->vehicle_type,
                'fuel_type' => $vehicle->fuel_type,
                'driver_name' => $driver !== null ? $driver->name : null,
                'refuel_count' => $refuelCount,
                'liters' => $liters,
                'actual_spend' => $actual,
                'baseline_spend' => $baseline,
                'savings' => $savings,
            ];
        }

        $savingsRatePct = $fleetBaseline > 0.0
            ? round(($fleetSavings / $fleetBaseline) * 100.0, 2)
            : 0.0;

        return [
            'vehicle_count' => $vehicles->count(),
            'refuel_count' => $fleetRefuels,
            'total_liters' => round($fleetLiters, 2),
            'actual_spend' => round($fleetActual, 2),
            'baseline_spend' => round($fleetBaseline, 2),
            'total_savings' => round($fleetSavings, 2),
            'savings_rate_pct' => $savingsRatePct,
            'per_unit' => $perUnit,
        ];
    }
}
