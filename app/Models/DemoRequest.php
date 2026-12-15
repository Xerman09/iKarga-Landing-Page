<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    use AuditableSoftDeletes;

    protected $fillable = [
        'full_name',
        'email',
        'organization',
        'inquiry_type',
        'city',
        'fleet_size',
        'message',
        'consent_accepted',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'fleet_size' => 'integer',
            'consent_accepted' => 'boolean',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }
}
