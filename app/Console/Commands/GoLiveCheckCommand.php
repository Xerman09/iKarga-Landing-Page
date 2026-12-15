<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;

class GoLiveCheckCommand extends Command
{
    protected $signature = 'ikarga:go-live-check';

    protected $description = 'Run production go-live preflight audit across security, drivers, external API keys, and RA 10173 readiness.';

    public function handle(): int
    {
        $checks = [
            ['App Environment', config('app.env') === 'production', (string) config('app.env').' (expected: production)'],
            ['Debug Mode Disabled', config('app.debug') === false, config('app.debug') ? 'true (MUST be false in production)' : 'false'],
            ['App Key Configured', is_string(config('app.key')) && config('app.key') !== '', is_string(config('app.key')) && config('app.key') !== '' ? 'set' : 'MISSING'],
            ['Timezone (Asia/Manila)', config('app.timezone') === 'Asia/Manila', (string) config('app.timezone')],
            ['Argon2id Hashing', config('hashing.driver') === 'argon2id', (string) config('hashing.driver')],
            ['PostgreSQL + PostGIS', config('database.default') === 'pgsql', (string) config('database.default').' (expected: pgsql)'],
            ['Redis Cache Store', config('cache.default') === 'redis', (string) config('cache.default').' (expected: redis)'],
            ['Redis Queue Driver', config('queue.default') === 'redis', (string) config('queue.default').' (expected: redis)'],
            ['Google Maps API Key', $this->isConfigured(config('services.google_maps.api_key')), $this->maskStatus(config('services.google_maps.api_key'))],
            ['Gemini OCR API Key', $this->isConfigured(config('services.gemini.api_key')), $this->maskStatus(config('services.gemini.api_key'))],
            ['Turnstile Secret Key', $this->isConfigured(config('services.turnstile.secret_key')), $this->maskStatus(config('services.turnstile.secret_key'))],
            ['Webhook Signing Secret', $this->isConfigured(config('services.webhooks.signing_secret')), $this->maskStatus(config('services.webhooks.signing_secret'))],
            ['Backup & NPC 72h Playbook', is_file(base_path('docs/BACKUP_AND_INCIDENT_PLAYBOOK.md')), is_file(base_path('docs/BACKUP_AND_INCIDENT_PLAYBOOK.md')) ? 'present' : 'MISSING'],
            ['Audit Hash-Chain Integrity', AuditLog::verifyChainIntegrity(), AuditLog::verifyChainIntegrity() ? 'VALID' : 'TAMPERED'],
        ];

        $rows = [];
        $failed = 0;

        foreach ($checks as [$name, $ok, $detail]) {
            if (! $ok) {
                $failed++;
            }
            $rows[] = [$name, $ok ? 'PASS' : 'ACTION REQUIRED', $detail];
        }

        $this->table(['Preflight Check', 'Status', 'Current Value / Detail'], $rows);

        if ($failed > 0) {
            $this->warn(sprintf('%d production preflight item(s) still require configuration before go-live.', $failed));

            return self::FAILURE;
        }

        $this->info('All production go-live preflight checks PASSED. Ready for launch.');

        return self::SUCCESS;
    }

    private function isConfigured(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        $trimmed = trim($value);

        return $trimmed !== ''
            && ! str_contains(strtolower($trimmed), 'your_')
            && ! str_contains(strtolower($trimmed), '_here');
    }

    private function maskStatus(mixed $value): string
    {
        return $this->isConfigured($value) ? 'configured' : 'missing or placeholder';
    }
}
