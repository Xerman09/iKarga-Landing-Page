<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    use AuditableSoftDeletes, HasFactory;

    protected $fillable = [
        'google_place_id',
        'name',
        'brand',
        'address',
        'city',
        'province',
        'latitude',
        'longitude',
        'location',
        'is_partner_verified',
        'is_24_hours',
        'amenities_json',
        'payment_methods_json',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_partner_verified' => 'boolean',
            'is_24_hours' => 'boolean',
            'amenities_json' => 'array',
            'payment_methods_json' => 'array',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<User, $this>
     */
    public function staff(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany<FuelPrice, $this>
     */
    public function fuelPrices(): HasMany
    {
        return $this->hasMany(FuelPrice::class);
    }

    /**
     * @return HasMany<StationPromo, $this>
     */
    public function promos(): HasMany
    {
        return $this->hasMany(StationPromo::class);
    }
}
