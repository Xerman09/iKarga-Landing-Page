<?php

declare(strict_types=1);

namespace App\Livewire\Fleet;

use App\Livewire\Partner\LivePricePublisher;
use App\Models\AuditLog;
use App\Models\Fleet;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DoeBaselineService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;

class VehicleManager extends Component
{
    public int $fleetId;

    public ?int $editingVehicleId = null;

    public string $plateNumber = '';

    public string $vehicleType = 'modern_jeepney';

    public string $fuelType = 'diesel';

    public string $assignedDriverId = '';

    public string $expectedKmPerLiter = '10.00';

    public string $search = '';

    public ?string $statusMessage = null;

    public ?string $errorMessage = null;

    /**
     * @var array<string, string>
     */
    public const VEHICLE_TYPES = [
        'modern_jeepney' => 'Modern Jeepney (PUV)',
        'uv_express' => 'UV Express / Van',
        'delivery_truck' => 'Delivery Truck (4W/6W)',
        'sedan_tnvs' => 'Sedan / TNVS',
        'motorcycle' => 'Delivery Motorcycle',
    ];

    public function mount(int $fleetId): void
    {
        $this->fleetId = $fleetId;
        $this->resolveAuthorizedFleet();
    }

    public function saveVehicle(): void
    {
        $this->statusMessage = null;
        $this->errorMessage = null;

        $fleet = $this->resolveAuthorizedFleet();

        $uniquePlateRule = Rule::unique('vehicles', 'plate_number');
        if ($this->editingVehicleId !== null) {
            $uniquePlateRule = $uniquePlateRule->ignore($this->editingVehicleId);
        }

        $validated = $this->validate([
            'plateNumber' => ['required', 'string', 'max:32', $uniquePlateRule],
            'vehicleType' => ['required', 'string', Rule::in(array_keys(self::VEHICLE_TYPES))],
            'fuelType' => ['required', 'string', Rule::in(DoeBaselineService::FUEL_GRADES)],
            'assignedDriverId' => ['nullable', 'integer', 'exists:users,id'],
            'expectedKmPerLiter' => ['required', 'numeric', 'min:1', 'max:100'],
        ]);

        $driverId = $validated['assignedDriverId'] !== null && $validated['assignedDriverId'] !== ''
            ? (int) $validated['assignedDriverId']
            : null;

        if ($driverId !== null) {
            $driverBelongsToFleet = User::query()
                ->where('id', $driverId)
                ->where('fleet_id', $fleet->id)
                ->exists();

            if (! $driverBelongsToFleet) {
                $this->addError('assignedDriverId', 'Assigned driver must belong to this fleet.');

                return;
            }
        }

        $attributes = [
            'fleet_id' => $fleet->id,
            'plate_number' => strtoupper(trim((string) $validated['plateNumber'])),
            'vehicle_type' => $validated['vehicleType'],
            'fuel_type' => $validated['fuelType'],
            'assigned_driver_id' => $driverId,
            'expected_km_per_liter' => number_format((float) $validated['expectedKmPerLiter'], 2, '.', ''),
        ];

        if ($this->editingVehicleId !== null) {
            /** @var User $user */
            $user = Auth::user();
            $vehicle = Vehicle::query()
                ->where('fleet_id', $fleet->id)
                ->where('is_deleted', false)
                ->findOrFail($this->editingVehicleId);

            Gate::forUser($user)->authorize('update', $vehicle);

            $oldValues = $vehicle->only(['plate_number', 'vehicle_type', 'fuel_type', 'assigned_driver_id', 'expected_km_per_liter']);
            $vehicle->fill($attributes);
            $vehicle->save();

            AuditLog::query()->create([
                'actor_id' => Auth::id(),
                'action' => 'fleet.vehicle.updated',
                'auditable_type' => Vehicle::class,
                'auditable_id' => $vehicle->id,
                'old_values' => $oldValues,
                'new_values' => $attributes,
            ]);

            $this->statusMessage = sprintf('Updated vehicle %s.', $vehicle->plate_number);
        } else {
            $vehicle = Vehicle::query()->create($attributes);

            AuditLog::query()->create([
                'actor_id' => Auth::id(),
                'action' => 'fleet.vehicle.created',
                'auditable_type' => Vehicle::class,
                'auditable_id' => $vehicle->id,
                'new_values' => $attributes,
            ]);

            $this->statusMessage = sprintf('Added vehicle %s to fleet.', $vehicle->plate_number);
        }

        $this->resetForm();
        $this->dispatch('fleet-vehicles-updated');
    }

