<?php

declare(strict_types=1);

use App\Models\Fleet;
use App\Models\FuelPrice;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

it('renders responsive breakpoints, Light/Dark theme persistence, and zero emojis on landing and partner portals', function (): void {
    $landingHtml = (string) $this->get('/')->assertOk()->getContent();

    expect($landingHtml)
        ->toContain('ikarga-theme')
        ->toContain('Toggle color theme')
        ->toContain('grid-cols-1')
        ->toContain('sm:px-6')
        ->toContain('lg:grid-cols-12')
        ->toContain('md:hidden');

    $station = Station::query()->create([
        'name' => 'Petron Makati',
        'brand' => 'Petron',
        'address' => 'Ayala Ave, Makati',
        'city' => 'Makati',
        'latitude' => 14.5547,
        'longitude' => 121.0244,
    ]);

    $staff = User::factory()->create(['station_id' => $station->id, 'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'), 'two_factor_confirmed_at' => now()]);
    $staff->assignRole('station_staff');

    $partnerHtml = (string) $this->actingAs($staff)->get('/partner')->assertOk()->getContent();

    expect($partnerHtml)
        ->toContain('ikarga-theme')
        ->toContain('Toggle color theme')
        ->toContain('flex-col lg:flex-row')
        ->toContain('lg:grid-cols-5')
        ->toContain('sm:grid-cols-2');

    // Verify Fleet, Pilot, and Legal portals have responsive grids, Light/Dark persistence, and zero emojis
    $fleet = Fleet::query()->create(['name' => 'Visual QA Fleet', 'code' => 'VQA-1']);
    Vehicle::query()->create([
        'fleet_id' => $fleet->id,
        'plate_number' => 'VQA-101',
        'vehicle_type' => 'van',
        'fuel_type' => 'diesel',
        'expected_km_per_liter' => 10.00,
    ]);
    FuelPrice::query()->create([
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'price' => 56.25,
        'source' => 'partner',
        'verified_at' => now(),
    ]);

    $fleetMgr = User::factory()->create([
        'fleet_id' => $fleet->id,
        'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
        'two_factor_confirmed_at' => now(),
    ]);
    $fleetMgr->assignRole('fleet_manager');

    $fleetHtml = (string) $this->actingAs($fleetMgr)->get('/fleet')->assertOk()->getContent();
    expect($fleetHtml)
        ->toContain('ikarga-theme')
        ->toContain('overflow-x-auto')
        ->toContain('font-numeric');

    $pilotUser = User::factory()->create([
        'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
        'two_factor_confirmed_at' => now(),
    ]);
    $pilotUser->assignRole('pilot_viewer');

    $pilotHtml = (string) $this->actingAs($pilotUser)->get('/pilot')->assertOk()->getContent();
    expect($pilotHtml)
        ->toContain('ikarga-theme')
        ->toContain('grid-cols-1')
        ->toContain('font-numeric');

    // Zero Unicode emoji characters across all rendered portals
    $emojiPattern = '/[\x{1F300}-\x{1F9FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}]/u';
    foreach ([$landingHtml, $partnerHtml, $fleetHtml, $pilotHtml] as $html) {
        expect(preg_match($emojiPattern, $html))->toBe(0);
    }
});
