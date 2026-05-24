<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        'user_id',
        'agency_name',
        'license_number',
        'phone',
        'profile_photo',
        'coverage_areas',
        'total_sales',
        'total_revenue',
        'conversion_rate',
        'active_listings'
    ];

    protected $casts = [
        'coverage_areas' => 'array',
        'total_revenue' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'user_id', 'user_id');
    }

    public function leads()
    {
        return $this->hasManyThrough(Lead::class, Property::class, 'user_id', 'property_id');
    }
}