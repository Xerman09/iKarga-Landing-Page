<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelAnomaly extends Model
{
    use AuditableSoftDeletes;

    public const TYPE_OFF_ROUTE = 'off_route_station';

    public const TYPE_ABNORMAL_FREQUENCY = 'abnormal_frequency';

    public const TYPE_EFFICIENCY_DROP = 'efficiency_drop';

    protected $fillable = [
        'fleet_id',
        'vehicle_id',
        'refuel_log_id',
        'anomaly_type',
        'severity',
        'summary',
        'details_json',
        'resolved_at',
        'resolved_by',
    ];

    protected function casts(): array
    {
        return [
            'details_json' => 'array',
            'resolved_at' => 'datetime',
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
     * @return BelongsTo<RefuelLog, $this>
     */
    public function refuelLog(): BelongsTo
    {
        return $this->belongsTo(RefuelLog::class);
    }
}
