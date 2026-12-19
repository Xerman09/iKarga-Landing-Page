<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\StationPromo;
use App\Models\User;

class StationPromoPolicy
{
    public function view(User $user, StationPromo $promo): bool
    {
        return $user->managesStation($promo->station_id);
    }

    public function update(User $user, StationPromo $promo): bool
    {
        return $user->managesStation($promo->station_id);
    }

    public function delete(User $user, StationPromo $promo): bool
    {
        return $user->managesStation($promo->station_id);
    }
}
