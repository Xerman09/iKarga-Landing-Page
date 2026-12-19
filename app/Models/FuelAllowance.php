<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelAllowance extends Model
{
    use AuditableSoftDeletes;

    public const STATUS_ISSUED = 'issued';

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    /**
     * Statuses from which a driver may (re)submit a liquidation.
     * Approved allowances are final; submitted ones are locked while under review.
     *
     * @var list<string>
     */
    public const LIQUIDATABLE_STATUSES = [
        self::STATUS_ISSUED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'fleet_id',
        'vehicle_id',
        'driver_id',
        'voucher_code',
        'amount',
        'liquidated_amount',
        'liquidated_by',
        'receipt_path',
        'status',
        'idempotency_key',
        'liquidation_idempotency_key',
        'approved_by',
        'approved_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'liquidated_amount' => 'decimal:2',
            'approved_at' => 'datetime',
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
     * @return BelongsTo<Vehicle, $this>
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
