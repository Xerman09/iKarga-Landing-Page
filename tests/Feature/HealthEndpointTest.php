<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

it('returns HTTP 200 JSON verifying database, cache, and queue connectivity', function () {
    $response = $this->getJson('/api/health');

    $response
        ->assertOk()
        ->assertJsonStructure([
            'success',
            'data' => [
                'status',
                'service',
                'timezone',
                'timestamp',
                'checks' => [
                    'database' => ['status', 'driver'],
                    'cache' => ['status', 'driver'],
                    'queue' => ['status', 'driver'],
                ],
            ],
            'meta',
            'error',
        ])
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.status', 'ok')
        ->assertJsonPath('data.timezone', 'Asia/Manila')
        ->assertJsonPath('data.checks.database.status', 'ok')
        ->assertJsonPath('data.checks.cache.status', 'ok')
        ->assertJsonPath('data.checks.queue.status', 'ok');
});

it('returns HTTP 503 when a dependency health check fails', function () {
    Cache::shouldReceive('store')
        ->once()
        ->andThrow(new RuntimeException('Redis unavailable'));

    DB::shouldReceive('connection')->andReturnSelf();
    DB::shouldReceive('getPdo')->andReturn(new stdClass);
    DB::shouldReceive('select')->with('select 1')->andReturn([1]);

    $response = $this->getJson('/api/health');

    $response
        ->assertStatus(503)
        ->assertJsonPath('success', false)
        ->assertJsonPath('data.status', 'degraded')
        ->assertJsonPath('data.checks.cache.status', 'error');
});
