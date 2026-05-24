<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'property_id',
        'user_id',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'status',
        'offered_price',
        'notes',
        'preferences',
        'contacted_at',
        'closed_at',
        'is_assigned',
        'assigned_at',
        'assigned_by',
    ];

    protected $casts = [
        'offered_price' => 'decimal:2',
        'contacted_at'  => 'datetime',
        'closed_at'     => 'datetime',
        'is_assigned'   => 'boolean',
        'assigned_at'   => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * The agent the lead is *currently* assigned to (nullable until an
     * admin picks one).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The admin who made the assignment.
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Every agent who *could* take this lead — the listing owner plus
     * any agent whose coverage area matches the property's area.  All
     * candidates see the lead read-only until an admin assigns it to one.
     */
    public function candidates()
    {
        return $this->belongsToMany(User::class, 'lead_candidates')
                    ->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function isAssigned(): bool
    {
        return (bool) $this->is_assigned;
    }
}