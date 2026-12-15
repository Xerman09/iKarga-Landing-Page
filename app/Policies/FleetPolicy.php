<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Fleet;
use App\Models\User;

class FleetPolicy
{
    public function view(User $user, Fleet $fleet): bool
    {
        return $this->managesFleet($user, (int) $fleet->id);
    }

    public function update(User $user, Fleet $fleet): bool
    {
        return $this->managesFleet($user, (int) $fleet->id);
    }

    public function manageVehicles(User $user, Fleet $fleet): bool
    {
        return $this->managesFleet($user, (int) $fleet->id);
    }

    private function managesFleet(User $user, int $fleetId): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('fleet_manager')
            && $user->fleet_id !== null
            && (int) $user->fleet_id === $fleetId;
    }
}
