<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

use App\Models\Fleet;
use App\Models\Station;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

/**
 * Loads a live (not soft-deleted) Fleet or Station and authorizes the current
 * user against its policy ability. Tenant rules live in User::managesFleet()
 * and User::managesStation(), reached through the policies.
 */
trait AuthorizesTenantRecords
{
    protected function authorizedFleet(int $fleetId, string $ability): Fleet
    {
        $fleet = Fleet::query()
            ->where('is_deleted', false)
            ->findOrFail($fleetId);

        Gate::forUser($this->tenantUser())->authorize($ability, $fleet);

        return $fleet;
    }

    protected function authorizedStation(int $stationId, string $ability): Station
    {
        $station = Station::query()
            ->where('is_deleted', false)
            ->findOrFail($stationId);

        Gate::forUser($this->tenantUser())->authorize($ability, $station);

        return $station;
    }

    private function tenantUser(): User
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        return $user;
    }
}
