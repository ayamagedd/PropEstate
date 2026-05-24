<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    /**
     * Agents see only their own leads; admins see all.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_admin || $user->role === 'agent';
    }

    /**
     * Lead owner or admin can view.
     */
    public function view(User $user, Lead $lead): bool
    {
        return $user->id === $lead->user_id || $user->is_admin;
    }

    /**
     * Anyone can create a lead (inquiry).
     */
    public function create(?User $user): bool
    {
        return true;
    }

    /**
     * Only the assigned agent or admin can update.
     */
    public function update(User $user, Lead $lead): bool
    {
        return $user->id === $lead->user_id || $user->is_admin;
    }

    /**
     * Only admin can delete leads.
     */
    public function delete(User $user, Lead $lead): bool
    {
        return $user->is_admin;
    }
}
