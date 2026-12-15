<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\FleetWhitelistedStation;
use App\Models\FuelAnomaly;
use App\Models\RefuelLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DetectFuelAnomalyJob implements ShouldQueue
{
    use Queueable;

    public const MAX_REFUELS_PER_24H = 3;

    public const EFFICIENCY_DROP_RATIO = 0.70;

    public int $tries = 3;

    public function __construct(
        public readonly int $refuelLogId
    ) {
        $this->onQueue('anomalies');
    }

    public function handle(): void
    {
        $log = RefuelLog::query()
            ->with(['vehicle', 'station'])
            ->where('is_deleted', false)
            ->find($this->refuelLogId);

        if ($log === null || $log->fleet_id === null) {
            return;
        }

        $this->checkOffRouteStation($log);

        if ($log->vehicle_id !== null) {
            $this->checkAbnormalFrequency($log);
            $this->checkEfficiencyDrop($log);
        }
    }

    private function checkOffRouteStation(RefuelLog $log): void
    {
        $hasWhitelist = FleetWhitelistedStation::query()
            ->where('fleet_id', $log->fleet_id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->exists();

        if (! $hasWhitelist) {
            return;
        }

        $isWhitelisted = FleetWhitelistedStation::query()
            ->where('fleet_id', $log->fleet_id)
            ->where('station_id', $log->station_id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->exists();

        if (! $isWhitelisted) {
            FuelAnomaly::query()->firstOrCreate(
                [
                    'refuel_log_id' => $log->id,
                    'anomaly_type' => FuelAnomaly::TYPE_OFF_ROUTE,
                ],
                [
                    'fleet_id' => $log->fleet_id,
                    'vehicle_id' => $log->vehicle_id,
                    'severity' => 'danger',
                    'summary' => sprintf(
                        'Off-route refueling outside approved fleet corridor whitelist (Station #%d).',
                        $log->station_id
                    ),
                    'details_json' => [
                        'station_id' => $log->station_id,
                        'liters' => (float) $log->liters,
                        'total_amount' => (float) $log->total_amount,
                    ],
                ]
            );
        }
    }

    private function checkAbnormalFrequency(RefuelLog $log): void
    {
        $windowStart = ($log->created_at ?? now())->copy()->subHours(24);

        $recentCount = RefuelLog::query()
            ->where('fleet_id', $log->fleet_id)
            ->where('vehicle_id', $log->vehicle_id)
            ->where('is_deleted', false)
            ->where('created_at', '>=', $windowStart)
            ->count();

        if ($recentCount >= self::MAX_REFUELS_PER_24H) {
            FuelAnomaly::query()->firstOrCreate(
                [
                    'refuel_log_id' => $log->id,
                    'anomaly_type' => FuelAnomaly::TYPE_ABNORMAL_FREQUENCY,
                ],
                [
                    'fleet_id' => $log->fleet_id,
                    'vehicle_id' => $log->vehicle_id,
                    'severity' => 'danger',
                    'summary' => sprintf(
                        'Abnormal refuel frequency detected (%d refuels in 24 hours).',
                        $recentCount
                    ),
                    'details_json' => [
                        'refuels_in_24h' => $recentCount,
                        'threshold' => self::MAX_REFUELS_PER_24H,
                    ],
                ]
            );
        }
    }

    private function checkEfficiencyDrop(RefuelLog $log): void
    {
        $vehicle = $log->vehicle;
        if ($vehicle === null || $log->odometer_km === null || (float) $log->liters <= 0.0) {
            return;
        }

        $previousLog = RefuelLog::query()
            ->where('fleet_id', $log->fleet_id)
            ->where('vehicle_id', $log->vehicle_id)
            ->where('is_deleted', false)
            ->where('id', '<', $log->id)
            ->whereNotNull('odometer_km')
            ->orderByDesc('id')
            ->first();

        if ($previousLog === null || $previousLog->odometer_km === null) {
            return;
        }

        $distanceKm = (int) $log->odometer_km - (int) $previousLog->odometer_km;
        $expectedKmPerLiter = (float) $vehicle->expected_km_per_liter;
        $actualKmPerLiter = $distanceKm > 0 ? round($distanceKm / (float) $log->liters, 2) : 0.0;

        if ($distanceKm <= 0 || $actualKmPerLiter < ($expectedKmPerLiter * self::EFFICIENCY_DROP_RATIO)) {
            FuelAnomaly::query()->firstOrCreate(
                [
                    'refuel_log_id' => $log->id,
                    'anomaly_type' => FuelAnomaly::TYPE_EFFICIENCY_DROP,
                ],
                [
                    'fleet_id' => $log->fleet_id,
                    'vehicle_id' => $log->vehicle_id,
                    'severity' => 'danger',
                    'summary' => sprintf(
                        'Sudden efficiency drop: %.2f km/L actual vs %.2f km/L expected.',
                        $actualKmPerLiter,
                        $expectedKmPerLiter
                    ),
                    'details_json' => [
                        'previous_odometer_km' => (int) $previousLog->odometer_km,
                        'current_odometer_km' => (int) $log->odometer_km,
                        'distance_km' => $distanceKm,
                        'liters' => (float) $log->liters,
                        'actual_km_per_liter' => $actualKmPerLiter,
                        'expected_km_per_liter' => $expectedKmPerLiter,
                    ],
                ]
            );
        }
    }
}
