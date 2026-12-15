<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\Vehicle;

class VehiclePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['fleet_manager', 'super_admin']);
    }

    public function view(User $user, Vehicle $vehicle): bool
    {
        return $this->managesFleet($user, (int) $vehicle->fleet_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['fleet_manager', 'super_admin']);
    }

    public function update(User $user, Vehicle $vehicle): bool
    {
        return $this->managesFleet($user, (int) $vehicle->fleet_id);
    }

    public function delete(User $user, Vehicle $vehicle): bool
    {
        return $this->managesFleet($user, (int) $vehicle->fleet_id);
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
