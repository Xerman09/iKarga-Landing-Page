<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\PriceReport;
use App\Models\User;

class PriceReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['driver', 'station_staff', 'super_admin']);
    }

    public function view(User $user, PriceReport $priceReport): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return (int) $priceReport->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['driver', 'station_staff', 'super_admin']);
    }

    public function update(User $user, PriceReport $priceReport): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return (int) $priceReport->user_id === (int) $user->id;
    }

    public function delete(User $user, PriceReport $priceReport): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return (int) $priceReport->user_id === (int) $user->id;
    }

    public function moderate(User $user): bool
    {
        return $user->hasRole('super_admin');
    }
}
