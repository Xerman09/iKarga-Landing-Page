<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use LogicException;

/**
 * Automatically manages audit and soft-delete columns on core models:
 * is_deleted, deleted_at, deleted_by, created_by, updated_by, created_at, updated_at.
 * Hard deletes (forceDelete) are strictly prohibited.
 *
 * @mixin Model
 */
trait AuditableSoftDeletes
{
    use SoftDeletes;

    public static function bootAuditableSoftDeletes(): void
    {
        static::creating(function (Model $model): void {
            $actorId = Auth::id();

            if ($actorId !== null) {
                if ($model->getAttribute('created_by') === null) {
                    $model->setAttribute('created_by', $actorId);
                }
                if ($model->getAttribute('updated_by') === null) {
                    $model->setAttribute('updated_by', $actorId);
                }
            }

            if ($model->getAttribute('is_deleted') === null) {
                $model->setAttribute('is_deleted', false);
            }
        });

        static::updating(function (Model $model): void {
            $actorId = Auth::id();

            if ($actorId !== null) {
                $model->setAttribute('updated_by', $actorId);
            }
        });

        static::deleting(function (Model $model): void {
            if (method_exists($model, 'isForceDeleting') && $model->isForceDeleting()) {
                throw new LogicException(
                    sprintf('Hard deletes are prohibited on core model [%s].', $model::class)
                );
            }

            $actorId = Auth::id();
            $model->setAttribute('is_deleted', true);

            if ($actorId !== null) {
                $model->setAttribute('deleted_by', $actorId);
                $model->setAttribute('updated_by', $actorId);
            }

            // Persist audit flags quietly before SoftDeletes writes deleted_at
            $model->newModelQuery()
                ->where($model->getKeyName(), $model->getKey())
                ->update([
                    'is_deleted' => true,
                    'deleted_by' => $model->getAttribute('deleted_by'),
                    'updated_by' => $model->getAttribute('updated_by'),
                ]);
        });

        static::restoring(function (Model $model): void {
            $actorId = Auth::id();

            $model->setAttribute('is_deleted', false);
            $model->setAttribute('deleted_by', null);

            if ($actorId !== null) {
                $model->setAttribute('updated_by', $actorId);
            }
        });
    }

    public function initializeAuditableSoftDeletes(): void
    {
        $this->mergeCasts([
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
        ]);
    }

    /**
     * Strictly block hard deletes on core models.
     */
    public function forceDelete(): ?bool
    {
        throw new LogicException(
            sprintf('Hard deletes are prohibited on core model [%s].', static::class)
        );
    }

    /**
     * Strictly block quiet hard deletes on core models.
     */
    public function forceDeleteQuietly(): ?bool
    {
        throw new LogicException(
            sprintf('Hard deletes are prohibited on core model [%s].', static::class)
        );
    }
}
