<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\AllowanceStateException;
use App\Models\AuditLog;
use App\Models\Fleet;
use App\Models\FuelAllowance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FuelAllowanceService
{
    /**
     * Disburse a prepaid fuel voucher/allowance idempotently.
     *
     * @return array{allowance: FuelAllowance, replayed: bool}
     */
    public function disburse(
        Fleet $fleet,
        int $driverId,
        ?int $vehicleId,
        float $amount,
        string $idempotencyKey,
        int $actorId,
        ?string $notes = null
    ): array {
        return DB::transaction(function () use ($fleet, $driverId, $vehicleId, $amount, $idempotencyKey, $actorId, $notes): array {
            $existing = FuelAllowance::query()
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing !== null) {
                return ['allowance' => $existing, 'replayed' => true];
            }

            $voucherCode = sprintf(
                'IKG-%s-%s',
                strtoupper(Str::random(4)),
                strtoupper(Str::random(4))
            );

            $allowance = FuelAllowance::query()->create([
                'fleet_id' => $fleet->id,
                'vehicle_id' => $vehicleId,
                'driver_id' => $driverId,
                'voucher_code' => $voucherCode,
                'amount' => number_format($amount, 2, '.', ''),
                'status' => FuelAllowance::STATUS_ISSUED,
                'idempotency_key' => $idempotencyKey,
                'notes' => $notes,
            ]);

            AuditLog::query()->create([
                'actor_id' => $actorId,
                'action' => 'fleet.allowance.disbursed',
                'auditable_type' => FuelAllowance::class,
                'auditable_id' => $allowance->id,
                'new_values' => [
                    'fleet_id' => $fleet->id,
                    'driver_id' => $driverId,
                    'voucher_code' => $voucherCode,
                    'amount' => (float) $allowance->amount,
                ],
            ]);

            return ['allowance' => $allowance, 'replayed' => false];
        });
    }

    /**
     * Submit receipt liquidation for a fuel allowance idempotently.
     *
     * @return array{allowance: FuelAllowance, replayed: bool}
     */
    public function submitLiquidation(
        FuelAllowance $allowance,
        float $liquidatedAmount,
        ?string $receiptPath,
        string $idempotencyKey,
        int $actorId
    ): array {
        return DB::transaction(function () use ($allowance, $liquidatedAmount, $receiptPath, $idempotencyKey, $actorId): array {
            $existing = FuelAllowance::query()
                ->where('liquidation_idempotency_key', $idempotencyKey)
                ->first();

            if ($existing !== null) {
                return ['allowance' => $existing, 'replayed' => true];
            }

            /** @var FuelAllowance $locked */
            $locked = FuelAllowance::query()->lockForUpdate()->findOrFail($allowance->id);

            if (! in_array($locked->status, FuelAllowance::LIQUIDATABLE_STATUSES, true)) {
                throw new AllowanceStateException(
                    (string) $locked->status,
                    'This allowance can no longer be liquidated.'
                );
            }

            $locked->fill([
                'liquidated_amount' => number_format($liquidatedAmount, 2, '.', ''),
                'receipt_path' => $receiptPath ?? $locked->receipt_path,
                'status' => FuelAllowance::STATUS_SUBMITTED,
                'liquidation_idempotency_key' => $idempotencyKey,
            ]);
            $locked->save();

            AuditLog::query()->create([
                'actor_id' => $actorId,
                'action' => 'fleet.allowance.liquidation_submitted',
                'auditable_type' => FuelAllowance::class,
                'auditable_id' => $locked->id,
                'new_values' => [
                    'liquidated_amount' => (float) $locked->liquidated_amount,
                    'receipt_path' => $locked->receipt_path,
                ],
            ]);

            return ['allowance' => $locked, 'replayed' => false];
        });
    }

    public function approveLiquidation(FuelAllowance $allowance, int $approverId): FuelAllowance
    {
        return DB::transaction(function () use ($allowance, $approverId): FuelAllowance {
            /** @var FuelAllowance $locked */
            $locked = FuelAllowance::query()->lockForUpdate()->findOrFail($allowance->id);

            if ($locked->status !== FuelAllowance::STATUS_SUBMITTED) {
                throw new AllowanceStateException(
                    (string) $locked->status,
                    'Only a submitted liquidation can be approved.'
                );
            }

            $locked->fill([
                'status' => FuelAllowance::STATUS_APPROVED,
                'approved_by' => $approverId,
                'approved_at' => now(),
            ]);
            $locked->save();

            AuditLog::query()->create([
                'actor_id' => $approverId,
                'action' => 'fleet.allowance.approved',
                'auditable_type' => FuelAllowance::class,
                'auditable_id' => $locked->id,
                'new_values' => ['status' => FuelAllowance::STATUS_APPROVED],
            ]);

            return $locked;
        });
    }
}
