<?php

namespace App\Domains\TaskManagement\Policies;

use App\Domains\TaskManagement\Models\Task;
use App\Domains\UserManagement\Models\User;

class TaskPolicy
{
    /**
     * Determine whether the user can view any tasks.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view tasks
        return true;
    }

    /**
     * Determine whether the user can view the task.
     */
    public function view(User $user, Task $task): bool
    {
        // Admin users can view any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can view tasks assigned to them
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can create tasks.
     */
    public function create(User $user): bool
    {
        // All authenticated users can create tasks
        return true;
    }

    /**
     * Determine whether the user can update the task.
     */
    public function update(User $user, Task $task): bool
    {
        // Admin users can update any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can only update tasks assigned to them
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can delete the task.
     */
    public function delete(User $user, Task $task): bool
    {
        // Admin users can delete any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can only delete tasks assigned to them
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can restore the task.
     */
    public function restore(User $user, Task $task): bool
    {
        // Admin users can restore any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can only restore tasks assigned to them
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can permanently delete the task.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        // Only admin users can permanently delete tasks
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can toggle the task status.
     */
    public function toggleStatus(User $user, Task $task): bool
    {
        // Admin users can toggle status of any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can only toggle status of tasks assigned to them
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can assign the task to another user.
     */
    public function assign(User $user, Task $task): bool
    {
        // Admin users can assign any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can only assign tasks that are assigned to them
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can manage tags for the task.
     */
    public function manageTags(User $user, Task $task): bool
    {
        // Admin users can manage tags for any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can only manage tags for tasks assigned to them
        return $task->assigned_to === $user->id;
    }

    /**
     * Determine whether the user can view the task's audit logs.
     */
    public function viewLogs(User $user, Task $task): bool
    {
        // Admin users can view logs for any task
        if ($user->isAdmin()) {
            return true;
        }

        // Regular users can only view logs for tasks assigned to them
        return $task->assigned_to === $user->id;
    }
}
