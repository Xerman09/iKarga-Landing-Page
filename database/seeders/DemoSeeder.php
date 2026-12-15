<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Fleet;
use App\Models\FuelPrice;
use App\Models\RefuelLog;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DoeBaselineService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $csvPath = database_path('seeders/data/doe_metro_manila_baseline.csv');
        if (is_file($csvPath)) {
            app(DoeBaselineService::class)->importFromCsv($csvPath);
        }

        $fleet = Fleet::query()->firstOrCreate(
            ['code' => 'MEXP-01'],
            ['name' => 'Metro Express Transport Coop']
        );

        $stationsData = [
            [
                'name' => 'Cleanfuel C5 Bagong Ilog',
                'brand' => 'Cleanfuel',
                'address' => 'Eulogio Rodriguez Jr. Ave (C5), Brgy. Bagong Ilog, Pasig',
                'city' => 'Pasig',
                'lat' => 14.5648,
                'lng' => 121.0695,
                'partner' => true,
                'prices' => ['diesel' => 53.95, 'unleaded_91' => 54.45, 'premium_95' => 57.90],
                'source' => 'partner',
            ],
            [
                'name' => 'Petro Gazz Alabang-Zapote',
                'brand' => 'Petro Gazz',
                'address' => 'Alabang-Zapote Rd, Brgy. Pamplona, Las Pinas',
                'city' => 'Las Pinas',
                'lat' => 14.4445,
                'lng' => 120.9854,
                'partner' => true,
                'prices' => ['diesel' => 54.20, 'unleaded_91' => 54.80, 'premium_95' => 58.20],
                'source' => 'partner',
            ],
            [
                'name' => 'Unioil Commonwealth Fairview',
                'brand' => 'Unioil',
                'address' => 'Lot 25 & 27 Blk 2, Commonwealth Ave, Fairview, Quezon City',
                'city' => 'Quezon City',
                'lat' => 14.7011,
                'lng' => 121.0691,
                'partner' => false,
                'prices' => ['diesel' => 54.65, 'unleaded_91' => 55.30, 'premium_95' => 58.85],
                'source' => 'ocr_verified',
            ],
            [
                'name' => 'Seaoil Ortigas Ave Extension',
                'brand' => 'Seaoil',
                'address' => 'Ortigas Ave Ext, Pasig-Cainta Corridor',
                'city' => 'Pasig',
                'lat' => 14.5882,
                'lng' => 121.1042,
                'partner' => true,
                'prices' => ['diesel' => 55.10, 'unleaded_91' => 55.90, 'premium_95' => 59.40],
                'source' => 'partner',
            ],
            [
                'name' => 'Petron EDSA Guadalupe',
                'brand' => 'Petron',
                'address' => 'EDSA cor. Guadalupe Nuevo, Makati',
                'city' => 'Makati',
                'lat' => 14.5666,
                'lng' => 121.0454,
                'partner' => false,
                'prices' => ['diesel' => 56.80, 'unleaded_91' => 57.40, 'premium_95' => 61.20],
                'source' => 'google_places',
            ],
        ];

        $primaryStation = null;

        foreach ($stationsData as $row) {
            $station = Station::query()->updateOrCreate(
                ['name' => $row['name']],
                [
                    'brand' => $row['brand'],
                    'address' => $row['address'],
                    'city' => $row['city'],
                    'province' => 'Metro Manila',
                    'latitude' => $row['lat'],
                    'longitude' => $row['lng'],
                    'is_partner_verified' => $row['partner'],
                    'is_24_hours' => true,
                ]
            );

            if ($primaryStation === null) {
                $primaryStation = $station;
            }

            foreach ($row['prices'] as $grade => $price) {
                FuelPrice::query()->updateOrCreate(
                    ['station_id' => $station->id, 'fuel_type' => $grade],
                    [
                        'price' => $price,
                        'source' => $row['source'],
                        'verified_at' => now(),
                    ]
                );
            }
        }

        $partner = User::query()->firstOrCreate(
            ['email' => 'partner@ikarga.ph'],
            [
                'name' => 'Cleanfuel Station Manager',
                'password' => Hash::make('iKargaDemo!2026'),
                'station_id' => $primaryStation->id,
                'timezone' => 'Asia/Manila',
                'currency' => 'PHP',
            ]
        );
        $partner->forceFill(['station_id' => $primaryStation->id])->save();
        $partner->assignRole('station_staff');

        $fleetMgr = User::query()->firstOrCreate(
            ['email' => 'fleet@ikarga.ph'],
            [
                'name' => 'Metro Express Fleet Manager',
                'password' => Hash::make('iKargaDemo!2026'),
                'fleet_id' => $fleet->id,
                'timezone' => 'Asia/Manila',
                'currency' => 'PHP',
                'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
                'two_factor_confirmed_at' => now(),
            ]
        );
        $fleetMgr->assignRole('fleet_manager');

        $pilot = User::query()->firstOrCreate(
            ['email' => 'pilot@ikarga.ph'],
            [
                'name' => 'DOTr Pilot Evaluator',
                'password' => Hash::make('iKargaDemo!2026'),
                'timezone' => 'Asia/Manila',
                'currency' => 'PHP',
                'two_factor_secret' => encrypt('JBSWY3DPEHPK3PXP'),
                'two_factor_confirmed_at' => now(),
            ]
        );
        $pilot->assignRole('pilot_viewer');

        $driver = User::query()->firstOrCreate(
            ['email' => 'driver@ikarga.ph'],
            [
                'name' => 'Juan Dela Cruz (Driver)',
                'password' => Hash::make('iKargaDemo!2026'),
                'fleet_id' => $fleet->id,
                'timezone' => 'Asia/Manila',
                'currency' => 'PHP',
                'reward_points' => 120,
            ]
        );
        $driver->assignRole('driver');

        $vehicle = Vehicle::query()->firstOrCreate(
            ['plate_number' => 'NCR-4082'],
            [
                'fleet_id' => $fleet->id,
                'assigned_driver_id' => $driver->id,
                'vehicle_type' => 'modern_puv',
                'fuel_type' => 'diesel',
                'expected_km_per_liter' => 9.50,
            ]
        );

        RefuelLog::query()->firstOrCreate(
            ['idempotency_key' => 'demo-refuel-001'],
            [
                'user_id' => $driver->id,
                'fleet_id' => $fleet->id,
                'vehicle_id' => $vehicle->id,
                'station_id' => $primaryStation->id,
                'fuel_type' => 'diesel',
                'liters' => 45.00,
                'price_per_liter' => 53.95,
                'total_amount' => 2427.75,
                'baseline_price' => 57.00,
                'savings_amount' => 137.25,
                'odometer_km' => 48200,
            ]
        );
    }
}
