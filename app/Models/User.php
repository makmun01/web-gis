<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PENGELOLA = 'pengelola';
    public const ROLE_WISATAWAN = 'wisatawan';

    public const ROLES = [
        self::ROLE_ADMIN => 'Administrator',
        self::ROLE_PENGELOLA => 'Pengelola Wisata',
        self::ROLE_WISATAWAN => 'Wisatawan',
    ];

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPengelola(): bool
    {
        return $this->role === self::ROLE_PENGELOLA;
    }

    public function isWisatawan(): bool
    {
        return $this->role === self::ROLE_WISATAWAN;
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst($this->role);
    }

    public function dashboardRoute(): string
    {
        return $this->hasRole(self::ROLE_ADMIN, self::ROLE_PENGELOLA)
            ? route('admin.dashboard')
            : route('home');
    }

    public function lokasi(): HasMany
    {
        return $this->hasMany(Lokasi::class, 'user_id');
    }

    public function berita(): HasMany
    {
        return $this->hasMany(Berita::class, 'user_id');
    }
}
