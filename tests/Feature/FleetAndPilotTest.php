<?php

declare(strict_types=1);

use App\Jobs\DetectFuelAnomalyJob;
use App\Jobs\GenerateFleetAuditReportJob;
use App\Livewire\Fleet\CorridorWhitelistManager;
use App\Livewire\Fleet\SavingsDashboard;
use App\Livewire\Fleet\VehicleManager;
use App\Livewire\Pilot\RegionalPriceHeatmap;
use App\Models\Fleet;
use App\Models\FleetWhitelistedStation;
use App\Models\FuelAllowance;
use App\Models\FuelAnomaly;
use App\Models\FuelPrice;
use App\Models\RefuelLog;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\FleetSavingsAggregator;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

/**
 * Helper to create a user with confirmed 2FA/MFA.
 *
 * @param  array<string, mixed>  $attributes
 */
function createMfaUser(string $role, array $attributes = []): User
{
    $user = User::factory()->create(array_merge([
        'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
        'two_factor_confirmed_at' => now(),
        'timezone' => 'Asia/Manila',
        'currency' => 'PHP',
    ], $attributes));

    $user->assignRole($role);

    return $user;
}

it('enforces MFA and strict multi-tenant fleet isolation on /fleet and Livewire components', function (): void {
    $fleetA = Fleet::query()->create(['name' => 'Metro Express Coop', 'code' => 'MET-01']);
    $fleetB = Fleet::query()->create(['name' => 'South Corridor Logistics', 'code' => 'SCL-02']);

    $driver = User::factory()->create(['fleet_id' => $fleetA->id]);
    $driver->assignRole('driver');
    $this->actingAs($driver)->get('/fleet')->assertForbidden();

    // Fleet manager WITHOUT confirmed MFA must be redirected to 2FA setup
    $managerNoMfa = User::factory()->create(['fleet_id' => $fleetA->id]);
    $managerNoMfa->assignRole('fleet_manager');
    $this->actingAs($managerNoMfa)
        ->get('/fleet')
        ->assertRedirect('/user/two-factor-authentication');

    // Fleet manager WITH confirmed MFA accesses own fleet
    $managerA = createMfaUser('fleet_manager', ['fleet_id' => $fleetA->id]);
    $this->actingAs($managerA)
        ->get('/fleet')
        ->assertOk()
        ->assertSee('Metro Express Coop');

    // Cross-fleet access via query string is blocked (403)
    $this->actingAs($managerA)
        ->get('/fleet?fleet_id='.$fleetB->id)
        ->assertForbidden();

    // Cross-fleet Livewire mounts are blocked (403)
    Livewire::actingAs($managerA)
        ->test(VehicleManager::class, ['fleetId' => $fleetB->id])
        ->assertForbidden();

    Livewire::actingAs($managerA)
        ->test(SavingsDashboard::class, ['fleetId' => $fleetB->id])
        ->assertForbidden();

    Livewire::actingAs($managerA)
        ->test(CorridorWhitelistManager::class, ['fleetId' => $fleetB->id])
        ->assertForbidden();
});

it('aggregates multi-vehicle fleet savings with zero N+1 queries across 15+ units', function (): void {
    $fleet = Fleet::query()->create(['name' => 'Alpha Delivery Fleet', 'code' => 'ADF-10']);
    $station = Station::query()->create([
        'name' => 'Cleanfuel C5',
        'brand' => 'Cleanfuel',
        'address' => 'C5 Road, Pasig',
        'city' => 'Pasig',
    ]);

    $driver = User::factory()->create(['fleet_id' => $fleet->id]);
    $driver->assignRole('driver');

    for ($i = 1; $i <= 15; $i++) {
        $vehicle = Vehicle::query()->create([
            'fleet_id' => $fleet->id,
            'assigned_driver_id' => $driver->id,
            'plate_number' => sprintf('IKR-%03d', $i),
            'vehicle_type' => 'delivery_van',
            'fuel_type' => 'diesel',
            'expected_km_per_liter' => 10.00,
        ]);

        RefuelLog::query()->create([
            'user_id' => $driver->id,
            'fleet_id' => $fleet->id,
            'vehicle_id' => $vehicle->id,
            'station_id' => $station->id,
            'fuel_type' => 'diesel',
            'liters' => 40.00,
            'price_per_liter' => 56.00,
            'total_amount' => 2240.00,
            'baseline_price' => 59.00,
            'savings_amount' => 120.00,
            'odometer_km' => 10000 + ($i * 400),
            'idempotency_key' => 'seed-n1-'.$i,
        ]);
    }

    DB::flushQueryLog();
    DB::enableQueryLog();

    $summary = app(FleetSavingsAggregator::class)->summarizeFleet($fleet->id);
    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    expect($summary['vehicle_count'])->toBe(15)
        ->and($summary['refuel_count'])->toBe(15)
        ->and($summary['total_liters'])->toBe(600.0)
        ->and($summary['actual_spend'])->toBe(33600.0)
        ->and($summary['baseline_spend'])->toBe(35400.0)
        ->and($summary['total_savings'])->toBe(1800.0)
        ->and($summary['per_unit'])->toHaveCount(15);

    // Strictly constant query count: 1 vehicles + 1 eager assignedDriver + 1 grouped refuel_logs = 3 queries
    expect(count($queries))->toBeLessThanOrEqual(3);
});

