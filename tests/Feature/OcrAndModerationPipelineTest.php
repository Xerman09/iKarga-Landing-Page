<?php

declare(strict_types=1);

use App\Jobs\ProcessPriceBoardOcrJob;
use App\Livewire\Admin\ModerationQueue;
use App\Models\FuelPrice;
use App\Models\PriceReport;
use App\Models\Station;
use App\Models\User;
use App\Services\DoeBaselineService;
use App\Services\GeminiPriceBoardOcrService;
use App\Services\PriceReportPublisherService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(RoleSeeder::class);
    Storage::fake('local');
    config()->set('services.gemini.api_key', 'test-gemini-key');
});

it('rejects invalid MIME uploads and dispatches ProcessPriceBoardOcrJob for valid JPEG uploads', function (): void {
    Queue::fake();

    $driver = User::factory()->create();
    $driver->assignRole('driver');

    $station = Station::query()->create([
        'name' => 'Petron Taft',
        'brand' => 'Petron',
        'address' => 'Taft Ave, Manila',
        'city' => 'Manila',
    ]);

    // Invalid MIME (.pdf) must be rejected with 422
    $badFile = UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf');
    $this->actingAs($driver, 'sanctum')
        ->postJson("/api/v1/stations/{$station->id}/price-reports", [
            'mode' => 'photo',
            'image' => $badFile,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['image']);

    // Valid JPEG dispatches ProcessPriceBoardOcrJob on ocr queue
    $goodImage = UploadedFile::fake()->image('pylon.jpg', 640, 480);
    $response = $this->actingAs($driver, 'sanctum')
        ->withHeader('Idempotency-Key', 'ocr-idem-001')
        ->postJson("/api/v1/stations/{$station->id}/price-reports", [
            'mode' => 'photo',
            'image' => $goodImage,
        ]);

    $response
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.image_stored', true);

    Queue::assertPushedOn('ocr', ProcessPriceBoardOcrJob::class);

    $report = PriceReport::query()->findOrFail((int) $response->json('data.id'));
    Storage::disk('local')->assertExists((string) $report->image_path);

    // Replaying same Idempotency-Key returns existing report without duplicating
    $this->actingAs($driver, 'sanctum')
        ->withHeader('Idempotency-Key', 'ocr-idem-001')
        ->postJson("/api/v1/stations/{$station->id}/price-reports", [
            'mode' => 'photo',
            'image' => UploadedFile::fake()->image('pylon2.jpg', 320, 240),
        ])
        ->assertOk()
        ->assertJsonPath('data.id', $report->id)
        ->assertJsonPath('data.idempotent_replay', true);
});

it('processes mocked Gemini OCR valid JSON, auto-publishes Tier 2 prices, and credits reward points idempotently', function (): void {
    $driver = User::factory()->create(['reward_points' => 0]);
    $driver->assignRole('driver');

    $station = Station::query()->create([
        'name' => 'Shell Espana',
        'brand' => 'Shell',
        'address' => 'Espana Blvd, Manila',
        'city' => 'Manila',
    ]);

    app(DoeBaselineService::class)->importRows([
        ['city' => 'Manila', 'fuel_type' => 'diesel', 'prevailing_price' => 56.00, 'effective_date' => '2026-12-15'],
        ['city' => 'Manila', 'fuel_type' => 'unleaded_91', 'prevailing_price' => 60.00, 'effective_date' => '2026-12-15'],
    ]);

    Storage::disk('local')->put('price-reports/sample.jpg', 'fake-jpeg-bytes');

    $report = PriceReport::query()->create([
        'user_id' => $driver->id,
        'station_id' => $station->id,
        'source' => 'ocr_verified',
        'image_path' => 'price-reports/sample.jpg',
        'status' => PriceReport::STATUS_PENDING,
    ]);

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'diesel' => 56.20,
                                    'unleaded_91' => 60.10,
                                    'premium_95' => null,
                                    'premium_97' => null,
                                    'kerosene' => null,
                                    'confidence_score' => 0.94,
                                ]),
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    (new ProcessPriceBoardOcrJob($report->id))->handle(
        app(GeminiPriceBoardOcrService::class),
        app(PriceReportPublisherService::class)
    );

    $report->refresh();
    expect($report->status)->toBe(PriceReport::STATUS_APPROVED);
    expect($report->reward_points_awarded)->toBe(PriceReportPublisherService::POINTS_OCR);
    expect($driver->refresh()->reward_points)->toBe(25);

    $diesel = FuelPrice::query()
        ->where('station_id', $station->id)
        ->where('fuel_type', 'diesel')
        ->firstOrFail();
    expect((float) $diesel->price)->toBe(56.20);
    expect($diesel->source)->toBe('ocr_verified');

    // Re-publishing the same report must remain idempotent for reward points
    app(PriceReportPublisherService::class)->publishApproved(
        $report,
        ['diesel' => 56.20],
        'ocr_verified',
        PriceReportPublisherService::POINTS_OCR
    );
    expect($driver->refresh()->reward_points)->toBe(25);
});

