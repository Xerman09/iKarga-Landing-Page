<?php

declare(strict_types=1);

use App\Models\FuelPrice;
use App\Models\Station;
use App\Models\StationPromo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('returns filtered nearby stations from local cache without calling Google Places', function (): void {
    // Guarantees zero external HTTP calls during map/nearby queries
    Http::preventStrayRequests();

    $driverLat = 14.5995;
    $driverLng = 120.9842;

    $cheapNearby = Station::query()->create([
        'name' => 'Cleanfuel Quiapo',
        'brand' => 'Cleanfuel',
        'address' => 'Quezon Blvd, Manila',
        'city' => 'Manila',
        'latitude' => 14.6020,
        'longitude' => 120.9850,
        'is_partner_verified' => true,
        'is_24_hours' => true,
        'payment_methods_json' => ['cash', 'gcash', 'card'],
    ]);

    $expensiveNearby = Station::query()->create([
        'name' => 'Shell Espana',
        'brand' => 'Shell',
        'address' => 'Espana Blvd, Manila',
        'city' => 'Manila',
        'latitude' => 14.6080,
        'longitude' => 120.9900,
        'is_24_hours' => false,
        'payment_methods_json' => ['cash'],
    ]);

    // ~25km away in Cavite (outside 5km radius)
    $farStation = Station::query()->create([
        'name' => 'Petron Cavite',
        'brand' => 'Petron',
        'address' => 'Aguinaldo Hwy, Cavite',
        'city' => 'Imus',
        'latitude' => 14.4297,
        'longitude' => 120.9367,
        'is_24_hours' => true,
    ]);

    FuelPrice::query()->create([
        'station_id' => $cheapNearby->id,
        'fuel_type' => 'diesel',
        'price' => 54.00,
        'source' => 'partner',
        'verified_at' => now()->subMinutes(10),
    ]);

    FuelPrice::query()->create([
        'station_id' => $expensiveNearby->id,
        'fuel_type' => 'diesel',
        'price' => 59.00,
        'source' => 'crowdsourced',
        'verified_at' => now()->subMinutes(30),
    ]);

    FuelPrice::query()->create([
        'station_id' => $farStation->id,
        'fuel_type' => 'diesel',
        'price' => 50.00,
        'source' => 'partner',
        'verified_at' => now(),
    ]);

    $response = $this->getJson("/api/v1/stations/nearby?lat={$driverLat}&lng={$driverLng}&radius_km=5&fuel_type=diesel&sort=net_savings");

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.id', $cheapNearby->id)
        ->assertJsonPath('data.0.is_lowest_nearby', true)
        ->assertJsonPath('data.0.price.source_label', 'Partner Verified')
        ->assertJsonPath('meta.pagination.total', 2);

    // Filter by is_24_hours=1 and payment_method=gcash
    $filtered = $this->getJson("/api/v1/stations/nearby?lat={$driverLat}&lng={$driverLng}&radius_km=5&is_24_hours=1&payment_method=gcash");
    $filtered
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $cheapNearby->id);
});

it('returns full station details, all fuel grades, active promos, and freshness timestamp', function (): void {
    $station = Station::query()->create([
        'name' => 'Petron Makati Ave',
        'brand' => 'Petron',
        'address' => 'Makati Ave, Makati',
        'city' => 'Makati',
        'latitude' => 14.5590,
        'longitude' => 121.0290,
        'is_partner_verified' => true,
        'is_24_hours' => true,
        'amenities_json' => ['restroom', 'air_water'],
        'payment_methods_json' => ['cash', 'gcash'],
    ]);

    FuelPrice::query()->create([
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'price' => 55.25,
        'source' => 'partner',
        'verified_at' => now()->subMinutes(15),
    ]);

    FuelPrice::query()->create([
        'station_id' => $station->id,
        'fuel_type' => 'unleaded_91',
        'price' => 59.80,
        'source' => 'partner',
        'verified_at' => now()->subMinutes(15),
    ]);

    StationPromo::query()->create([
        'station_id' => $station->id,
        'title' => 'PUV Morning Rebate',
        'fuel_type' => 'diesel',
        'discount_per_liter' => 1.50,
        'target_segment' => 'puv_cooperative',
        'is_active' => true,
    ]);

    StationPromo::query()->create([
        'station_id' => $station->id,
        'title' => 'Expired Promo',
        'fuel_type' => 'diesel',
        'discount_per_liter' => 2.00,
        'is_active' => false,
    ]);

    $response = $this->getJson("/api/v1/stations/{$station->id}");

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'Petron Makati Ave')
        ->assertJsonPath('data.price_source_label', 'Partner Verified')
        ->assertJsonPath('data.fuel_prices.diesel.formatted', '₱55.25')
        ->assertJsonPath('data.fuel_prices.unleaded_91.formatted', '₱59.80')
        ->assertJsonCount(1, 'data.active_promos')
        ->assertJsonPath('data.active_promos.0.title', 'PUV Morning Rebate');

    expect($response->json('data.freshness_timestamp'))->not->toBeNull();
});
