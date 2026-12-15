<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\StationPromo;
use App\Models\User;

class StationPromoPolicy
{
    public function view(User $user, StationPromo $promo): bool
    {
        return $this->canManageStation($user, (int) $promo->station_id);
    }

    public function update(User $user, StationPromo $promo): bool
    {
        return $this->canManageStation($user, (int) $promo->station_id);
    }

    public function delete(User $user, StationPromo $promo): bool
    {
        return $this->canManageStation($user, (int) $promo->station_id);
    }

    private function canManageStation(User $user, int $stationId): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('station_staff')
            && $user->station_id !== null
            && (int) $user->station_id === $stationId;
    }
}