it('pins route-corridor whitelisted stations and scopes mobile driver API to the driver fleet', function (): void {
    $fleetA = Fleet::query()->create(['name' => 'North PUV Coop', 'code' => 'NPUV-1']);
    $fleetB = Fleet::query()->create(['name' => 'East Freight Inc', 'code' => 'EFI-2']);

    $stationA = Station::query()->create([
        'name' => 'Petron Commonwealth',
        'brand' => 'Petron',
        'address' => 'Commonwealth Ave, QC',
        'city' => 'Quezon City',
        'is_partner_verified' => true,
    ]);

    $stationB = Station::query()->create([
        'name' => 'Shell Marcos Hwy',
        'brand' => 'Shell',
        'address' => 'Marcos Hwy, Marikina',
        'city' => 'Marikina',
    ]);

    $managerA = createMfaUser('fleet_manager', ['fleet_id' => $fleetA->id]);
    $driverA = User::factory()->create(['fleet_id' => $fleetA->id]);
    $driverA->assignRole('driver');

    Livewire::actingAs($managerA)
        ->test(CorridorWhitelistManager::class, ['fleetId' => $fleetA->id])
        ->set('corridorName', 'EDSA - Commonwealth Franchise')
        ->set('stationId', (string) $stationA->id)
        ->call('pinStation')
        ->assertHasNoErrors();

    FleetWhitelistedStation::query()->create([
        'fleet_id' => $fleetB->id,
        'station_id' => $stationB->id,
        'corridor_name' => 'Marikina East Route',
        'is_active' => true,
    ]);

    Sanctum::actingAs($driverA);

    $response = $this->getJson('/api/v1/fleet/whitelisted-stations');
    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.station_id', $stationA->id)
        ->assertJsonPath('data.0.corridor_name', 'EDSA - Commonwealth Franchise');
});

