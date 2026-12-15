<?php

declare(strict_types=1);

use App\Jobs\ApplyTuesdayPriceAdjustmentJob;
use App\Models\FuelPrice;
use App\Models\Station;
use App\Services\DoeBaselineService;
use App\Services\FuelPriceResolver;
use App\Services\GooglePlacesStationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('syncs stations and opportunistic fuelOptions prices via Google Places API (New)', function (): void {
    config()->set('services.google_maps.api_key', 'test-google-key');

    Http::fake([
        'https://places.googleapis.com/v1/places:searchNearby' => Http::response([
            'places' => [
                [
                    'id' => 'ChIJ_ikarga_test_1',
                    'displayName' => ['text' => 'Petron EDSA Ortigas'],
                    'formattedAddress' => 'EDSA, Mandaluyong, Metro Manila, Philippines',
                    'location' => ['latitude' => 14.5855, 'longitude' => 121.0567],
                    'fuelOptions' => [
                        'fuelPrices' => [
                            [
                                'type' => 'DIESEL',
                                'price' => ['currencyCode' => 'PHP', 'units' => '55', 'nanos' => 800000000],
                                'updateTime' => '2026-12-15T01:00:00Z',
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $this->artisan('ikarga:sync-stations', [
        '--lat' => 14.5855,
        '--lng' => 121.0567,
        '--radius' => 3000,
    ])->assertSuccessful();

    Http::assertSent(function ($request): bool {
        return $request->url() === 'https://places.googleapis.com/v1/places:searchNearby'
            && $request->hasHeader('X-Goog-FieldMask', GooglePlacesStationService::FIELD_MASK);
    });

    $station = Station::query()->where('google_place_id', 'ChIJ_ikarga_test_1')->firstOrFail();
    expect($station->brand)->toBe('Petron');

    $price = FuelPrice::query()->where('station_id', $station->id)->firstOrFail();
    expect($price->fuel_type)->toBe('diesel');
    expect((float) $price->price)->toBe(55.80);
    expect($price->source)->toBe('google_places');
});

it('enforces strict 4-tier FuelPriceResolver precedence', function (): void {
    $station = Station::query()->create([
        'name' => 'Shell Ayala',
        'brand' => 'Shell',
        'address' => 'Ayala Ave, Makati',
        'city' => 'Makati',
        'latitude' => 14.5547,
        'longitude' => 121.0244,
    ]);

    app(DoeBaselineService::class)->importRows([
        [
            'city' => 'Makati',
            'brand' => 'Shell',
            'fuel_type' => 'diesel',
            'prevailing_price' => 60.00,
            'effective_date' => '2026-12-15',
        ],
    ]);

    $resolver = app(FuelPriceResolver::class);

    // Tier 4 DOE baseline fallback when no station fuel_prices exist
    $tier4 = $resolver->resolveForStation($station, 'diesel');
    expect($tier4)->not->toBeNull();
    expect($tier4['source'])->toBe('doe_baseline');
    expect($tier4['price'])->toBe(60.00);
    expect($tier4['tier'])->toBe(4);

    // Tier 3 Google Places overrides Tier 4
    FuelPrice::query()->create([
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'price' => 58.90,
        'source' => 'google_places',
        'verified_at' => now()->subHours(2),
    ]);
    expect($resolver->resolveForStation($station, 'diesel')['source'])->toBe('google_places');

    // Tier 2 OCR/Crowdsourced overrides Tier 3
    FuelPrice::query()->create([
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'price' => 57.50,
        'source' => 'ocr_verified',
        'verified_at' => now()->subHour(),
    ]);
    expect($resolver->resolveForStation($station, 'diesel')['source'])->toBe('ocr_verified');

    // Tier 1 Partner overrides Tier 2 even if Tier 2 was inserted more recently
    FuelPrice::query()->create([
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'price' => 56.25,
        'source' => 'partner',
        'verified_at' => now()->subHours(3),
    ]);

    $tier1 = $resolver->resolveForStation($station, 'diesel');
    expect($tier1['source'])->toBe('partner');
    expect($tier1['price'])->toBe(56.25);
    expect($tier1['tier'])->toBe(1);
});

it('applies Tuesday uniform weekly deltas only to stations without fresher Tier 1-2 updates', function (): void {
    $effectiveAt = now('Asia/Manila')->setTime(6, 0);

    $staleStation = Station::query()->create([
        'name' => 'Caltex Espana',
        'brand' => 'Caltex',
        'address' => 'Espana Blvd, Manila',
        'city' => 'Manila',
    ]);

    FuelPrice::query()->create([
        'station_id' => $staleStation->id,
        'fuel_type' => 'diesel',
        'price' => 60.00,
        'source' => 'google_places',
        'verified_at' => $effectiveAt->copy()->subDays(2),
    ]);

    $freshPartnerStation = Station::query()->create([
        'name' => 'Cleanfuel Taft',
        'brand' => 'Cleanfuel',
        'address' => 'Taft Ave, Manila',
        'city' => 'Manila',
    ]);

    FuelPrice::query()->create([
        'station_id' => $freshPartnerStation->id,
        'fuel_type' => 'diesel',
        'price' => 54.50,
        'source' => 'partner',
        'verified_at' => $effectiveAt->copy()->addMinutes(5),
    ]);

    (new ApplyTuesdayPriceAdjustmentJob(
        deltas: ['diesel' => -4.00],
        effectiveAtIso: $effectiveAt->toIso8601String()
    ))->handle(app(DoeBaselineService::class));

    $staleLatest = FuelPrice::query()
        ->where('station_id', $staleStation->id)
        ->where('source', 'estimated_tuesday_delta')
        ->first();

    expect($staleLatest)->not->toBeNull();
    expect((float) $staleLatest->price)->toBe(56.00);

    $partnerEstimated = FuelPrice::query()
        ->where('station_id', $freshPartnerStation->id)
        ->where('source', 'estimated_tuesday_delta')
        ->exists();

    expect($partnerEstimated)->toBeFalse();
});
