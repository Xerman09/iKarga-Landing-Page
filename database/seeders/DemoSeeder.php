<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Fleet;
use App\Models\FuelPrice;
use App\Models\RefuelLog;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $fleet = Fleet::query()->firstOrCreate(
            ['code' => 'MEXP-01'],
            ['name' => 'Metro Express Transport Coop']
        );

        $cleanfuel = Station::query()->firstOrCreate(
            ['name' => 'Cleanfuel C5 Pasig'],
            [
                'brand' => 'Cleanfuel',
                'address' => 'C5 Road, Ugong, Pasig City',
                'city' => 'Pasig',
                'province' => 'Metro Manila',
                'latitude' => 14.5812,
                'longitude' => 121.0734,
                'is_partner_verified' => true,
                'is_24_hours' => true,
            ]
        );

        $unioil = Station::query()->firstOrCreate(
            ['name' => 'Unioil Commonwealth QC'],
            [
                'brand' => 'Unioil',
                'address' => 'Commonwealth Ave, Quezon City',
                'city' => 'Quezon City',
                'province' => 'Metro Manila',
                'latitude' => 14.6760,
                'longitude' => 121.0785,
                'is_partner_verified' => true,
                'is_24_hours' => true,
            ]
        );

        FuelPrice::query()->firstOrCreate(
            ['station_id' => $cleanfuel->id, 'fuel_type' => 'diesel'],
            ['price' => 54.10, 'source' => 'partner', 'verified_at' => now()]
        );
        FuelPrice::query()->firstOrCreate(
            ['station_id' => $cleanfuel->id, 'fuel_type' => 'unleaded_91'],
            ['price' => 58.20, 'source' => 'partner', 'verified_at' => now()]
        );
        FuelPrice::query()->firstOrCreate(
            ['station_id' => $unioil->id, 'fuel_type' => 'diesel'],
            ['price' => 54.85, 'source' => 'ocr_verified', 'verified_at' => now()]
        );

        $partner = User::query()->firstOrCreate(
            ['email' => 'partner@ikarga.ph'],
            [
                'name' => 'Cleanfuel Station Manager',
                'password' => Hash::make('iKargaDemo!2026'),
                'station_id' => $cleanfuel->id,
                'timezone' => 'Asia/Manila',
                'currency' => 'PHP',
            ]
        );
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
                'station_id' => $cleanfuel->id,
                'fuel_type' => 'diesel',
                'liters' => 45.00,
                'price_per_liter' => 54.10,
                'total_amount' => 2434.50,
                'baseline_price' => 57.90,
                'savings_amount' => 171.00,
                'odometer_km' => 48200,
            ]
        );
    }
}