it('detects off-route refueling, abnormal refuel frequency, and sudden km/L efficiency drops', function (): void {
    $fleet = Fleet::query()->create(['name' => 'Visayas Hauling', 'code' => 'VH-01']);

    $approvedStation = Station::query()->create([
        'name' => 'Unioil EDSA',
        'brand' => 'Unioil',
        'address' => 'EDSA, Mandaluyong',
        'city' => 'Mandaluyong',
    ]);

    $offRouteStation = Station::query()->create([
        'name' => 'Unknown Backroad Gas',
        'brand' => 'Independent',
        'address' => 'Backroad, Rizal',
        'city' => 'Antipolo',
    ]);

    FleetWhitelistedStation::query()->create([
        'fleet_id' => $fleet->id,
        'station_id' => $approvedStation->id,
        'corridor_name' => 'Main EDSA Corridor',
        'is_active' => true,
    ]);

    $driver = User::factory()->create(['fleet_id' => $fleet->id]);
    $driver->assignRole('driver');

    $vehicle = Vehicle::query()->create([
        'fleet_id' => $fleet->id,
        'assigned_driver_id' => $driver->id,
        'plate_number' => 'VHC-900',
        'vehicle_type' => 'truck',
        'fuel_type' => 'diesel',
        'expected_km_per_liter' => 10.00,
    ]);

    // 2 normal refuels at approved station
    RefuelLog::query()->create([
        'user_id' => $driver->id,
        'fleet_id' => $fleet->id,
        'vehicle_id' => $vehicle->id,
        'station_id' => $approvedStation->id,
        'fuel_type' => 'diesel',
        'liters' => 30.00,
        'price_per_liter' => 56.00,
        'total_amount' => 1680.00,
        'baseline_price' => 58.00,
        'savings_amount' => 60.00,
        'odometer_km' => 50000,
        'idempotency_key' => 'anom-1',
    ]);

    RefuelLog::query()->create([
        'user_id' => $driver->id,
        'fleet_id' => $fleet->id,
        'vehicle_id' => $vehicle->id,
        'station_id' => $approvedStation->id,
        'fuel_type' => 'diesel',
        'liters' => 30.00,
        'price_per_liter' => 56.00,
        'total_amount' => 1680.00,
        'baseline_price' => 58.00,
        'savings_amount' => 60.00,
        'odometer_km' => 50300,
        'idempotency_key' => 'anom-2',
    ]);

    // 3rd refuel within 24h: off-route + only 100km driven on 40L (2.5 km/L vs 10.0 km/L expected)
    $suspectLog = RefuelLog::query()->create([
        'user_id' => $driver->id,
        'fleet_id' => $fleet->id,
        'vehicle_id' => $vehicle->id,
        'station_id' => $offRouteStation->id,
        'fuel_type' => 'diesel',
        'liters' => 40.00,
        'price_per_liter' => 61.00,
        'total_amount' => 2440.00,
        'baseline_price' => 58.00,
        'savings_amount' => -120.00,
        'odometer_km' => 50400,
        'idempotency_key' => 'anom-3',
    ]);

    (new DetectFuelAnomalyJob($suspectLog->id))->handle();

    $types = FuelAnomaly::query()
        ->where('refuel_log_id', $suspectLog->id)
        ->where('severity', 'danger')
        ->pluck('anomaly_type')
        ->sort()
        ->values()
        ->all();

    expect($types)->toBe([
        FuelAnomaly::TYPE_ABNORMAL_FREQUENCY,
        FuelAnomaly::TYPE_EFFICIENCY_DROP,
        FuelAnomaly::TYPE_OFF_ROUTE,
    ]);
});

