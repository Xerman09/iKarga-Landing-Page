<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\AuditableSoftDeletes;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use AuditableSoftDeletes, HasApiTokens, HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * Roles that strictly require confirmed Multi-Factor Authentication (MFA/2FA).
     *
     * @var list<string>
     */
    public const MFA_REQUIRED_ROLES = [
        'fleet_manager',
        'pilot_viewer',
        'super_admin',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'timezone',
        'currency',
        'default_fuel_type',
        'reward_points',
        'fleet_id',
        'station_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'reward_points' => 'integer',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function requiresMandatoryMfa(): bool
    {
        if (! method_exists($this, 'hasAnyRole')) {
            return false;
        }

        return $this->hasAnyRole(self::MFA_REQUIRED_ROLES);
    }

    public function hasConfirmedMfa(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }
}
