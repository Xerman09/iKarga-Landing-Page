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

        $deviceName = $validated['device_name'] ?? 'ikarga-mobile';
        $token = $user->createToken($deviceName)->plainTextToken;

        return ApiResponse::success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->formatUser($user),
        ]);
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
