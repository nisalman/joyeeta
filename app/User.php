<?php

namespace App;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const SUPER_ADMIN = 1;

    public const ADMIN = 2;

    public const OPERATOR = 3;

    public const ROLES = [
        self::SUPER_ADMIN => 'Super Admin',
        self::ADMIN => 'Admin',
        self::OPERATOR => 'Operator',
    ];

    protected $fillable = [
        'name', 'email', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isSuperAdmin(): bool
    {
        return $this->user_role_id == self::SUPER_ADMIN;
    }

    public function isActive(): bool
    {
        return $this->status == 1;
    }

    /**
     * Locations this user may work with: all of them for a super admin,
     * otherwise the ones they are assigned to.
     */
    public function locations(): Builder
    {
        return match ((int) $this->user_role_id) {
            self::SUPER_ADMIN => location::query(),
            self::ADMIN => location::where('admin_id', $this->id),
            self::OPERATOR => location::where('operator_id', $this->id),
            default => location::whereRaw('1 = 0'),
        };
    }
}
