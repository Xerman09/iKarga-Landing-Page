<?php

declare(strict_types=1);

use App\Models\DemoRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('renders the landing page with semantic HTML landmarks, keyboard skip link, and all required sections', function (): void {
    $response = $this->get('/');

    $response
        ->assertOk()
        ->assertSee('iKarga')
        ->assertSee('Powered by USIntellix')
        ->assertSee('Skip to main content')
        ->assertSee('Live Net Savings Estimator')
        ->assertSee('Fleet Operator ROI Calculator (1 to 500+ Vehicles)')
        ->assertSee('Station Partner Program')
        ->assertSee('DOTr &amp; LGU Institutional Pilot', false)
        ->assertSee('Download Android App (APK)')
        ->assertSee('/download/android')
        ->assertSee('Request a Fleet, Station Partner, or Institutional Pilot Demo')
        ->assertSee('<header', false)
        ->assertSee('<nav', false)
        ->assertSee('<main id="main-content"', false)
        ->assertSee('<footer', false);

    // Ensure explicit opt-in consent checkbox is never pre-checked
    $html = (string) $response->getContent();
    expect($html)->toContain('name="consent_accepted"');
    expect($html)->not->toMatch('/name="consent_accepted"[^>]*checked/');
});

it('validates Turnstile and stores partner/demo requests with explicit consent', function (): void {
    config()->set('services.turnstile.secret_key', 'live-secret-key');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
            'success' => true,
        ], 200),
    ]);

    $response = $this->post('/demo-requests', [
        'full_name' => 'Maria Santos',
        'email' => 'maria@metrocoop.ph',
        'organization' => 'Metro Jeepney Cooperative',
        'inquiry_type' => 'puv_cooperative',
        'city' => 'Quezon City',
        'fleet_size' => 120,
        'message' => 'Interested in a 60-day pilot for 120 modern jeepneys.',
        'consent_accepted' => '1',
        'cf-turnstile-response' => 'valid-turnstile-token',
    ]);

    $response
        ->assertRedirect('/#request-demo')
        ->assertSessionHas('demo_submitted');

    expect(DemoRequest::query()->where('email', 'maria@metrocoop.ph')->exists())->toBeTrue();
});

it('rejects demo request when Cloudflare Turnstile verification fails', function (): void {
    config()->set('services.turnstile.secret_key', 'live-secret-key');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
            'success' => false,
        ], 200),
    ]);

    $response = $this->from('/')->post('/demo-requests', [
        'full_name' => 'Bot User',
        'email' => 'bot@example.com',
        'organization' => 'Spam Corp',
        'inquiry_type' => 'fleet_operator',
        'consent_accepted' => '1',
        'cf-turnstile-response' => 'invalid-token',
    ]);

    $response
        ->assertRedirect('/')
        ->assertSessionHasErrors(['cf-turnstile-response']);

    expect(DemoRequest::query()->where('email', 'bot@example.com')->exists())->toBeFalse();
});

it('reserves cookie-banner clearance only while the banner is shown, not as permanent footer padding', function (): void {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->toContain('USIntellix &middot; iKarga Philippines')
        ->and($html)->not->toContain('bg-white pb-44')
        ->and($html)->toContain("document.body.style.paddingBottom = banner.offsetHeight + 'px'")
        ->and($html)->toContain("document.body.style.paddingBottom = ''");
});
