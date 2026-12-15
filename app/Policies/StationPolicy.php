<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Station;
use App\Models\User;

class StationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Station $station): bool
    {
        return true;
    }

    public function update(User $user, Station $station): bool
    {
        return $this->managesStation($user, (int) $station->id);
    }

    public function managePrices(User $user, Station $station): bool
    {
        return $this->managesStation($user, (int) $station->id);
    }

    public function managePromos(User $user, Station $station): bool
    {
        return $this->managesStation($user, (int) $station->id);
    }

    private function managesStation(User $user, int $stationId): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('station_staff')
            && $user->station_id !== null
            && (int) $user->station_id === $stationId;
    }
}
