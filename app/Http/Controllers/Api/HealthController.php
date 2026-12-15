<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'queue' => $this->checkQueue(),
        ];

        $isHealthy = collect($checks)->every(
            fn (array $check): bool => $check['status'] === 'ok'
        );

        return response()->json([
            'success' => $isHealthy,
            'data' => [
                'status' => $isHealthy ? 'ok' : 'degraded',
                'service' => config('app.name', 'iKarga'),
                'timezone' => config('app.timezone', 'Asia/Manila'),
                'timestamp' => now()->toIso8601String(),
                'checks' => $checks,
            ],
            'meta' => [],
            'error' => $isHealthy ? null : [
                'code' => 'HEALTH_CHECK_DEGRADED',
                'message' => 'One or more infrastructure health checks failed.',
            ],
        ], $isHealthy ? 200 : 503);
    }

    /**
     * @return array{status: string, driver: string}
     */
    private function checkDatabase(): array
    {
        $driver = (string) config('database.default', 'pgsql');

        try {
            DB::connection($driver)->getPdo();
            DB::connection($driver)->select('select 1');

            return ['status' => 'ok', 'driver' => $driver];
        } catch (Throwable) {
            return ['status' => 'error', 'driver' => $driver];
        }
    }

    /**
     * @return array{status: string, driver: string}
     */
    private function checkCache(): array
    {
        $store = (string) config('cache.default', 'redis');

        try {
            $probeKey = 'ikarga:health:probe';
            Cache::store($store)->put($probeKey, 'ok', 10);
            $value = Cache::store($store)->get($probeKey);

            return [
                'status' => $value === 'ok' ? 'ok' : 'error',
                'driver' => $store,
            ];
        } catch (Throwable) {
            return ['status' => 'error', 'driver' => $store];
        }
    }

    /**
     * @return array{status: string, driver: string}
     */
    private function checkQueue(): array
    {
        $connection = (string) config('queue.default', 'redis');

        try {
            $queue = Queue::connection($connection);
            $queue->size();

            return ['status' => 'ok', 'driver' => $connection];
        } catch (Throwable) {
            return ['status' => 'error', 'driver' => $connection];
        }
    }
}
