<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FuelPrice;
use App\Models\User;

class FuelPricePolicy
{
    public function update(User $user, FuelPrice $fuelPrice): bool
    {
        return $this->canManageStation($user, (int) $fuelPrice->station_id);
    }

    public function delete(User $user, FuelPrice $fuelPrice): bool
    {
        return $this->canManageStation($user, (int) $fuelPrice->station_id);
    }

    private function canManageStation(User $user, int $stationId): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('station_staff')
            && $user->station_id !== null
            && (int) $user->station_id === $stationId;
    }
}
