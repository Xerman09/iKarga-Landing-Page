<?php

declare(strict_types=1);

use App\Models\Fleet;
use App\Models\FuelAllowance;
use App\Models\RefuelLog;
use App\Models\Station;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);

    $this->fleetA = Fleet::query()->create(['name' => 'Metro Express Coop', 'code' => 'MET-01']);
    $this->fleetB = Fleet::query()->create(['name' => 'South Corridor Logistics', 'code' => 'SCL-02']);

    $this->stationA = Station::query()->create([
        'name' => 'Shell Makati', 'brand' => 'Shell', 'address' => 'Ayala Ave, Makati', 'city' => 'Makati',
    ]);
    $this->stationB = Station::query()->create([
        'name' => 'Caltex BGC', 'brand' => 'Caltex', 'address' => '32nd St, Taguig', 'city' => 'Taguig',
    ]);
});

it('lets super_admin manage any fleet and station', function (): void {
    $admin = User::factory()->create();
    $admin->assignRole('super_admin');

    expect($admin->isSuperAdmin())->toBeTrue()
        ->and($admin->managesFleet($this->fleetB->id))->toBeTrue()
        ->and($admin->managesStation($this->stationB->id))->toBeTrue()
        ->and($admin->managesFleet(null))->toBeTrue();
});

it('scopes fleet_manager to the assigned fleet only', function (): void {
    $manager = User::factory()->create(['fleet_id' => $this->fleetA->id]);
    $manager->assignRole('fleet_manager');

    expect($manager->managesFleet($this->fleetA->id))->toBeTrue()
        ->and($manager->managesFleet((string) $this->fleetA->id))->toBeTrue()
        ->and($manager->managesFleet($this->fleetB->id))->toBeFalse()
        ->and($manager->managesFleet(null))->toBeFalse()
        ->and($manager->managesStation($this->stationA->id))->toBeFalse();

    $unassigned = User::factory()->create();
    $unassigned->assignRole('fleet_manager');
    expect($unassigned->managesFleet($this->fleetA->id))->toBeFalse();
});

it('requires the matching role, not just a matching assignment', function (): void {
    $driver = User::factory()->create([
        'fleet_id' => $this->fleetA->id,
        'station_id' => $this->stationA->id,
    ]);
    $driver->assignRole('driver');

    expect($driver->managesFleet($this->fleetA->id))->toBeFalse()
        ->and($driver->managesStation($this->stationA->id))->toBeFalse();
});

it('scopes station_staff to the assigned station only', function (): void {
    $staff = User::factory()->create(['station_id' => $this->stationA->id]);
    $staff->assignRole('station_staff');

    expect($staff->managesStation($this->stationA->id))->toBeTrue()
        ->and($staff->managesStation($this->stationB->id))->toBeFalse()
        ->and($staff->managesStation(null))->toBeFalse()
        ->and($staff->managesFleet($this->fleetA->id))->toBeFalse();
});

it('resolves ownership by user id', function (): void {
    $user = User::factory()->create();

    expect($user->owns($user->id))->toBeTrue()
        ->and($user->owns((string) $user->id))->toBeTrue()
        ->and($user->owns($user->id + 1))->toBeFalse()
        ->and($user->owns(null))->toBeFalse();
});

it('keeps fleet managers off the driver fallback for allowances and refuel logs', function (): void {
    $manager = User::factory()->create(['fleet_id' => $this->fleetA->id]);
    $manager->assignRole('fleet_manager');

    $otherFleetAllowance = (new FuelAllowance)->forceFill([
        'fleet_id' => $this->fleetB->id,
        'driver_id' => $manager->id,
    ]);
    expect(Gate::forUser($manager)->allows('view', $otherFleetAllowance))->toBeFalse()
        ->and(Gate::forUser($manager)->allows('approve', $otherFleetAllowance))->toBeFalse();

    $ownFleetAllowance = (new FuelAllowance)->forceFill(['fleet_id' => $this->fleetA->id, 'driver_id' => 999]);
    expect(Gate::forUser($manager)->allows('view', $ownFleetAllowance))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('approve', $ownFleetAllowance))->toBeTrue();

    $driver = User::factory()->create(['fleet_id' => $this->fleetA->id]);
    $driver->assignRole('driver');
    $driverAllowance = (new FuelAllowance)->forceFill(['fleet_id' => $this->fleetA->id, 'driver_id' => $driver->id]);
    expect(Gate::forUser($driver)->allows('liquidate', $driverAllowance))->toBeTrue()
        ->and(Gate::forUser($driver)->allows('approve', $driverAllowance))->toBeFalse();

    $personalLog = (new RefuelLog)->forceFill(['fleet_id' => null, 'user_id' => $manager->id]);
    expect(Gate::forUser($manager)->allows('view', $personalLog))->toBeFalse()
        ->and(Gate::forUser($manager)->allows('update', $personalLog))->toBeTrue();
});
