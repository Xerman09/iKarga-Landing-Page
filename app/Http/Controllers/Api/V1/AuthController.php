<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Models\User;
use App\Support\ApiResponse;
use App\Support\DateFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\TwoFactorAuthenticationProvider;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
            'timezone' => $validated['timezone'] ?? 'Asia/Manila',
            'currency' => $validated['currency'] ?? 'PHP',
            'default_fuel_type' => $validated['default_fuel_type'] ?? 'diesel',
            'reward_points' => 0,
        ]);

        Role::query()->firstOrCreate(['name' => 'driver', 'guard_name' => 'web']);
        $user->assignRole('driver');

        $deviceName = $validated['device_name'] ?? 'ikarga-mobile';
        $token = $user->createToken($deviceName)->plainTextToken;

        return ApiResponse::created([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
        ]);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()
            ->where('email', strtolower($validated['email']))
            ->where('is_deleted', false)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return ApiResponse::error(
                'INVALID_CREDENTIALS',
                'The provided credentials are incorrect.',
                401
            );
        }

        if ($user->is_banned) {
            return ApiResponse::error(
                'ACCOUNT_BANNED',
                'This account has been suspended.',
                403
            );
        }

        if ($user->hasConfirmedMfa()) {
            $mfaCode = $validated['mfa_code'] ?? null;
            $recoveryCode = $validated['recovery_code'] ?? null;

            if ($mfaCode === null && $recoveryCode === null) {
                return ApiResponse::error(
                    'MFA_CODE_REQUIRED',
                    'A two-factor authentication code is required for this account.',
                    401,
                    ['mfa_required' => true]
                );
            }

            if (! $this->passesSecondFactor($user, $mfaCode, $recoveryCode)) {
                return ApiResponse::error(
                    'INVALID_MFA_CODE',
                    'The provided two-factor authentication code is invalid.',
                    401,
                    ['mfa_required' => true]
                );
            }
        }

        $deviceName = $validated['device_name'] ?? 'ikarga-mobile';
        $token = $user->createToken($deviceName)->plainTextToken;

        return ApiResponse::success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
        ]);
    }

    /**
     * Verify a TOTP code or consume a single-use recovery code for an MFA-enrolled user.
     */
    private function passesSecondFactor(User $user, ?string $mfaCode, ?string $recoveryCode): bool
    {
        if ($mfaCode !== null) {
            $secret = Fortify::currentEncrypter()->decrypt((string) $user->two_factor_secret);

            return (bool) app(TwoFactorAuthenticationProvider::class)->verify($secret, $mfaCode);
        }

        if ($recoveryCode !== null) {
            $match = collect($user->recoveryCodes())
                ->first(fn (string $code): bool => hash_equals($code, $recoveryCode));

            if (is_string($match)) {
                $user->replaceRecoveryCode($match);

                return true;
            }
        }

        return false;
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user instanceof User) {
            $user->currentAccessToken()->delete();
        }

        return ApiResponse::success([
            'revoked' => true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'timezone' => $user->timezone,
            'currency' => $user->currency,
            'default_fuel_type' => $user->default_fuel_type,
            'reward_points' => $user->reward_points,
            'fleet_id' => $user->fleet_id,
            'station_id' => $user->station_id,
            'roles' => $user->getRoleNames()->values()->all(),
            'mfa_required' => $user->requiresMandatoryMfa(),
            'mfa_enabled' => $user->hasConfirmedMfa(),
            'created_at_formatted' => $user->created_at
                ? DateFormatter::format($user->created_at, $user->timezone)
                : null,
        ];
    }
}
