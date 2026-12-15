<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use AuditableSoftDeletes;

    protected $fillable = [
        'actor_id',
        'action',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'correlation_id',
        'previous_hash',
        'entry_hash',
    ];

    protected static function booted(): void
    {
        static::creating(function (AuditLog $log): void {
            if ($log->correlation_id === null && app()->bound('request')) {
                $cid = request()->attributes->get('correlation_id');
                if (is_string($cid) && $cid !== '') {
                    $log->correlation_id = $cid;
                }
            }

            $latest = static::query()->orderByDesc('id')->value('entry_hash');
            $previousHash = is_string($latest) && $latest !== '' ? $latest : str_repeat('0', 64);

            $rawNewValues = $log->getAttribute('new_values');
            $log->previous_hash = $previousHash;
            $log->entry_hash = self::computeHash(
                previousHash: $previousHash,
                actorId: $log->actor_id,
                action: (string) $log->action,
                auditableType: (string) ($log->auditable_type ?? ''),
                auditableId: $log->auditable_id,
                newValues: is_array($rawNewValues) ? $rawNewValues : []
            );
        });
    }

    /**
     * @param  array<string, mixed>  $newValues
     */
    public static function computeHash(
        string $previousHash,
        ?int $actorId,
        string $action,
        string $auditableType,
        ?int $auditableId,
        array $newValues
    ): string {
        $canonical = json_encode([
            'previous_hash' => $previousHash,
            'actor_id' => $actorId,
            'action' => $action,
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId,
            'new_values' => $newValues,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return hash('sha256', (string) $canonical);
    }

    public static function verifyChainIntegrity(): bool
    {
        $expectedPrevious = str_repeat('0', 64);

        foreach (static::query()->orderBy('id')->cursor() as $entry) {
            if ($entry->previous_hash !== $expectedPrevious) {
                return false;
            }

            $entryNewValues = $entry->getAttribute('new_values');
            $recomputed = self::computeHash(
                previousHash: (string) $entry->previous_hash,
                actorId: $entry->actor_id,
                action: (string) $entry->action,
                auditableType: (string) ($entry->auditable_type ?? ''),
                auditableId: $entry->auditable_id,
                newValues: is_array($entryNewValues) ? $entryNewValues : []
            );

            if (! hash_equals($recomputed, (string) $entry->entry_hash)) {
                return false;
            }

            $expectedPrevious = (string) $entry->entry_hash;
        }

        return true;
    }

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
