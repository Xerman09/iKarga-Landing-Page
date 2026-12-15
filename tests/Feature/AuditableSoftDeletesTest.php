<?php

declare(strict_types=1);

use App\Models\Fleet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('automatically populates audit columns on create, update, soft delete, and restore', function (): void {
    $actor = User::factory()->create();
    $this->actingAs($actor);

    $fleet = Fleet::query()->create([
        'name' => 'Pasig Transport Coop',
        'code' => 'PTC-001',
    ]);

    expect($fleet->created_by)->toBe($actor->id);
    expect($fleet->updated_by)->toBe($actor->id);
    expect($fleet->is_deleted)->toBeFalse();
    expect($fleet->deleted_at)->toBeNull();

    $fleet->delete();
    $trashed = Fleet::withTrashed()->findOrFail($fleet->id);

    expect($trashed->is_deleted)->toBeTrue();
    expect($trashed->deleted_at)->not->toBeNull();
    expect($trashed->deleted_by)->toBe($actor->id);

    $trashed->restore();
    $restored = Fleet::query()->findOrFail($fleet->id);

    expect($restored->is_deleted)->toBeFalse();
    expect($restored->deleted_at)->toBeNull();
    expect($restored->deleted_by)->toBeNull();
});

it('strictly blocks hard deletes on auditable core models', function (): void {
    $fleet = Fleet::query()->create([
        'name' => 'Immutable Coop',
        'code' => 'IMC-001',
    ]);

    expect(fn () => $fleet->forceDelete())
        ->toThrow(LogicException::class, 'Hard deletes are prohibited');

    expect(fn () => $fleet->forceDeleteQuietly())
        ->toThrow(LogicException::class, 'Hard deletes are prohibited');
});
