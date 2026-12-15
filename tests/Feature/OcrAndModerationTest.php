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

it('processes a valid Gemini OCR response, publishes Tier 2 prices, and credits reward points idempotently', function (): void {
    Queue::fake();

    $station = Station::query()->create([
        'name' => 'Petron Katipunan',
        'brand' => 'Petron',
        'address' => 'Katipunan Ave, Quezon City',
        'city' => 'Quezon City',
    ]);

    app(DoeBaselineService::class)->importRows([
        [
            'city' => 'Quezon City',
            'fuel_type' => 'diesel',
            'prevailing_price' => 56.50,
            'effective_date' => '2026-12-15',
        ],
        [
            'city' => 'Quezon City',
            'fuel_type' => 'unleaded_91',
            'prevailing_price' => 60.00,
            'effective_date' => '2026-12-15',
        ],
    ]);

    $driver = User::factory()->create(['reward_points' => 0]);
    $driver->assignRole('driver');

    $image = UploadedFile::fake()->image('price-board.jpg', 640, 480);

    $uploadResponse = $this->actingAs($driver, 'sanctum')
        ->withHeader('Idempotency-Key', 'ocr-idem-001')
        ->post('/api/v1/stations/'.$station->id.'/price-reports', [
            'mode' => 'photo',
            'image' => $image,
        ]);

    $uploadResponse
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.image_stored', true);

    Queue::assertPushedOn('ocr', ProcessPriceBoardOcrJob::class);

    $reportId = (int) $uploadResponse->json('data.id');

    Http::fake([
        'https://generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'diesel' => 55.80,
                                    'unleaded_91' => 60.20,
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

    (new ProcessPriceBoardOcrJob($reportId))->handle(
        app(GeminiPriceBoardOcrService::class),
        app(PriceReportPublisherService::class)
    );

    $report = PriceReport::query()->findOrFail($reportId);
    expect($report->status)->toBe(PriceReport::STATUS_APPROVED);
    expect($report->reward_points_awarded)->toBe(PriceReportPublisherService::POINTS_OCR);

    expect(FuelPrice::query()
        ->where('station_id', $station->id)
        ->where('fuel_type', 'diesel')
        ->where('source', 'ocr_verified')
        ->exists())->toBeTrue();

    expect($driver->refresh()->reward_points)->toBe(25);

    // Re-running publication must not double-credit reward points
    app(PriceReportPublisherService::class)->publishApproved(
        $report,
        ['diesel' => 55.80],
        'ocr_verified',
        PriceReportPublisherService::POINTS_OCR
    );
    expect($driver->refresh()->reward_points)->toBe(25);
});

it('quarantines unreadable images with low Gemini OCR confidence', function (): void {
    $station = Station::query()->create([
        'name' => 'Shell Commonwealth',
        'brand' => 'Shell',
        'address' => 'Commonwealth Ave, Quezon City',
        'city' => 'Quezon City',
    ]);

    $driver = User::factory()->create();
    $driver->assignRole('driver');

    Storage::disk('local')->put('price-reports/blurry.jpg', 'fake-jpeg-bytes');

    $report = PriceReport::query()->create([
        'user_id' => $driver->id,
        'station_id' => $station->id,
        'source' => 'ocr_verified',
        'image_path' => 'price-reports/blurry.jpg',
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
                                    'diesel' => null,
                                    'unleaded_91' => null,
                                    'premium_95' => null,
                                    'premium_97' => null,
                                    'kerosene' => null,
                                    'confidence_score' => 0.12,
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
    expect($report->status)->toBe(PriceReport::STATUS_QUARANTINED);
    expect(FuelPrice::query()->where('station_id', $station->id)->count())->toBe(0);
});

it('automatically quarantines outlier prices deviating beyond DOE baseline guardrails', function (): void {
    $station = Station::query()->create([
        'name' => 'Caltex Makati',
        'brand' => 'Caltex',
        'address' => 'Chino Roces Ave, Makati',
        'city' => 'Makati',
    ]);

    app(DoeBaselineService::class)->importRows([
        [
            'city' => 'Makati',
            'fuel_type' => 'diesel',
            'prevailing_price' => 57.00,
            'effective_date' => '2026-12-15',
        ],
    ]);

    $driver = User::factory()->create(['reward_points' => 0]);
    $driver->assignRole('driver');

    // +PHP 15.00 outlier deviation above 57.00 baseline -> must be quarantined
    $response = $this->actingAs($driver, 'sanctum')
        ->postJson('/api/v1/stations/'.$station->id.'/price-reports', [
            'mode' => 'manual',
            'fuel_type' => 'diesel',
            'reported_price' => 72.00,
        ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.status', PriceReport::STATUS_QUARANTINED)
        ->assertJsonPath('data.points_awarded', 0);

    expect(FuelPrice::query()->where('station_id', $station->id)->count())->toBe(0);
    expect($driver->refresh()->reward_points)->toBe(0);
});

it('rejects invalid non-image MIME types on price report uploads', function (): void {
    $station = Station::query()->create([
        'name' => 'Seaoil Pasig',
        'brand' => 'Seaoil',
        'address' => 'C5 Rd, Pasig',
        'city' => 'Pasig',
    ]);

    $driver = User::factory()->create();
    $driver->assignRole('driver');

    $badFile = UploadedFile::fake()->create('malicious.pdf', 120, 'application/pdf');

    $this->actingAs($driver, 'sanctum')
        ->postJson('/api/v1/stations/'.$station->id.'/price-reports', [
            'mode' => 'photo',
            'image' => $badFile,
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['image']);
});

it('allows MFA-verified super_admin to approve, reject, and ban abusive accounts in /admin/moderation', function (): void {
    $station = Station::query()->create([
        'name' => 'Cleanfuel Manila',
        'brand' => 'Cleanfuel',
        'address' => 'Taft Ave, Manila',
        'city' => 'Manila',
    ]);

    $abusiveDriver = User::factory()->create(['email' => 'spammer@example.com']);
    $abusiveDriver->assignRole('driver');
    $abusiveDriver->createToken('mobile');

    $report = PriceReport::query()->create([
        'user_id' => $abusiveDriver->id,
        'station_id' => $station->id,
        'fuel_type' => 'diesel',
        'reported_price' => 56.25,
        'status' => PriceReport::STATUS_QUARANTINED,
        'moderation_notes' => 'Flagged for manual verification',
    ]);

    // Drivers cannot access /admin/moderation
    $this->actingAs($abusiveDriver)->get('/admin/moderation')->assertForbidden();

    $admin = User::factory()->create();
    $admin->assignRole('super_admin');
    $admin->forceFill([
        'two_factor_secret' => encrypt('ADMINSECRET123456'),
        'two_factor_confirmed_at' => now(),
    ])->save();

    $this->actingAs($admin)
        ->get('/admin/moderation')
        ->assertOk()
        ->assertSee('iKarga Moderation Queue');

    Livewire::actingAs($admin)
        ->test(ModerationQueue::class)
        ->call('approveReport', $report->id)
        ->assertSee('Approved and published report #'.$report->id);

    expect($report->refresh()->status)->toBe(PriceReport::STATUS_APPROVED);

    Livewire::actingAs($admin)
        ->test(ModerationQueue::class)
        ->call('banAccount', $abusiveDriver->id)
        ->assertSee('Banned account spammer@example.com');

    expect($abusiveDriver->refresh()->is_banned)->toBeTrue();
    expect($abusiveDriver->tokens()->count())->toBe(0);

    // Banned user is blocked from submitting further reports
    $this->actingAs($abusiveDriver, 'sanctum')
        ->postJson('/api/v1/stations/'.$station->id.'/price-reports', [
            'mode' => 'manual',
            'fuel_type' => 'diesel',
            'reported_price' => 56.00,
        ])
        ->assertForbidden()
        ->assertJsonPath('error.code', 'ACCOUNT_BANNED');
});
