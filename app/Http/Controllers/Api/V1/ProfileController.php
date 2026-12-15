<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdatePreferencesRequest;
use App\Models\User;
use App\Support\ApiResponse;
use App\Support\DateFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return ApiResponse::success($this->formatProfile($user));
    }

    public function updatePreferences(UpdatePreferencesRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $user->fill($request->validated());
        $user->save();

        return ApiResponse::success($this->formatProfile($user->refresh()));
    }

    /**
     * @return array<string, mixed>
     */
    private function formatProfile(User $user): array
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
