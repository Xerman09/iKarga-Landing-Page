<?php

declare(strict_types=1);

use App\Models\Fleet;
use App\Models\FuelAllowance;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PragmaRX\Google2FA\Google2FA;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

const REMEDIATION_TOTP_SECRET = 'JBSWY3DPEHPK3PXP';

function enrolledPrivilegedUser(string $email, array $attributes = []): User
{
    $user = User::factory()->create(array_merge([
        'email' => $email,
        'password' => 'ManagerPass123',
        'two_factor_secret' => encrypt(REMEDIATION_TOTP_SECRET),
        'two_factor_recovery_codes' => encrypt(json_encode(['recovery-aaaa-bbbb', 'recovery-cccc-dddd'])),
        'two_factor_confirmed_at' => now(),
    ], $attributes));
    $user->assignRole('fleet_manager');

    return $user;
}

/*
| VULN-001: API login must require the second factor for MFA-enrolled users.
*/

it('refuses an API token to an MFA-enrolled user who sends only a password', function (): void {
    $user = enrolledPrivilegedUser('mfa-manager@ikarga.ph');

    $this->postJson('/api/v1/auth/login', [
        'email' => 'mfa-manager@ikarga.ph',
        'password' => 'ManagerPass123',
    ])
        ->assertStatus(401)
        ->assertJsonPath('success', false)
        ->assertJsonPath('error.code', 'MFA_CODE_REQUIRED')
        ->assertJsonMissingPath('data.token');

    expect($user->tokens()->count())->toBe(0);
});

it('rejects an invalid TOTP code for an MFA-enrolled user', function (): void {
    $user = enrolledPrivilegedUser('mfa-wrong@ikarga.ph');

    $this->postJson('/api/v1/auth/login', [
        'email' => 'mfa-wrong@ikarga.ph',
        'password' => 'ManagerPass123',
        'mfa_code' => '000000',
    ])
        ->assertStatus(401)
        ->assertJsonPath('error.code', 'INVALID_MFA_CODE');

    expect($user->tokens()->count())->toBe(0);
});

it('issues a token when a valid TOTP code accompanies the password', function (): void {
    $user = enrolledPrivilegedUser('mfa-ok@ikarga.ph');
    $code = app(Google2FA::class)->getCurrentOtp(REMEDIATION_TOTP_SECRET);

    $this->postJson('/api/v1/auth/login', [
        'email' => 'mfa-ok@ikarga.ph',
        'password' => 'ManagerPass123',
        'mfa_code' => $code,
    ])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.token_type', 'Bearer');

    expect($user->tokens()->count())->toBe(1);
});

it('accepts a recovery code once and then consumes it', function (): void {
    enrolledPrivilegedUser('mfa-recovery@ikarga.ph');

    $payload = [
        'email' => 'mfa-recovery@ikarga.ph',
        'password' => 'ManagerPass123',
        'recovery_code' => 'recovery-aaaa-bbbb',
    ];

    $this->postJson('/api/v1/auth/login', $payload)->assertOk();

    $this->postJson('/api/v1/auth/login', $payload)
        ->assertStatus(401)
        ->assertJsonPath('error.code', 'INVALID_MFA_CODE');
});

it('still lets a driver without MFA log in with a password only', function (): void {
    $driver = User::factory()->create([
        'email' => 'plain-driver@ikarga.ph',
        'password' => 'DriverPass123',
    ]);
    $driver->assignRole('driver');

    $this->postJson('/api/v1/auth/login', [
        'email' => 'plain-driver@ikarga.ph',
        'password' => 'DriverPass123',
    ])->assertOk()->assertJsonPath('success', true);
});

/*
| VULN-002: an approved (or under-review) allowance cannot be re-liquidated.
*/

it('blocks re-liquidation after approval and keeps the approved amount', function (): void {
    $fleet = Fleet::query()->create(['name' => 'Remediation Liner', 'code' => 'REM-01']);
    $manager = enrolledPrivilegedUser('allowance-manager@ikarga.ph', ['fleet_id' => $fleet->id]);
    $driver = User::factory()->create(['fleet_id' => $fleet->id]);
    $driver->assignRole('driver');

    Sanctum::actingAs($manager);
    $allowanceId = (int) $this->withHeaders(['Idempotency-Key' => 'rem-disburse-1'])
        ->postJson('/api/v1/fleet/allowances', ['driver_id' => $driver->id, 'amount' => 2500.00])
        ->assertCreated()
        ->json('data.id');

    Sanctum::actingAs($driver);
    $this->withHeaders(['Idempotency-Key' => 'rem-liquidate-1'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/liquidate", ['liquidated_amount' => 2400.00])
        ->assertOk()
        ->assertJsonPath('data.status', 'submitted');

    // Resubmitting while the liquidation is under review is refused.
    $this->withHeaders(['Idempotency-Key' => 'rem-liquidate-2'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/liquidate", ['liquidated_amount' => 2499.00])
        ->assertStatus(409)
        ->assertJsonPath('error.code', 'ALLOWANCE_NOT_LIQUIDATABLE');

    Sanctum::actingAs($manager);
    $this->withHeaders(['Idempotency-Key' => 'rem-approve-1'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/approve")
        ->assertOk()
        ->assertJsonPath('data.status', 'approved');

    // Re-liquidating an approved allowance is refused.
    Sanctum::actingAs($driver);
    $this->withHeaders(['Idempotency-Key' => 'rem-liquidate-3'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/liquidate", ['liquidated_amount' => 9999.00])
        ->assertStatus(409)
        ->assertJsonPath('error.code', 'ALLOWANCE_NOT_LIQUIDATABLE')
        ->assertJsonPath('error.details.status', 'approved');

    $allowance = FuelAllowance::query()->findOrFail($allowanceId);
    expect($allowance->status)->toBe(FuelAllowance::STATUS_APPROVED)
        ->and((float) $allowance->liquidated_amount)->toBe(2400.00)
        ->and($allowance->liquidation_idempotency_key)->toBe('rem-liquidate-1');

    // Replaying the original key still returns the stored result instead of an error.
    $this->withHeaders(['Idempotency-Key' => 'rem-liquidate-1'])
        ->postJson("/api/v1/fleet/allowances/{$allowanceId}/liquidate", ['liquidated_amount' => 2400.00])
        ->assertOk()
        ->assertJsonPath('data.idempotent_replay', true);
});

it('allows a driver to resubmit after a liquidation is rejected', function (): void {
    $fleet = Fleet::query()->create(['name' => 'Rejected Liner', 'code' => 'REJ-01']);
    $driver = User::factory()->create(['fleet_id' => $fleet->id]);
    $driver->assignRole('driver');

    $allowance = FuelAllowance::query()->create([
        'fleet_id' => $fleet->id,
        'driver_id' => $driver->id,
        'voucher_code' => 'IKG-TEST-REJ1',
        'amount' => '1500.00',
        'liquidated_amount' => '1600.00',
        'status' => FuelAllowance::STATUS_REJECTED,
        'idempotency_key' => 'rej-disburse-1',
    ]);

    Sanctum::actingAs($driver);
    $this->withHeaders(['Idempotency-Key' => 'rej-liquidate-2'])
        ->postJson("/api/v1/fleet/allowances/{$allowance->id}/liquidate", ['liquidated_amount' => 1450.00])
        ->assertOk()
        ->assertJsonPath('data.status', 'submitted');
});
