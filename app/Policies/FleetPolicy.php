<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Fleet;
use App\Models\User;

class FleetPolicy
{
    public function view(User $user, Fleet $fleet): bool
    {
        return $user->managesFleet($fleet->id);
    }

    public function update(User $user, Fleet $fleet): bool
    {
        return $user->managesFleet($fleet->id);
    }

    public function manageVehicles(User $user, Fleet $fleet): bool
    {
        return $user->managesFleet($fleet->id);
    }
}
