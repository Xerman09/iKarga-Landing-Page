<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\FuelPrice;
use App\Models\Station;
use Carbon\Carbon;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GooglePlacesStationService
{
    public const FIELD_MASK = 'places.id,places.displayName,places.formattedAddress,places.location,places.fuelOptions';

    /**
     * Map Google Places FuelType enum values to iKarga fuel grades.
     *
     * @var array<string, string>
     */
    private const FUEL_TYPE_MAP = [
        'DIESEL' => 'diesel',
        'TRUCK_DIESEL' => 'diesel',
        'REGULAR_UNLEADED' => 'unleaded_91',
        'SP91' => 'unleaded_91',
        'MIDGRADE' => 'premium_95',
        'SP95' => 'premium_95',
        'SP95_E10' => 'premium_95',
        'PREMIUM' => 'premium_97',
        'SP98' => 'premium_97',
        'SP99' => 'premium_97',
    ];

    /**
     * Known Philippine fuel brands for automatic brand extraction from place names.
     *
     * @var list<string>
     */
    private const KNOWN_BRANDS = [
        'Petron',
        'Shell',
        'Caltex',
        'Seaoil',
        'Cleanfuel',
        'Phoenix',
        'Unioil',
        'Total',
        'PTT',
        'Jetti',
        'Flying V',
        'Rephil',
    ];

    /**
     * Search nearby gas stations via Google Maps Places API (New).
     *
     * @return list<array<string, mixed>>
     *
     * @throws RequestException
     */
    public function searchNearby(float $latitude, float $longitude, float $radiusMeters = 5000.0, int $maxResults = 20): array
    {
        $apiKey = (string) config('services.google_maps.api_key', '');
        if ($apiKey === '') {
            throw new RuntimeException('GOOGLE_MAPS_API_KEY is not configured.');
        }

        $endpoint = (string) config(
            'services.google_maps.places_endpoint',
            'https://places.googleapis.com/v1/places:searchNearby'
        );

        $response = Http::timeout(15)
            ->withHeaders([
                'X-Goog-Api-Key' => $apiKey,
                'X-Goog-FieldMask' => self::FIELD_MASK,
                'Content-Type' => 'application/json',
            ])
            ->post($endpoint, [
                'includedTypes' => ['gas_station'],
                'maxResultCount' => max(1, min(20, $maxResults)),
                'locationRestriction' => [
                    'circle' => [
                        'center' => [
                            'latitude' => $latitude,
                            'longitude' => $longitude,
                        ],
                        'radius' => max(100.0, min(50000.0, $radiusMeters)),
                    ],
                ],
            ])
            ->throw();

        /** @var list<array<string, mixed>> $places */
        $places = $response->json('places', []);

        return $places;
    }

    /**
     * Fetch nearby stations from Google Places and upsert them + opportunistic fuelOptions prices into local DB.
     *
     * @return array{stations_synced: int, prices_recorded: int}
     *
     * @throws RequestException
     */
    public function syncNearby(float $latitude, float $longitude, float $radiusMeters = 5000.0): array
    {
        $places = $this->searchNearby($latitude, $longitude, $radiusMeters);

        $stationsSynced = 0;
        $pricesRecorded = 0;

        foreach ($places as $place) {
            $placeId = isset($place['id']) ? (string) $place['id'] : null;
            if ($placeId === null || $placeId === '') {
                continue;
            }

            $name = (string) ($place['displayName']['text'] ?? 'Unknown Station');
            $address = (string) ($place['formattedAddress'] ?? '');
            $lat = isset($place['location']['latitude']) ? (float) $place['location']['latitude'] : null;
            $lng = isset($place['location']['longitude']) ? (float) $place['location']['longitude'] : null;

            $station = Station::query()->updateOrCreate(
                ['google_place_id' => $placeId],
                [
                    'name' => $name,
                    'brand' => $this->extractBrand($name),
                    'address' => $address,
                    'city' => $this->extractCity($address),
                    'province' => $this->extractProvince($address),
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'location' => ($lat !== null && $lng !== null && DB::getDriverName() !== 'pgsql')
                        ? sprintf('POINT(%F %F)', $lng, $lat)
                        : null,
                ]
            );

            if ($lat !== null && $lng !== null && DB::getDriverName() === 'pgsql') {
                DB::statement(
                    'UPDATE stations SET location = ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography WHERE id = ?',
                    [$lng, $lat, $station->id]
                );
            }

            $stationsSynced++;

            $fuelPrices = $place['fuelOptions']['fuelPrices'] ?? [];
            if (is_array($fuelPrices)) {
                foreach ($fuelPrices as $fuelEntry) {
                    if (! is_array($fuelEntry)) {
                        continue;
                    }

                    $googleType = strtoupper((string) ($fuelEntry['type'] ?? ''));
                    $fuelType = self::FUEL_TYPE_MAP[$googleType] ?? null;
                    $price = $this->parseMoney($fuelEntry['price'] ?? null);

                    if ($fuelType === null || $price === null || $price <= 0.0) {
                        continue;
                    }

                    $updateTime = isset($fuelEntry['updateTime'])
                        ? Carbon::parse((string) $fuelEntry['updateTime'])
                        : now();

                    FuelPrice::query()->create([
                        'station_id' => $station->id,
                        'fuel_type' => $fuelType,
                        'price' => number_format($price, 2, '.', ''),
                        'source' => 'google_places',
                        'verified_at' => $updateTime,
                        'expires_at' => $updateTime->copy()->addDays(7),
                    ]);

                    $pricesRecorded++;
                }
            }
        }

        return [
            'stations_synced' => $stationsSynced,
            'prices_recorded' => $pricesRecorded,
        ];
    }

    private function extractBrand(string $name): string
    {
        foreach (self::KNOWN_BRANDS as $brand) {
            if (stripos($name, $brand) !== false) {
                return $brand;
            }
        }

        return 'Independent';
    }

    private function extractCity(string $formattedAddress): string
    {
        $parts = array_values(array_filter(array_map('trim', explode(',', $formattedAddress))));

        if (count($parts) >= 3) {
            return $parts[count($parts) - 3];
        }

        return $parts[0] ?? 'Metro Manila';
    }

    private function extractProvince(string $formattedAddress): ?string
    {
        $parts = array_values(array_filter(array_map('trim', explode(',', $formattedAddress))));

        if (count($parts) >= 2) {
            return $parts[count($parts) - 2];
        }

        return null;
    }

    private function parseMoney(mixed $money): ?float
    {
        if (! is_array($money)) {
            return null;
        }

        $units = isset($money['units']) ? (float) $money['units'] : 0.0;
        $nanos = isset($money['nanos']) ? ((float) $money['nanos'] / 1_000_000_000) : 0.0;

        $total = $units + $nanos;

        return $total > 0.0 ? round($total, 2) : null;
    }
}
