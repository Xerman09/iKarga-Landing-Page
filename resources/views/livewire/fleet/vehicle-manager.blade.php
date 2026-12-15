<section id="fleet-vehicles" aria-labelledby="fleet-vehicles-heading" class="rounded-2xl border border-border-subtle bg-bg-surface p-6">
    <div class="flex flex-col justify-between gap-4 border-b border-border-subtle pb-4 sm:flex-row sm:items-center">
        <div>
            <h2 id="fleet-vehicles-heading" class="font-display text-lg font-bold text-text-primary">
                Fleet Vehicles ({{ $vehicles->count() }})
            </h2>
            <p class="mt-0.5 text-xs text-text-secondary">
                Register fleet units, assign drivers, and set expected km/L efficiency baselines for anomaly detection.
            </p>
        </div>

        <div class="relative w-full sm:w-64">
            <x-lucide-search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-secondary" aria-hidden="true" />
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Search plate number..."
                aria-label="Search fleet vehicles by plate number"
                class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-canvas py-2 pl-9 pr-3 text-sm text-text-primary focus:border-brand-primary focus:outline-none"
            >
        </div>
    </div>

    @if ($statusMessage)
        <div role="status" class="mt-4 flex items-center gap-2 rounded-xl border border-status-savings/40 bg-status-savings/10 px-4 py-3 text-sm text-text-primary">
            <x-lucide-check-circle-2 class="h-4 w-4 text-status-savings" aria-hidden="true" />
            <span>{{ $statusMessage }}</span>
        </div>
    @endif

    @if ($errorMessage)
        <div class="mt-4">
            <x-ui.error-state :message="$errorMessage" />
        </div>
    @endif

    <form wire:submit="saveVehicle" class="mt-5 grid grid-cols-1 gap-4 rounded-xl border border-border-subtle bg-bg-canvas p-4 sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label for="plate-number" class="mb-1 block text-xs font-semibold text-text-primary">Plate Number</label>
            <input
                id="plate-number"
                type="text"
                wire:model.defer="plateNumber"
                placeholder="NCR-1234"
                class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm uppercase text-text-primary focus:border-brand-primary focus:outline-none"
            >
            @error('plateNumber')
                <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
            @enderror
        </div>

        <div x-on:searchable-select-changed="$wire.set('vehicleType', $event.detail.value)">
            <x-ui.searchable-select
                name="vehicle_type"
                label="Vehicle Type"
                search-placeholder="Filter types..."
                :options="$vehicleTypeOptions"
                :selected="$vehicleType"
            />
        </div>

        <div x-on:searchable-select-changed="$wire.set('fuelType', $event.detail.value)">
            <x-ui.searchable-select
                name="vehicle_fuel_type"
                label="Fuel Grade"
                search-placeholder="Filter grades..."
                :options="$gradeOptions"
                :selected="$fuelType"
            />
        </div>

        <div x-on:searchable-select-changed="$wire.set('assignedDriverId', $event.detail.value)">
            <x-ui.searchable-select
                name="assigned_driver_id"
                label="Assigned Driver"
                placeholder="Unassigned"
                search-placeholder="Search fleet drivers..."
                :options="$driverOptions"
                :selected="$assignedDriverId"
            />
            @error('assignedDriverId')
                <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="expected-km-l" class="mb-1 block text-xs font-semibold text-text-primary">Expected km/L</label>
            <input
                id="expected-km-l"
                type="number"
                step="0.1"
                min="1"
                max="100"
                wire:model.defer="expectedKmPerLiter"
                class="min-h-11 w-full rounded-lg border border-border-subtle bg-bg-surface px-3 py-2 font-numeric text-sm text-text-primary focus:border-brand-primary focus:outline-none"
            >
            @error('expectedKmPerLiter')
                <p class="mt-1 text-xs text-status-danger">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end gap-2 sm:col-span-2 lg:col-span-5">
            @if ($editingVehicleId !== null)
                <button
                    type="button"
                    wire:click="resetForm"
                    class="inline-flex min-h-10 items-center rounded-lg border border-border-subtle bg-bg-surface px-4 py-2 text-xs font-semibold text-text-primary"
                >
                    Cancel Edit
                </button>
            @endif
            <button
                type="submit"
                class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-brand-primary px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90"
            >
                <x-lucide-plus-circle class="h-4 w-4" aria-hidden="true" />
                <span>{{ $editingVehicleId !== null ? 'Update Vehicle' : 'Add Vehicle' }}</span>
            </button>
        </div>
    </form>

    <div wire:loading.delay wire:target="saveVehicle,deleteVehicle" class="mt-4">
        <x-ui.skeleton-loader :lines="3" :show-header="false" />
    </div>

    <div wire:loading.remove wire:target="saveVehicle,deleteVehicle" class="mt-5">
        @if ($vehicles->isEmpty())
            <x-ui.empty-state
                title="No vehicles registered yet"
                description="Add your first fleet unit above to track per-unit savings and fuel efficiency."
            />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-border-subtle text-left text-sm">
                    <thead>
                        <tr class="text-xs font-semibold uppercase tracking-wider text-text-secondary">
                            <th scope="col" class="py-3 pr-4">Plate</th>
                            <th scope="col" class="px-4 py-3">Type</th>
                            <th scope="col" class="px-4 py-3">Fuel Grade</th>
                            <th scope="col" class="px-4 py-3">Assigned Driver</th>
                            <th scope="col" class="px-4 py-3">Expected km/L</th>
                            <th scope="col" class="py-3 pl-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-subtle">
                        @foreach ($vehicles as $vehicle)
                            <tr class="hover:bg-brand-tint/60">
                                <td class="whitespace-nowrap py-3 pr-4 font-numeric font-bold text-text-primary">
                                    {{ $vehicle->plate_number }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-text-secondary">
                                    {{ $vehicleTypeOptions[$vehicle->vehicle_type] ?? $vehicle->vehicle_type }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-text-primary">
                                    {{ $gradeOptions[$vehicle->fuel_type] ?? $vehicle->fuel_type }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-text-secondary">
                                    {{ $vehicle->assignedDriver ? $vehicle->assignedDriver->name : 'Unassigned' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-numeric text-text-primary">
                                    {{ number_format((float) $vehicle->expected_km_per_liter, 2) }} km/L
                                </td>
                                <td class="whitespace-nowrap py-3 pl-4 text-right">
                                    <button
                                        type="button"
                                        wire:click="editVehicle({{ $vehicle->id }})"
                                        class="mr-2 text-xs font-semibold text-brand-primary hover:underline"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="deleteVehicle({{ $vehicle->id }})"
                                        class="text-xs font-semibold text-status-danger hover:underline"
                                    >
                                        Archive
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