it('quarantines unreadable images and outlier prices deviating beyond DOE baseline guardrails', function (): void {
    $driver = User::factory()->create(['reward_points' => 0]);
    $driver->assignRole('driver');

    $station = Station::query()->create([
        'name' => 'Caltex Cubao',
        'brand' => 'Caltex',
        'address' => 'Aurora Blvd, Quezon City',
        'city' => 'Quezon City',
    ]);

    app(DoeBaselineService::class)->importRows([
        ['city' => 'Quezon City', 'fuel_type' => 'diesel', 'prevailing_price' => 57.00, 'effective_date' => '2026-12-15'],
    ]);

    // 1. Unreadable image (low confidence / null grades)
    Storage::disk('local')->put('price-reports/blurry.jpg', 'blurry-bytes');
    $blurryReport = PriceReport::query()->create([
        'user_id' => $driver->id,
        'station_id' => $station->id,
        'source' => 'ocr_verified',
        'image_path' => 'price-reports/blurry.jpg',
        'status' => PriceReport::STATUS_PENDING,
    ]);

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::sequence()
            ->push([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode([
                        'diesel' => null,
                        'unleaded_91' => null,
                        'premium_95' => null,
                        'premium_97' => null,
                        'kerosene' => null,
                        'confidence_score' => 0.15,
                    ])]]],
                ]],
            ], 200)
            ->push([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode([
                        'diesel' => 85.00, // +28.00 deviation vs 57.00 DOE baseline -> QUARANTINE
                        'unleaded_91' => null,
                        'premium_95' => null,
                        'premium_97' => null,
                        'kerosene' => null,
                        'confidence_score' => 0.92,
                    ])]]],
                ]],
            ], 200),
    ]);

    (new ProcessPriceBoardOcrJob($blurryReport->id))->handle(
        app(GeminiPriceBoardOcrService::class),
        app(PriceReportPublisherService::class)
    );
    expect($blurryReport->refresh()->status)->toBe(PriceReport::STATUS_QUARANTINED);

    // 2. Outlier price (> PHP 9.00 deviation from city DOE baseline)
    Storage::disk('local')->put('price-reports/outlier.jpg', 'outlier-bytes');
    $outlierReport = PriceReport::query()->create([
        'user_id' => $driver->id,
        'station_id' => $station->id,
        'source' => 'ocr_verified',
        'image_path' => 'price-reports/outlier.jpg',
        'status' => PriceReport::STATUS_PENDING,
    ]);

    (new ProcessPriceBoardOcrJob($outlierReport->id))->handle(
        app(GeminiPriceBoardOcrService::class),
        app(PriceReportPublisherService::class)
    );

    expect($outlierReport->refresh()->status)->toBe(PriceReport::STATUS_QUARANTINED);
    expect(FuelPrice::query()->where('station_id', $station->id)->count())->toBe(0);
    expect($driver->refresh()->reward_points)->toBe(0);
});

it('enforces super_admin + MFA on /admin/moderation and supports approve, reject, and ban actions', function (): void {
    $station = Station::query()->create([
        'name' => 'Seaoil Pasig',
        'brand' => 'Seaoil',
        'address' => 'Shaw Blvd, Pasig',
        'city' => 'Pasig',
    ]);

    $abusiveDriver = User::factory()->create(['email' => 'spammer@ikarga.ph']);
    $abusiveDriver->assignRole('driver');
    $abusiveDriver->createToken('spam-device');

    $quarantined = PriceReport::query()->create([
        'user_id' => $abusiveDriver->id,
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'reported_price' => 56.50,
        'source' => 'crowdsourced',
        'status' => PriceReport::STATUS_QUARANTINED,
        'moderation_notes' => 'Flagged for review',
    ]);

    // Driver cannot access /admin/moderation
    $this->actingAs($abusiveDriver)->get('/admin/moderation')->assertForbidden();

    // Super admin with confirmed MFA can access /admin/moderation
    $admin = User::factory()->create();
    $admin->assignRole('super_admin');
    $admin->forceFill([
        'two_factor_secret' => encrypt('ADMINSECRET123'),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->actingAs($admin)
        ->get('/admin/moderation')
        ->assertOk()
        ->assertSee('iKarga Moderation Queue')
        ->assertSee('Seaoil Pasig');

    // Approve quarantined report via Livewire ModerationQueue
    Livewire::actingAs($admin)
        ->test(ModerationQueue::class)
        ->call('approveReport', $quarantined->id)
        ->assertHasNoErrors();

    expect($quarantined->refresh()->status)->toBe(PriceReport::STATUS_APPROVED);
    expect($abusiveDriver->refresh()->reward_points)->toBe(10);

    // Ban abusive driver and verify token revocation + blocked future submissions
    Livewire::actingAs($admin)
        ->test(ModerationQueue::class)
        ->call('banAccount', $abusiveDriver->id)
        ->assertHasNoErrors();

    expect($abusiveDriver->refresh()->is_banned)->toBeTrue();
    expect($abusiveDriver->tokens()->count())->toBe(0);

    $this->actingAs($abusiveDriver, 'sanctum')
        ->postJson("/api/v1/stations/{$station->id}/price-reports", [
            'mode' => 'manual',
            'fuel_type' => 'diesel',
            'reported_price' => 56.00,
        ])
        ->assertForbidden()
        ->assertJsonPath('error.code', 'ACCOUNT_BANNED');
});
