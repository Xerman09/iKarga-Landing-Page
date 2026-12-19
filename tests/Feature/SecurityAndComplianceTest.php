<?php

declare(strict_types=1);

use App\Models\AuditLog;
use App\Models\User;
use App\Support\PiiRedactor;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
});

it('serves all four RA 10173 legal pages, cookie banner, and working one-click email unsubscribe', function (): void {
    foreach (['/legal/privacy', '/legal/terms', '/legal/refund', '/legal/cookies'] as $path) {
        $this->get($path)
            ->assertOk()
            ->assertSee('dpo@ikarga.ph');
    }

    // Cookie consent banner is rendered on landing page
    $this->get('/')
        ->assertOk()
        ->assertSee('ikarga-cookie-banner')
        ->assertSee('Essential Only')
        ->assertSee('Accept Optional Analytics');

    $user = User::factory()->create([
        'marketing_opt_in' => true,
        'unsubscribe_token' => 'unsub-token-1234567890',
    ]);

    $this->get('/unsubscribe/unsub-token-1234567890')
        ->assertOk()
        ->assertSee('You Are Unsubscribed');

    $user->refresh();
    expect($user->marketing_opt_in)->toBeFalse()
        ->and($user->email_unsubscribed_at)->not->toBeNull();
});

it('performs self-serve RA 10173 account erasure with PII anonymization and token revocation', function (): void {
    $user = User::factory()->create([
        'name' => 'Maria Clara',
        'email' => 'maria.clara@example.ph',
    ]);
    $user->assignRole('driver');
    $user->createToken('mobile-device');

    Sanctum::actingAs($user);

    // Must require explicit DELETE confirmation
    $this->deleteJson('/api/v1/me', ['confirmation' => 'NO'])->assertUnprocessable();

    $this->deleteJson('/api/v1/me', ['confirmation' => 'DELETE', 'password' => 'password'])
        ->assertOk()
        ->assertJsonPath('data.erased', true);

    $user->refresh();
    expect($user->name)->toBe('Deleted User')
        ->and($user->email)->toEndWith('@erased.ikarga.local')
        ->and($user->is_deleted)->toBeTrue()
        ->and($user->anonymized_at)->not->toBeNull()
        ->and($user->tokens()->count())->toBe(0);
});

it('attaches strict HTTP security headers and X-Correlation-ID on all responses', function (): void {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    expect((string) $response->headers->get('Content-Security-Policy'))->toContain("default-src 'self'")
        ->and((string) $response->headers->get('Strict-Transport-Security'))->toContain('max-age=31536000')
        ->and((string) $response->headers->get('X-Correlation-ID'))->not->toBeEmpty();
});

it('verifies HMAC-SHA256 webhook signatures and rejects tampered or expired payloads', function (): void {
    $secret = 'test-webhook-signing-secret-2026';
    Config::set('services.webhooks.signing_secret', $secret);

    $payload = json_encode(['event' => 'price.updated', 'station_id' => 42], JSON_THROW_ON_ERROR);
    $timestamp = (string) time();
    $validSig = 'sha256='.hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

    // Valid signature passes
    $this->call(
        'POST',
        '/api/v1/webhooks/partner-feed',
        [],
        [],
        [],
        [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_IKARGA_TIMESTAMP' => $timestamp,
            'HTTP_X_IKARGA_SIGNATURE' => $validSig,
        ],
        $payload
    )->assertOk()->assertJsonPath('data.received', true);

    // Tampered signature fails with 401
    $this->call(
        'POST',
        '/api/v1/webhooks/partner-feed',
        [],
        [],
        [],
        [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_IKARGA_TIMESTAMP' => $timestamp,
            'HTTP_X_IKARGA_SIGNATURE' => 'sha256='.str_repeat('a', 64),
        ],
        $payload
    )->assertUnauthorized()->assertJsonPath('error.code', 'INVALID_WEBHOOK_SIGNATURE');

    // Expired timestamp fails with 401
    $expiredTs = (string) (time() - 600);
    $expiredSig = 'sha256='.hash_hmac('sha256', $expiredTs.'.'.$payload, $secret);
    $this->call(
        'POST',
        '/api/v1/webhooks/partner-feed',
        [],
        [],
        [],
        [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_IKARGA_TIMESTAMP' => $expiredTs,
            'HTTP_X_IKARGA_SIGNATURE' => $expiredSig,
        ],
        $payload
    )->assertUnauthorized()->assertJsonPath('error.code', 'WEBHOOK_TIMESTAMP_EXPIRED');
});

it('maintains tamper-evident hash-chained audit logs, redacts PII, and passes backup readiness', function (): void {
    AuditLog::query()->create([
        'action' => 'test.first_event',
        'new_values' => ['amount' => 100],
    ]);

    $second = AuditLog::query()->create([
        'action' => 'test.second_event',
        'new_values' => ['amount' => 200],
    ]);

    expect(AuditLog::verifyChainIntegrity())->toBeTrue();

    // Backup readiness command succeeds on intact chain
    $this->artisan('ikarga:verify-backup-readiness')->assertSuccessful();

    // Tampering with an audit log entry breaks chain verification
    DB::table('audit_logs')
        ->where('id', $second->id)
        ->update(['new_values' => json_encode(['amount' => 999999])]);

    expect(AuditLog::verifyChainIntegrity())->toBeFalse();

    // PII redactor strips secrets, emails, and Bearer tokens
    $redacted = PiiRedactor::redact([
        'email' => 'driver@example.ph',
        'password' => 'super-secret',
        'nested' => [
            'authorization' => 'Bearer abc123token',
            'note' => 'Contact juan@example.ph with Bearer xyz987',
        ],
    ]);

    expect($redacted['email'])->toBe('[REDACTED]')
        ->and($redacted['password'])->toBe('[REDACTED]')
        ->and($redacted['nested']['authorization'])->toBe('[REDACTED]')
        ->and($redacted['nested']['note'])->toBe('Contact [REDACTED_EMAIL] with Bearer [REDACTED_TOKEN]');
});
