<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AccountErasureService
{
    /**
     * Perform RA 10173 self-serve PII anonymization & cryptographic erasure
     * while preserving soft-delete audit/ledger integrity (never hard-deletes).
     */
    public function eraseAccount(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $erasureHash = hash('sha256', random_bytes(32));
            $anonymizedEmail = sprintf('erased-%s@erased.ikarga.local', substr($erasureHash, 0, 20));

            // Revoke all Sanctum personal access tokens immediately
            $user->tokens()->delete();

            // Cryptographically erase PII and credentials
            $user->forceFill([
                'name' => 'Deleted User',
                'email' => $anonymizedEmail,
                'password' => Hash::make(bin2hex(random_bytes(32))),
                'remember_token' => null,
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'unsubscribe_token' => null,
                'marketing_opt_in' => false,
                'anonymized_at' => now(),
                'is_deleted' => true,
                'deleted_at' => now(),
                'deleted_by' => $user->id,
                'updated_by' => $user->id,
            ])->save();

            // Record non-PII compliance audit event
            AuditLog::query()->create([
                'actor_id' => $user->id,
                'action' => 'privacy.account_erased',
                'auditable_type' => User::class,
                'auditable_id' => $user->id,
                'new_values' => [
                    'erasure_method' => 'pii_anonymization_and_token_revocation',
                    'erasure_digest' => substr($erasureHash, 0, 16),
                ],
            ]);
        });
    }
}
