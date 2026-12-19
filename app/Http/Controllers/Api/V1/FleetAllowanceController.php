<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\AllowanceStateException;
use App\Exceptions\IdempotencyKeyConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\DisburseAllowanceRequest;
use App\Http\Requests\Api\V1\LiquidateAllowanceRequest;
use App\Models\Fleet;
use App\Models\FuelAllowance;
use App\Models\User;
use App\Services\FuelAllowanceService;
use App\Services\ImageSanitizerService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;

class FleetAllowanceController extends Controller
{
    public function __construct(
        private readonly FuelAllowanceService $allowanceService,
        private readonly ImageSanitizerService $imageSanitizer
    ) {}

    public function disburse(DisburseAllowanceRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->fleet_id === null) {
            return ApiResponse::error('FLEET_REQUIRED', 'User is not assigned to a fleet.', 403);
        }

        $fleet = Fleet::query()->where('is_deleted', false)->findOrFail($user->fleet_id);
        Gate::forUser($user)->authorize('update', $fleet);

        $validated = $request->validated();
        $idempotencyKey = trim((string) $request->header('Idempotency-Key'));

        try {
            $result = $this->allowanceService->disburse(
                fleet: $fleet,
                driverId: (int) $validated['driver_id'],
                vehicleId: isset($validated['vehicle_id']) ? (int) $validated['vehicle_id'] : null,
                amount: (float) $validated['amount'],
                idempotencyKey: $idempotencyKey,
                actorId: (int) $user->id,
                notes: isset($validated['notes']) ? (string) $validated['notes'] : null
            );
        } catch (IdempotencyKeyConflictException $exception) {
            return ApiResponse::error('IDEMPOTENCY_KEY_CONFLICT', $exception->getMessage(), 409);
        }

        $allowance = $result['allowance'];
        $status = $result['replayed'] ? 200 : 201;

        return ApiResponse::success([
            'id' => $allowance->id,
            'voucher_code' => $allowance->voucher_code,
            'amount' => (float) $allowance->amount,
            'status' => $allowance->status,
            'idempotent_replay' => $result['replayed'],
        ], [], $status);
    }

    public function liquidate(LiquidateAllowanceRequest $request, FuelAllowance $allowance): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('liquidate', $allowance);

        $validated = $request->validated();
        $idempotencyKey = trim((string) $request->header('Idempotency-Key'));

        // Fail fast before storing the receipt; the service re-checks under the row lock.
        // State errors (409) take precedence and are raised by the service.
        if (
            in_array($allowance->status, FuelAllowance::LIQUIDATABLE_STATUSES, true)
            && FuelAllowanceService::exceedsAllowance((float) $validated['liquidated_amount'], (string) $allowance->amount)
        ) {
            return ApiResponse::error(
                'LIQUIDATION_EXCEEDS_ALLOWANCE',
                'The liquidated amount cannot exceed the allowance amount.',
                422,
                ['allowance_amount' => (float) $allowance->amount]
            );
        }

        $receiptFile = $request->file('receipt');
        $receiptPath = $receiptFile instanceof UploadedFile
            ? $this->imageSanitizer->stripExifAndStore($receiptFile, 'allowance-receipts', 'receipt')
            : null;

        try {
            $result = $this->allowanceService->submitLiquidation(
                allowance: $allowance,
                liquidatedAmount: (float) $validated['liquidated_amount'],
                receiptPath: $receiptPath,
                idempotencyKey: $idempotencyKey,
                actorId: (int) $user->id
            );
        } catch (IdempotencyKeyConflictException $exception) {
            return ApiResponse::error('IDEMPOTENCY_KEY_CONFLICT', $exception->getMessage(), 409);
        } catch (AllowanceStateException $exception) {
            return ApiResponse::error(
                'ALLOWANCE_NOT_LIQUIDATABLE',
                $exception->getMessage(),
                409,
                ['status' => $exception->currentStatus]
            );
        }

        $updated = $result['allowance'];

        return ApiResponse::success([
            'id' => $updated->id,
            'status' => $updated->status,
            'liquidated_amount' => (float) $updated->liquidated_amount,
            'idempotent_replay' => $result['replayed'],
        ]);
    }

    public function approve(Request $request, FuelAllowance $allowance): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        Gate::forUser($user)->authorize('approve', $allowance);

        try {
            $approved = $this->allowanceService->approveLiquidation($allowance, (int) $user->id);
        } catch (AllowanceStateException $exception) {
            return ApiResponse::error(
                'ALLOWANCE_NOT_APPROVABLE',
                $exception->getMessage(),
                409,
                ['status' => $exception->currentStatus]
            );
        }

        return ApiResponse::success([
            'id' => $approved->id,
            'status' => $approved->status,
        ]);
    }
}
