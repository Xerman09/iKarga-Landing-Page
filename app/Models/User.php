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
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use AuditableSoftDeletes, HasApiTokens, HasFactory, HasRoles, Notifiable, TwoFactorAuthenticatable;

    /**
     * Roles that strictly require confirmed Multi-Factor Authentication (MFA/2FA).
     *
     * @var list<string>
     */
    public const MFA_REQUIRED_ROLES = [
        'station_staff',
        'fleet_manager',
        'pilot_viewer',
        'super_admin',
    ];

    /**
     * In-memory defaults mirroring the column defaults, so freshly created users
     * report reward_points = 0 without mass-assigning it.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'reward_points' => 0,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * Privileged columns (reward_points, fleet_id, station_id, is_banned, banned_at,
     * unsubscribe_token, anonymized_at) are deliberately excluded: server code sets
     * them with forceFill() or direct assignment so no request payload can.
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
        'marketing_opt_in',
        'email_unsubscribed_at',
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
            'is_banned' => 'boolean',
            'banned_at' => 'datetime',
            'marketing_opt_in' => 'boolean',
            'email_unsubscribed_at' => 'datetime',
            'anonymized_at' => 'datetime',
            'is_deleted' => 'boolean',
            'deleted_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function requiresMandatoryMfa(): bool
    {
        return $this->hasAnyRole(self::MFA_REQUIRED_ROLES);
    }

    public function hasConfirmedMfa(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }

    /*
    |--------------------------------------------------------------------------
    | Tenant scope (single source of truth for policies and portals)
    |--------------------------------------------------------------------------
    */

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    /**
     * True for super_admin, or a fleet_manager assigned to the given fleet.
     */
    public function managesFleet(int|string|null $fleetId): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $fleetId !== null
            && $this->fleet_id !== null
            && $this->hasRole('fleet_manager')
            && (int) $this->fleet_id === (int) $fleetId;
    }

    /**
     * True for super_admin, or station_staff assigned to the given station.
     */
    public function managesStation(int|string|null $stationId): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $stationId !== null
            && $this->station_id !== null
            && $this->hasRole('station_staff')
            && (int) $this->station_id === (int) $stationId;
    }

    /**
     * True when the given owner/user id refers to this user.
     */
    public function owns(int|string|null $ownerId): bool
    {
        return $ownerId !== null && (int) $ownerId === (int) $this->id;
    }
}
