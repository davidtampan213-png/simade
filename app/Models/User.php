<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'access_roles',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'access_roles' => 'array',
        ];
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDosen()
    {
        return $this->role === 'dosen';
    }

    public function hasAccess(string $capability): bool
    {
        return in_array($capability, $this->allowedCapabilities(), true);
    }

    /**
     * Return only recognised, database-backed domain capabilities.
     * Invalid, malformed, or missing data fails closed.
     */
    public function allowedCapabilities(): array
    {
        $roles = $this->access_roles ?? [];
        $allowed = ['mahasiswa', 'dosen'];

        if (!is_array($roles)) {
            return [];
        }

        return array_values(array_intersect($allowed, $roles));
    }
}