    public function editVehicle(int $vehicleId): void
    {
        $fleet = $this->resolveAuthorizedFleet();

        /** @var User $user */
        $user = Auth::user();
        $vehicle = Vehicle::query()
            ->where('fleet_id', $fleet->id)
            ->where('is_deleted', false)
            ->findOrFail($vehicleId);

        Gate::forUser($user)->authorize('update', $vehicle);

        $this->editingVehicleId = (int) $vehicle->id;
        $this->plateNumber = $vehicle->plate_number;
        $this->vehicleType = $vehicle->vehicle_type;
        $this->fuelType = $vehicle->fuel_type;
        $this->assignedDriverId = $vehicle->assigned_driver_id !== null ? (string) $vehicle->assigned_driver_id : '';
        $this->expectedKmPerLiter = number_format((float) $vehicle->expected_km_per_liter, 2, '.', '');
    }

    public function deleteVehicle(int $vehicleId): void
    {
        $fleet = $this->resolveAuthorizedFleet();

        /** @var User $user */
        $user = Auth::user();
        $vehicle = Vehicle::query()
            ->where('fleet_id', $fleet->id)
            ->where('is_deleted', false)
            ->findOrFail($vehicleId);

        Gate::forUser($user)->authorize('delete', $vehicle);

        $plate = $vehicle->plate_number;
        $vehicle->delete();

        AuditLog::query()->create([
            'actor_id' => Auth::id(),
            'action' => 'fleet.vehicle.deleted',
            'auditable_type' => Vehicle::class,
            'auditable_id' => $vehicleId,
            'old_values' => ['plate_number' => $plate],
        ]);

        $this->statusMessage = sprintf('Archived vehicle %s.', $plate);
        $this->dispatch('fleet-vehicles-updated');
    }

    public function resetForm(): void
    {
        $this->editingVehicleId = null;
        $this->plateNumber = '';
        $this->vehicleType = 'modern_jeepney';
        $this->fuelType = 'diesel';
        $this->assignedDriverId = '';
        $this->expectedKmPerLiter = '10.00';
    }

    public function render(): View
    {
        $fleet = $this->resolveAuthorizedFleet();

        $query = Vehicle::query()
            ->with('assignedDriver:id,name,email')
            ->where('fleet_id', $fleet->id)
            ->where('is_deleted', false)
            ->orderBy('plate_number');

        if (trim($this->search) !== '') {
            $term = '%'.strtolower(trim($this->search)).'%';
            $query->whereRaw('LOWER(plate_number) LIKE ?', [$term]);
        }

        $vehicles = $query->get();

        $driverOptions = User::query()
            ->where('fleet_id', $fleet->id)
            ->where('is_deleted', false)
            ->orderBy('name')
            ->get(['id', 'name', 'email'])
            ->mapWithKeys(fn (User $u): array => [(string) $u->id => sprintf('%s (%s)', $u->name, $u->email)])
            ->all();

        return view('livewire.fleet.vehicle-manager', [
            'vehicles' => $vehicles,
            'vehicleTypeOptions' => self::VEHICLE_TYPES,
            'gradeOptions' => LivePricePublisher::GRADE_LABELS,
            'driverOptions' => $driverOptions,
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

        Gate::forUser($user)->authorize('manageVehicles', $fleet);

        return $fleet;
    }
}
