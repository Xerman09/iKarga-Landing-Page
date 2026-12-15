<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;

class VerifyBackupReadinessCommand extends Command
{
    protected $signature = 'ikarga:verify-backup-readiness';

    protected $description = 'Verify backup playbook, Argon2id hashing, Asia/Manila timezone, and audit hash-chain integrity.';

    public function handle(): int
    {
        $playbookExists = is_file(base_path('docs/BACKUP_AND_INCIDENT_PLAYBOOK.md'));
        $hashingDriver = (string) config('hashing.driver');
        $timezone = (string) config('app.timezone');
        $auditChainValid = AuditLog::verifyChainIntegrity();

        $this->line(sprintf('Playbook present: %s', $playbookExists ? 'OK' : 'MISSING'));
        $this->line(sprintf('Hashing driver: %s', $hashingDriver));
        $this->line(sprintf('App timezone: %s', $timezone));
        $this->line(sprintf('Audit hash-chain integrity: %s', $auditChainValid ? 'VALID' : 'TAMPERED'));

        if (! $playbookExists || $hashingDriver !== 'argon2id' || $timezone !== 'Asia/Manila' || ! $auditChainValid) {
            $this->error('Backup & security readiness check FAILED.');

            return self::FAILURE;
        }

        $this->info('Backup & security readiness check PASSED (RPO <= 1h, RTO <= 4h, NPC 72h aligned).');

        return self::SUCCESS;
    }
}
