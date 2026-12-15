<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\RefuelLog;
use App\Models\User;

class RefuelLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['driver', 'fleet_manager', 'super_admin']);
    }

    public function view(User $user, RefuelLog $refuelLog): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        if ($user->hasRole('fleet_manager')) {
            return $user->fleet_id !== null
                && $refuelLog->fleet_id !== null
                && (int) $user->fleet_id === (int) $refuelLog->fleet_id;
        }

        return (int) $refuelLog->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['driver', 'fleet_manager', 'super_admin']);
    }

    public function update(User $user, RefuelLog $refuelLog): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return (int) $refuelLog->user_id === (int) $user->id;
    }

    public function delete(User $user, RefuelLog $refuelLog): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return (int) $refuelLog->user_id === (int) $user->id;
    }
}