it('enforces Idempotency-Key and tenant isolation on fuel allowance disbursement, liquidation, and approval', function (): void {
    $fleetA = Fleet::query()->create(['name' => 'Cebu Liner', 'code' => 'CBL-01']);
    $fleetB = Fleet::query()->create(['name' => 'Davao Liner', 'code' => 'DVL-02']);

    $managerA = createMfaUser('fleet_manager', ['fleet_id' => $fleetA->id]);
    $managerB = createMfaUser('fleet_manager', ['fleet_id' => $fleetB->id]);
    $driverA = User::factory()->create(['fleet_id' => $fleetA->id]);
    $driverA->assignRole('driver');

    Sanctum::actingAs($managerA);

    // Missing Idempotency-Key must be rejected with 400
    $this->postJson('/api/v1/fleet/allowances', [
        'driver_id' => $driverA->id,
        'amount' => 2500.00,
    ])->assertStatus(400)
        ->assertJsonPath('error.code', 'IDEMPOTENCY_KEY_REQUIRED');

    // First valid disbursement creates allowance (201)
    $first = $this->withHeaders(['Idempotency-Key' => 'disburse-key-001'])
        ->postJson('/api/v1/fleet/allowances', [
            'driver_id' => $driverA->id,
            'amount' => 2500.00,
            'notes' => 'Weekly diesel allowance',
        ]);

    $first->assertCreated()
        ->assertJsonPath('data.status', 'issued')
        ->assertJsonPath('data.idempotent_replay', false);

    $allowanceId = (int) $first->json('data.id');

    // Replaying the exact same Idempotency-Key returns 200 with zero duplicate rows
    $replay = $this->withHeaders(['Idempotency-Key' => 'disburse-key-001'])
        ->postJson('/api/v1/fleet/allowances', [
            'driver_id' => $driverA->id,
            'amount' => 2500.00,
        ]);

    $replay->assertOk()
        ->assertJsonPath('data.id', $allowanceId)
        ->assertJsonPath('data.idempotent_replay', true);

    expect(FuelAllowance::query()->count())->toBe(1);

    // Driver submits liquidation idempotently
    Sanctum::actingAs($driverA);
    $this->withHeaders(['Idempotency-Key' => 'liquidate-key-001'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/liquidate", [
            'liquidated_amount' => 2420.50,
        ])
        ->assertOk()
        ->assertJsonPath('data.status', 'submitted')
        ->assertJsonPath('data.idempotent_replay', false);

    // Cross-fleet manager cannot approve Fleet A's allowance
    Sanctum::actingAs($managerB);
    $this->withHeaders(['Idempotency-Key' => 'approve-cross-fleet'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/approve")
        ->assertForbidden();

    // Fleet A manager approves liquidation
    Sanctum::actingAs($managerA);
    $this->withHeaders(['Idempotency-Key' => 'approve-key-001'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/approve")
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');
});

it('exports weekly/monthly CSV and PDF fleet audit reports and queues large fleet exports', function (): void {
    Queue::fake();

    $fleet = Fleet::query()->create(['name' => 'Manila Freight Corp', 'code' => 'MFC-99']);
    $manager = createMfaUser('fleet_manager', ['fleet_id' => $fleet->id]);

    $csvResponse = $this->actingAs($manager)->get('/fleet/reports/export?format=csv&period=weekly');
    $csvResponse->assertOk();
    expect($csvResponse->headers->get('Content-Type'))->toContain('text/csv')
        ->and((string) $csvResponse->getContent())->toContain('"Unit Plate","Vehicle Type","Fuel Grade"')
        ->and((string) $csvResponse->getContent())->toContain('FLEET TOTAL');

    $pdfResponse = $this->actingAs($manager)->get('/fleet/reports/export?format=pdf&period=monthly');
    $pdfResponse->assertOk();
    expect($pdfResponse->headers->get('Content-Type'))->toContain('application/pdf')
        ->and((string) $pdfResponse->getContent())->toStartWith('%PDF-1.4');

    $queuedResponse = $this->actingAs($manager)->get('/fleet/reports/export?format=pdf&period=monthly&queued=1');
    $queuedResponse->assertStatus(202)
        ->assertJsonPath('data.queued', true);

    Queue::assertPushedOn('exports', GenerateFleetAuditReportJob::class);
});

it('scopes /pilot workspace to pilot_viewer with MFA and renders anonymized regional price heatmaps without PII', function (): void {
    $driver = User::factory()->create([
        'name' => 'Juan Confidential Driver',
        'email' => 'juan.secret@example.ph',
    ]);
    $driver->assignRole('driver');

    $this->actingAs($driver)->get('/pilot')->assertForbidden();

    $pilotViewer = createMfaUser('pilot_viewer');

    $station1 = Station::query()->create([
        'name' => 'Seaoil Ortigas',
        'brand' => 'Seaoil',
        'address' => 'Ortigas Ave, Pasig',
        'city' => 'Pasig',
    ]);

    $station2 = Station::query()->create([
        'name' => 'Petron Pasig',
        'brand' => 'Petron',
        'address' => 'C5, Pasig',
        'city' => 'Pasig',
    ]);

    FuelPrice::query()->create([
        'station_id' => $station1->id,
        'fuel_type' => 'diesel',
        'price' => 54.50,
        'source' => 'partner',
        'verified_at' => now(),
    ]);

    FuelPrice::query()->create([
        'station_id' => $station2->id,
        'fuel_type' => 'diesel',
        'price' => 58.50,
        'source' => 'crowdsourced',
        'verified_at' => now(),
    ]);

    $this->actingAs($pilotViewer)
        ->get('/pilot?window=60')
        ->assertOk()
        ->assertSee('60-Day Pilot')
        ->assertSee('Anonymized Regional Price Transparency Heatmap')
        ->assertDontSee('Juan Confidential Driver')
        ->assertDontSee('juan.secret@example.ph');

    Livewire::actingAs($pilotViewer)
        ->test(RegionalPriceHeatmap::class)
        ->assertSee('Pasig')
        ->assertDontSee('Juan Confidential Driver')
        ->assertDontSee('juan.secret@example.ph');
});
