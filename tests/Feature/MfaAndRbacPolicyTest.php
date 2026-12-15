<?php

declare(strict_types=1);

use App\Models\Fleet;
use App\Models\FuelPrice;
use App\Models\PriceReport;
use App\Models\RefuelLog;
use App\Models\Station;
use App\Models\StationPromo;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);

    Route::middleware(['api', 'auth:sanctum', 'mfa.required'])
        ->get('/api/v1/_test-mfa-protected', fn () => response()->json(['success' => true]));
});

it('enforces mandatory confirmed MFA for privileged roles only', function (): void {
    $fleetManager = User::factory()->create();
    $fleetManager->assignRole('fleet_manager');

    $this->actingAs($fleetManager, 'sanctum')
        ->getJson('/api/v1/_test-mfa-protected')
        ->assertForbidden()
        ->assertJsonPath('error.code', 'MFA_REQUIRED');

    $fleetManager->forceFill([
        'two_factor_secret' => encrypt('TESTSECRET123456'),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->actingAs($fleetManager->refresh(), 'sanctum')
        ->getJson('/api/v1/_test-mfa-protected')
        ->assertOk()
        ->assertJsonPath('success', true);

    $driver = User::factory()->create();
    $driver->assignRole('driver');

    $this->actingAs($driver, 'sanctum')
        ->getJson('/api/v1/_test-mfa-protected')
        ->assertOk();
});

it('isolates drivers to their own refuel_logs and price_reports', function (): void {
    $station = Station::query()->create([
        'name' => 'Petron EDSA',
        'brand' => 'Petron',
        'address' => 'EDSA, Quezon City',
        'city' => 'Quezon City',
    ]);

    $driverA = User::factory()->create();
    $driverA->assignRole('driver');

    $driverB = User::factory()->create();
    $driverB->assignRole('driver');

    $logA = RefuelLog::query()->create([
        'user_id' => $driverA->id,
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'liters' => 30.00,
        'price_per_liter' => 56.50,
        'total_amount' => 1695.00,
    ]);

    $reportA = PriceReport::query()->create([
        'user_id' => $driverA->id,
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'reported_price' => 56.50,
        'status' => PriceReport::STATUS_PENDING,
    ]);

    expect(Gate::forUser($driverA)->allows('view', $logA))->toBeTrue();
    expect(Gate::forUser($driverA)->allows('update', $logA))->toBeTrue();
    expect(Gate::forUser($driverB)->allows('view', $logA))->toBeFalse();
    expect(Gate::forUser($driverB)->allows('update', $logA))->toBeFalse();

    expect(Gate::forUser($driverA)->allows('view', $reportA))->toBeTrue();
    expect(Gate::forUser($driverA)->allows('update', $reportA))->toBeTrue();
    expect(Gate::forUser($driverB)->allows('view', $reportA))->toBeFalse();
    expect(Gate::forUser($driverB)->allows('update', $reportA))->toBeFalse();
});

it('scopes station_staff strictly to their assigned station_id', function (): void {
    $stationA = Station::query()->create([
        'name' => 'Shell Makati',
        'brand' => 'Shell',
        'address' => 'Ayala Ave, Makati',
        'city' => 'Makati',
    ]);

    $stationB = Station::query()->create([
        'name' => 'Caltex BGC',
        'brand' => 'Caltex',
        'address' => '32nd St, Taguig',
        'city' => 'Taguig',
    ]);

    $staffA = User::factory()->create(['station_id' => $stationA->id]);
    $staffA->assignRole('station_staff');

    $priceA = FuelPrice::query()->create([
        'station_id' => $stationA->id,
        'fuel_type' => 'diesel',
        'price' => 57.10,
        'source' => 'partner',
    ]);

    $priceB = FuelPrice::query()->create([
        'station_id' => $stationB->id,
        'fuel_type' => 'diesel',
        'price' => 58.20,
        'source' => 'partner',
    ]);

    $promoB = StationPromo::query()->create([
        'station_id' => $stationB->id,
        'title' => 'PUV Discount',
        'discount_per_liter' => 1.50,
    ]);

    expect(Gate::forUser($staffA)->allows('managePrices', $stationA))->toBeTrue();
    expect(Gate::forUser($staffA)->allows('managePrices', $stationB))->toBeFalse();
    expect(Gate::forUser($staffA)->allows('update', $priceA))->toBeTrue();
    expect(Gate::forUser($staffA)->allows('update', $priceB))->toBeFalse();
    expect(Gate::forUser($staffA)->allows('update', $promoB))->toBeFalse();
});

it('scopes fleet_manager strictly to their assigned fleet_id', function (): void {
    $fleetA = Fleet::query()->create(['name' => 'Metro Express Coop', 'code' => 'MEC-01']);
    $fleetB = Fleet::query()->create(['name' => 'North Logistics', 'code' => 'NLO-02']);

    $managerA = User::factory()->create(['fleet_id' => $fleetA->id]);
    $managerA->assignRole('fleet_manager');

    $vehicleA = Vehicle::query()->create([
        'fleet_id' => $fleetA->id,
        'plate_number' => 'NCR-1234',
        'fuel_type' => 'diesel',
        'expected_km_per_liter' => 10.50,
    ]);

    $vehicleB = Vehicle::query()->create([
        'fleet_id' => $fleetB->id,
        'plate_number' => 'NCR-9876',
        'fuel_type' => 'diesel',
        'expected_km_per_liter' => 9.00,
    ]);

    expect(Gate::forUser($managerA)->allows('view', $fleetA))->toBeTrue();
    expect(Gate::forUser($managerA)->allows('view', $fleetB))->toBeFalse();
    expect(Gate::forUser($managerA)->allows('update', $vehicleA))->toBeTrue();
    expect(Gate::forUser($managerA)->allows('update', $vehicleB))->toBeFalse();
});
