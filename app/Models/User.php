<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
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
        'actif',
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
            'actif' => 'boolean',
        ];
    }

    /**
     * Get the orders created by this user (commercial).
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'commercial_id');
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is commercial.
     */
    public function isCommercial(): bool
    {
        return $this->role === 'commercial';
    }

    /**
     * Check if user is caissier.
     */
    public function isCaissier(): bool
    {
        return $this->role === 'caissier';
    }

    /**
     * Check if user is infografiste.
     */
    public function isInfografiste(): bool
    {
        return $this->role === 'infografiste';
    }

    /**
     * Check if user is technicien.
     */
    public function isTechnicien(): bool
    {
        return $this->role === 'technicien';
    }

    /**
     * Check if user has one of the given roles.
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        return $this->role === $roles;
    }

    /**
     * Get the role label.
     */
    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin' => 'Administrateur',
            'commercial' => 'Commercial',
            'caissier' => 'Caissier',
            'infografiste' => 'Infografiste',
            'technicien' => 'Technicien',
            default => $this->role,
        };
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Scope a query to only include users with a specific role.
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }
}
