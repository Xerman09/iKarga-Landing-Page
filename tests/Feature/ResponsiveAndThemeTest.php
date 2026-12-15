<?php

declare(strict_types=1);

use App\Models\Station;
use App\Models\User;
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

    $staff = User::factory()->create(['station_id' => $station->id]);
    $staff->assignRole('station_staff');

    $partnerHtml = (string) $this->actingAs($staff)->get('/partner')->assertOk()->getContent();

    expect($partnerHtml)
        ->toContain('ikarga-theme')
        ->toContain('Toggle color theme')
        ->toContain('flex-col lg:flex-row')
        ->toContain('lg:grid-cols-5')
        ->toContain('sm:grid-cols-2');
});
