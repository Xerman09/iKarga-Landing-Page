<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FuelPrice;
use App\Models\User;

class FuelPricePolicy
{
    public function update(User $user, FuelPrice $fuelPrice): bool
    {
        return $user->managesStation($fuelPrice->station_id);
    }

    public function delete(User $user, FuelPrice $fuelPrice): bool
    {
        return $user->managesStation($fuelPrice->station_id);
    }
}
