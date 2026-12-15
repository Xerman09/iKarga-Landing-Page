<?php

declare(strict_types=1);

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

it('registers a driver with Argon2id password hashing and returns a Sanctum token', function (): void {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Juan Dela Cruz',
        'email' => 'juan@ikarga.ph',
        'password' => 'SecurePass123',
        'password_confirmation' => 'SecurePass123',
        'timezone' => 'Asia/Manila',
        'currency' => 'PHP',
        'default_fuel_type' => 'diesel',
        'device_name' => 'pixel-8',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.token_type', 'Bearer')
        ->assertJsonPath('data.user.email', 'juan@ikarga.ph')
        ->assertJsonPath('data.user.roles.0', 'driver');

    $user = User::query()->where('email', 'juan@ikarga.ph')->firstOrFail();
    expect(password_get_info($user->password)['algoName'])->toBe('argon2id');
    expect(Hash::check('SecurePass123', $user->password))->toBeTrue();
});

it('logs in, fetches profile, updates preferences, and revokes token on logout', function (): void {
    $user = User::factory()->create([
        'email' => 'driver@ikarga.ph',
        'password' => 'DriverPass123',
    ]);
    $user->assignRole('driver');

    $loginResponse = $this->postJson('/api/v1/auth/login', [
        'email' => 'driver@ikarga.ph',
        'password' => 'DriverPass123',
        'device_name' => 'android-test',
    ]);

    $loginResponse->assertOk()->assertJsonPath('success', true);
    $token = (string) $loginResponse->json('data.token');
    expect($token)->not->toBeEmpty();

    $this->withToken($token)
        ->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('data.email', 'driver@ikarga.ph')
        ->assertJsonPath('data.timezone', 'Asia/Manila')
        ->assertJsonPath('data.currency', 'PHP');

    $this->withToken($token)
        ->patchJson('/api/v1/me/preferences', [
            'timezone' => 'Asia/Singapore',
            'currency' => 'USD',
            'default_fuel_type' => 'premium_95',
        ])
        ->assertOk()
        ->assertJsonPath('data.timezone', 'Asia/Singapore')
        ->assertJsonPath('data.currency', 'USD')
        ->assertJsonPath('data.default_fuel_type', 'premium_95');

    $this->withToken($token)
        ->postJson('/api/v1/auth/logout')
        ->assertOk()
        ->assertJsonPath('data.revoked', true);

    expect($user->tokens()->count())->toBe(0);
});

it('rejects invalid credentials and enforces throttle:auth rate limiting', function (): void {
    User::factory()->create([
        'email' => 'ratelimit@ikarga.ph',
        'password' => 'CorrectPass123',
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'ratelimit@ikarga.ph',
            'password' => 'WrongPass999',
        ])->assertStatus(401);
    }

    $this->postJson('/api/v1/auth/login', [
        'email' => 'ratelimit@ikarga.ph',
        'password' => 'WrongPass999',
    ])
        ->assertStatus(429)
        ->assertJsonPath('success', false)
        ->assertJsonPath('error.code', 'RATE_LIMITED');
});
