<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass-assignable attributes.
     * SECURITY: is_admin, role deliberately excluded to prevent privilege escalation.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_active',
        'agent_application',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'is_admin',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_admin'          => 'boolean',
        'is_active'         => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function agent()
    {
        return $this->hasOne(Agent::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteProperties()
    {
        return $this->belongsToMany(Property::class, 'favorites')
            ->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function propertyVisits()
    {
        return $this->hasMany(PropertyVisit::class);
    }

    public function recentlyViewed()
    {
        return $this->hasMany(RecentlyViewed::class)
            ->orderByDesc('viewed_at');
    }

    public function propertyReports()
    {
        return $this->hasMany(PropertyReport::class);
    }

    // ── Helpers ───────────────────────────────────────────────
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent' || $this->agent !== null;
    }

    public function isBuyer(): bool
    {
        return !$this->is_admin && $this->role !== 'agent';
    }

    /**
     * Check if user has favorited a property.
     */
    public function hasFavorited(Property $property): bool
    {
        return $this->favorites()->where('property_id', $property->id)->exists();
    }

    /**
     * Check if user has reviewed a property.
     */
    public function hasReviewed(int $propertyId): bool
    {
        return $this->reviews()->where('property_id', $propertyId)->exists();
    }
}
