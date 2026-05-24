<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * Anyone can view the listing index.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Public can view approved properties; owners/admins can view any status.
     */
    public function view(?User $user, Property $property): bool
    {
        if ($property->status === 'approved') {
            return true;
        }

        if (!$user) {
            return false;
        }

        return $user->id === $property->user_id || $user->is_admin;
    }

    /**
     * Only agents and admins can create properties.
     */
    public function create(User $user): bool
    {
        return $user->is_admin || $user->role === 'agent';
    }

    /**
     * Owners can update their own listings; admins can update any.
     */
    public function update(User $user, Property $property): bool
    {
        return $user->id === $property->user_id || $user->is_admin;
    }

    /**
     * Owners can delete their own listings; admins can delete any.
     */
    public function delete(User $user, Property $property): bool
    {
        return $user->id === $property->user_id || $user->is_admin;
    }
}
