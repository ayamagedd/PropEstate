<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Agents/admins can list tasks.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_admin || $user->role === 'agent';
    }

    /**
     * Task owner or admin can view.
     */
    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->user_id || $user->is_admin;
    }

    /**
     * Agents and admins can create tasks.
     */
    public function create(User $user): bool
    {
        return $user->is_admin || $user->role === 'agent';
    }

    /**
     * Task owner or admin can update.
     */
    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id || $user->is_admin;
    }

    /**
     * Task owner or admin can delete.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id || $user->is_admin;
    }
}
