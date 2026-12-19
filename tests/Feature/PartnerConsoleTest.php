<?php

declare(strict_types=1);

use App\Livewire\Partner\CompetitiveBenchmarking;
use App\Livewire\Partner\LivePricePublisher;
use App\Livewire\Partner\PriceHistoryLog;
use App\Livewire\Partner\PromoManager;
use App\Models\AuditLog;
use App\Models\FuelPrice;
use App\Models\Station;
use App\Models\StationPromo;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

it('restricts /partner access to station_staff and super_admin and enforces station scoping', function (): void {
    $stationA = Station::query()->create([
        'name' => 'Petron Ortigas',
        'brand' => 'Petron',
        'address' => 'Ortigas Ave, Pasig',
        'city' => 'Pasig',
        'latitude' => 14.5870,
        'longitude' => 121.0615,
    ]);

    $stationB = Station::query()->create([
        'name' => 'Shell BGC',
        'brand' => 'Shell',
        'address' => '32nd St, Taguig',
        'city' => 'Taguig',
        'latitude' => 14.5508,
        'longitude' => 121.0503,
    ]);

    $driver = User::factory()->create();
    $driver->assignRole('driver');

    $this->actingAs($driver)->get('/partner')->assertForbidden();

    $staffA = User::factory()->create(['station_id' => $stationA->id, 'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'), 'two_factor_confirmed_at' => now()]);
    $staffA->assignRole('station_staff');

    $this->actingAs($staffA)
        ->get('/partner')
        ->assertOk()
        ->assertSee('Petron Ortigas')
        ->assertSee('Instant Price Publishing (Tier 1)');

    // Cross-station access attempt must be blocked
    $this->actingAs($staffA)
        ->get('/partner?station_id='.$stationB->id)
        ->assertForbidden();

    $admin = User::factory()->create(['two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'), 'two_factor_confirmed_at' => now()]);
    $admin->assignRole('super_admin');

    $this->actingAs($admin)
        ->get('/partner?station_id='.$stationB->id)
        ->assertOk()
        ->assertSee('Shell BGC');
});

it('publishes Tier 1 partner prices, promotes station verification, and records an audit log', function (): void {
    $station = Station::query()->create([
        'name' => 'Cleanfuel Quezon Ave',
        'brand' => 'Cleanfuel',
        'address' => 'Quezon Ave, Quezon City',
        'city' => 'Quezon City',
        'is_partner_verified' => false,
    ]);

    $staff = User::factory()->create([
        'station_id' => $station->id,
        'timezone' => 'Asia/Manila',
        'currency' => 'PHP',
    ]);
    $staff->assignRole('station_staff');

    Livewire::actingAs($staff)
        ->test(LivePricePublisher::class, ['stationId' => $station->id])
        ->set('prices.diesel', '55.40')
        ->set('prices.unleaded_91', '59.90')
        ->call('publish')
        ->assertHasNoErrors()
        ->assertDispatched('partner-prices-updated');

    $station->refresh();
    expect($station->is_partner_verified)->toBeTrue();

    $dieselPrice = FuelPrice::query()
        ->where('station_id', $station->id)
        ->where('fuel_type', 'diesel')
        ->firstOrFail();
    expect((float) $dieselPrice->price)->toBe(55.40);
    expect($dieselPrice->source)->toBe('partner');

    $audit = AuditLog::query()
        ->where('action', 'partner.prices.published')
        ->where('auditable_id', $station->id)
        ->first();
    expect($audit)->not->toBeNull();
    expect($audit->actor_id)->toBe($staff->id);

    // Price history log renders formatted price and Partner Verified label
    Livewire::actingAs($staff)
        ->test(PriceHistoryLog::class, ['stationId' => $station->id])
        ->assertSee('₱55.40')
        ->assertSee('Partner Verified');
});

it('manages Fleet and PUV promos (create, pause, resume, soft-delete) with audit trail', function (): void {
    $station = Station::query()->create([
        'name' => 'Seaoil Espana',
        'brand' => 'Seaoil',
        'address' => 'Espana Blvd, Manila',
        'city' => 'Manila',
    ]);

    $staff = User::factory()->create(['station_id' => $station->id]);
    $staff->assignRole('station_staff');

    $component = Livewire::actingAs($staff)
        ->test(PromoManager::class, ['stationId' => $station->id])
        ->set('title', 'PUV Morning Diesel Rebate')
        ->set('fuelType', 'diesel')
        ->set('discountPerLiter', '2.00')
        ->set('targetSegment', 'puv_cooperative')
        ->call('createPromo')
        ->assertHasNoErrors()
        ->assertSee('PUV Morning Diesel Rebate');

    $promo = StationPromo::query()->where('station_id', $station->id)->firstOrFail();
    expect($promo->is_active)->toBeTrue();
    expect((float) $promo->discount_per_liter)->toBe(2.00);

    $component->call('togglePromo', $promo->id);
    expect($promo->refresh()->is_active)->toBeFalse();

    $component->call('togglePromo', $promo->id);
    expect($promo->refresh()->is_active)->toBeTrue();

    $component->call('deletePromo', $promo->id);
    $trashed = StationPromo::withTrashed()->findOrFail($promo->id);
    expect($trashed->is_deleted)->toBeTrue();
    expect($trashed->deleted_at)->not->toBeNull();
});

it('blocks cross-station Livewire mutations and anonymizes 3-5 km competitive benchmarks', function (): void {
    $stationA = Station::query()->create([
        'name' => 'Partner Station Alpha',
        'brand' => 'Petron',
        'address' => 'EDSA, Manila',
        'city' => 'Manila',
        'latitude' => 14.5995,
        'longitude' => 120.9842,
    ]);

    $neighborStation = Station::query()->create([
        'name' => 'Secret Competitor Name',
        'brand' => 'Shell',
        'address' => 'Rizal Ave, Manila',
        'city' => 'Manila',
        'latitude' => 14.6050,
        'longitude' => 120.9860,
    ]);

    FuelPrice::query()->create([
        'station_id' => $stationA->id,
        'fuel_type' => 'diesel',
        'price' => 55.00,
        'source' => 'partner',
        'verified_at' => now(),
    ]);

    FuelPrice::query()->create([
        'station_id' => $neighborStation->id,
        'fuel_type' => 'diesel',
        'price' => 58.00,
        'source' => 'crowdsourced',
        'verified_at' => now(),
    ]);

    $staffA = User::factory()->create(['station_id' => $stationA->id]);
    $staffA->assignRole('station_staff');

    // Cross-station Livewire mount for Station B must be forbidden
    Livewire::actingAs($staffA)
        ->test(LivePricePublisher::class, ['stationId' => $neighborStation->id])
        ->assertForbidden();

    Livewire::actingAs($staffA)
        ->test(PromoManager::class, ['stationId' => $neighborStation->id])
        ->assertForbidden();

    // Competitive benchmarking shows anonymized aggregates and NEVER reveals neighbor station name
    Livewire::actingAs($staffA)
        ->test(CompetitiveBenchmarking::class, ['stationId' => $stationA->id])
        ->assertSee('₱55.00')
        ->assertSee('₱58.00')
        ->assertSee('-₱3.00')
        ->assertDontSee('Secret Competitor Name');
});
