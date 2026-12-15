<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\FuelAllowance;
use App\Models\User;

class FuelAllowancePolicy
{
    public function view(User $user, FuelAllowance $allowance): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('fleet_manager')) {
            return $user->fleet_id !== null && (int) $user->fleet_id === (int) $allowance->fleet_id;
        }

        return (int) $user->id === (int) $allowance->driver_id;
    }

    public function liquidate(User $user, FuelAllowance $allowance): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('fleet_manager')) {
            return $user->fleet_id !== null && (int) $user->fleet_id === (int) $allowance->fleet_id;
        }

        return (int) $user->id === (int) $allowance->driver_id;
    }

    public function approve(User $user, FuelAllowance $allowance): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('fleet_manager')
            && $user->fleet_id !== null
            && (int) $user->fleet_id === (int) $allowance->fleet_id;
    }
}
