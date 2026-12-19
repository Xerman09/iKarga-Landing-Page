<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FuelAllowance;
use App\Models\User;

class FuelAllowancePolicy
{
    public function view(User $user, FuelAllowance $allowance): bool
    {
        return $this->fleetManagerOrAssignedDriver($user, $allowance);
    }

    public function liquidate(User $user, FuelAllowance $allowance): bool
    {
        return $this->fleetManagerOrAssignedDriver($user, $allowance);
    }

    public function approve(User $user, FuelAllowance $allowance): bool
    {
        // Segregation of duties: nobody approves a liquidation they submitted
        // or an allowance issued to themselves.
        if ($user->owns($allowance->liquidated_by) || $user->owns($allowance->driver_id)) {
            return false;
        }

        return $user->managesFleet($allowance->fleet_id);
    }

    /**
     * Fleet managers are scoped to their fleet (no driver fallback);
     * everyone else must be the allowance's assigned driver.
     */
    private function fleetManagerOrAssignedDriver(User $user, FuelAllowance $allowance): bool
    {
        if ($user->isSuperAdmin() || $user->hasRole('fleet_manager')) {
            return $user->managesFleet($allowance->fleet_id);
        }

        return $user->owns($allowance->driver_id);
    }
}
