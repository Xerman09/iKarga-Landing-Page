<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    use AuditableSoftDeletes, HasFactory;

    protected $fillable = [
        'fleet_id',
        'assigned_driver_id',
        'plate_number',
        'vehicle_type',
        'fuel_type',
        'expected_km_per_liter',
        'tank_capacity_liters',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'expected_km_per_liter' => 'decimal:2',
            'tank_capacity_liters' => 'decimal:2',
            'is_active' => 'boolean',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Fleet, $this>
     */
    public function fleet(): BelongsTo
    {
        return $this->belongsTo(Fleet::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedDriver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_driver_id');
    }
}
