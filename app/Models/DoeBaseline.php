<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoeBaseline extends Model
{
    use AuditableSoftDeletes, HasFactory;

    protected $fillable = [
        'city',
        'province',
        'brand',
        'fuel_type',
        'prevailing_price',
        'min_price',
        'max_price',
        'weekly_delta',
        'effective_date',
    ];

    protected function casts(): array
    {
        return [
            'prevailing_price' => 'decimal:2',
            'min_price' => 'decimal:2',
            'max_price' => 'decimal:2',
            'weekly_delta' => 'decimal:2',
            'effective_date' => 'date',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }
}
