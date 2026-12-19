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
        if ($user->isSuperAdmin() || $user->hasRole('fleet_manager')) {
            return $user->managesFleet($refuelLog->fleet_id);
        }

        return $user->owns($refuelLog->user_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['driver', 'fleet_manager', 'super_admin']);
    }

    public function update(User $user, RefuelLog $refuelLog): bool
    {
        return $user->isSuperAdmin() || $user->owns($refuelLog->user_id);
    }

    public function delete(User $user, RefuelLog $refuelLog): bool
    {
        return $user->isSuperAdmin() || $user->owns($refuelLog->user_id);
    }
}
