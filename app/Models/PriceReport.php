<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceReport extends Model
{
    use AuditableSoftDeletes, HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_QUARANTINED = 'quarantined';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'user_id',
        'station_id',
        'fuel_type',
        'reported_price',
        'extracted_prices_json',
        'source',
        'image_path',
        'confidence_score',
        'status',
        'idempotency_key',
        'reward_points_awarded',
        'moderation_notes',
        'moderated_by',
        'moderated_at',
    ];

    protected function casts(): array
    {
        return [
            'reported_price' => 'decimal:2',
            'extracted_prices_json' => 'array',
            'confidence_score' => 'decimal:4',
            'reward_points_awarded' => 'integer',
            'moderated_at' => 'datetime',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Station, $this>
     */
    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }
}
