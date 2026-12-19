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
        return $user->managesFleet($vehicle->fleet_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['fleet_manager', 'super_admin']);
    }

    public function update(User $user, Vehicle $vehicle): bool
    {
        return $user->managesFleet($vehicle->fleet_id);
    }

    public function delete(User $user, Vehicle $vehicle): bool
    {
        return $user->managesFleet($vehicle->fleet_id);
    }
}
