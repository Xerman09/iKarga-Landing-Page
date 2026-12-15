<?php

declare(strict_types=1);

use App\Services\DetourSavingsCalculator;

it('calculates round-trip detour fuel cost, gross savings, and net savings accurately', function (): void {
    $calculator = new DetourSavingsCalculator;

    // 2.0 km one-way => 4.0 km round-trip => 0.4 L at 10 km/L => PHP 22.00 detour fuel cost at PHP 55/L
    // Gross savings on 30L vs PHP 58.00 area avg => (58 - 55) * 30 = PHP 90.00
    // Net savings => 90.00 - 22.00 = PHP 68.00
    $result = $calculator->calculate(
        driverLat: 14.5995,
        driverLng: 120.9842,
        stationLat: 14.6175,
        stationLng: 120.9842,
        stationPrice: 55.00,
        areaAveragePrice: 58.00,
        refillLiters: 30.0,
        kmPerLiter: 10.0,
        oneWayDistanceKm: 2.0
    );

    expect($result['round_trip_distance_km'])->toBe(4.0);
    expect($result['detour_fuel_liters'])->toBe(0.4);
    expect($result['detour_fuel_cost'])->toBe(22.0);
    expect($result['gross_savings'])->toBe(90.0);
    expect($result['net_savings'])->toBe(68.0);
    expect($result['is_worth_detour'])->toBeTrue();
});

it('flags long detours with negative net savings as not worth the detour', function (): void {
    $calculator = new DetourSavingsCalculator;

    // 10 km one-way => 20 km round-trip => 2.0 L at 10 km/L => PHP 114.00 fuel cost at PHP 57/L
    // Gross savings on 30L vs PHP 58.00 avg => PHP 30.00
    // Net savings => 30.00 - 114.00 = -PHP 84.00
    $result = $calculator->calculate(
        driverLat: 14.5995,
        driverLng: 120.9842,
        stationLat: 14.6900,
        stationLng: 120.9842,
        stationPrice: 57.00,
        areaAveragePrice: 58.00,
        oneWayDistanceKm: 10.0
    );

    expect($result['net_savings'])->toBe(-84.0);
    expect($result['is_worth_detour'])->toBeFalse();
});

it('handles zero-distance edge case and rejects non-positive inputs', function (): void {
    $calculator = new DetourSavingsCalculator;

    $zero = $calculator->calculate(14.5995, 120.9842, 14.5995, 120.9842, 55.00, 57.00);
    expect($zero['detour_fuel_cost'])->toBe(0.0);
    expect($zero['net_savings'])->toBe(60.0);

    expect(fn () => $calculator->calculate(14.5, 121.0, 14.5, 121.0, 55.0, 57.0, 0.0))
        ->toThrow(InvalidArgumentException::class);

    expect(fn () => $calculator->calculate(14.5, 121.0, 14.5, 121.0, 55.0, 57.0, 30.0, 0.0))
        ->toThrow(InvalidArgumentException::class);
});
