<?php

declare(strict_types=1);

namespace App\Livewire\Fleet;

use App\Models\AuditLog;
use App\Models\Fleet;
use App\Models\FleetWhitelistedStation;
use App\Models\Station;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class CorridorWhitelistManager extends Component
{
    public int $fleetId;

    public string $corridorName = '';

    public string $stationId = '';

    public ?string $statusMessage = null;

    public function mount(int $fleetId): void
    {
        $this->fleetId = $fleetId;
        $this->resolveAuthorizedFleet();
    }

    public function pinStation(): void
    {
        $this->statusMessage = null;
        $fleet = $this->resolveAuthorizedFleet();

        $validated = $this->validate([
            'corridorName' => ['required', 'string', 'max:140'],
            'stationId' => ['required', 'integer', 'exists:stations,id'],
        ]);

        $record = FleetWhitelistedStation::query()->updateOrCreate(
            [
                'fleet_id' => $fleet->id,
                'station_id' => (int) $validated['stationId'],
                'corridor_name' => trim((string) $validated['corridorName']),
            ],
            [
                'is_active' => true,
                'is_deleted' => false,
                'deleted_at' => null,
            ]
        );

        AuditLog::query()->create([
            'actor_id' => Auth::id(),
            'action' => 'fleet.corridor.station_pinned',
            'auditable_type' => FleetWhitelistedStation::class,
            'auditable_id' => $record->id,
            'new_values' => [
                'fleet_id' => $fleet->id,
                'station_id' => $record->station_id,
                'corridor_name' => $record->corridor_name,
            ],
        ]);

        $this->reset(['corridorName', 'stationId']);
        $this->statusMessage = 'Pinned station to approved fleet corridor and synced to assigned drivers.';
    }

    public function removePin(int $whitelistId): void
    {
        $this->statusMessage = null;
        $fleet = $this->resolveAuthorizedFleet();

        $record = FleetWhitelistedStation::query()
            ->where('fleet_id', $fleet->id)
            ->where('is_deleted', false)
            ->findOrFail($whitelistId);

        $record->delete();

        $this->statusMessage = 'Removed station from approved corridor whitelist.';
    }

    public function render(): View
    {
        $fleet = $this->resolveAuthorizedFleet();

        $pinned = FleetWhitelistedStation::query()
            ->with('station:id,name,brand,city,address,is_partner_verified')
            ->where('fleet_id', $fleet->id)
            ->where('is_deleted', false)
            ->orderBy('corridor_name')
            ->get();

        $stationOptions = Station::query()
            ->where('is_deleted', false)
            ->orderBy('name')
            ->limit(200)
            ->get(['id', 'name', 'brand', 'city'])
            ->mapWithKeys(fn (Station $s): array => [(string) $s->id => sprintf('%s (%s — %s)', $s->name, $s->brand, $s->city)])
            ->all();

        return view('livewire.fleet.corridor-whitelist-manager', [
            'pinned' => $pinned,
            'stationOptions' => $stationOptions,
        ]);
    }

    private function resolveAuthorizedFleet(): Fleet
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $fleet = Fleet::query()
            ->where('is_deleted', false)
            ->findOrFail($this->fleetId);

        Gate::forUser($user)->authorize('update', $fleet);

        return $fleet;
    }
}
