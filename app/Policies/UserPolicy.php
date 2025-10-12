<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * UserPolicy
 * 
 * This policy class handles authorization for user operations.
 * It's similar to a plain PHP class that would check user permissions,
 * but Laravel provides built-in features like role-based access control,
 * relationship-based permissions, and automatic policy resolution.
 * 
 * Key Laravel features used:
 * - Policy classes for authorization
 * - Role-based access control
 * - Relationship-based permissions
 * - Automatic policy resolution
 */
class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any users.
     * 
     * In vanilla PHP, you'd manually check user roles and permissions.
     * Laravel's policy system handles this automatically with
     * built-in role checking and relationship-based permissions.
     * 
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        // Only admins and managers can view all users
        return $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can view the user.
     * 
     * In vanilla PHP, you'd manually check if user has access to the user.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function view(User $user, User $model): bool
    {
        // Users can view their own profile, or if they're admins/managers
        return $user->id === $model->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can create users.
     * 
     * In vanilla PHP, you'd manually check user roles and permissions.
     * Laravel's policy system handles this automatically with
     * built-in role checking.
     * 
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        // Only admins and managers can create users
        return $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can update the user.
     * 
     * In vanilla PHP, you'd manually check if user has permission to update.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions and role checking.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function update(User $user, User $model): bool
    {
        // Users can update their own profile, or if they're admins/managers
        return $user->id === $model->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can delete the user.
     * 
     * In vanilla PHP, you'd manually check if user has permission to delete.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function delete(User $user, User $model): bool
    {
        // Only admins can delete users, and users cannot delete themselves
        return $user->hasRole('Admin') && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can restore the user.
     * 
     * In vanilla PHP, you'd manually check if user has permission to restore.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function restore(User $user, User $model): bool
    {
        // Only admins can restore users
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can permanently delete the user.
     * 
     * In vanilla PHP, you'd manually check if user has permission to permanently delete.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function forceDelete(User $user, User $model): bool
    {
        // Only admins can permanently delete users, and users cannot delete themselves
        return $user->hasRole('Admin') && $user->id !== $model->id;
    }

    /**
     * Determine whether the user can change the user's role.
     * 
     * In vanilla PHP, you'd manually check if user has permission to change roles.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function changeRole(User $user, User $model): bool
    {
        // Only admins can change user roles
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can view the user's work logs.
     * 
     * In vanilla PHP, you'd manually check if user has permission to view work logs.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function viewWorkLogs(User $user, User $model): bool
    {
        // Users can view their own work logs, or if they're admins/managers
        return $user->id === $model->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can view the user's tickets.
     * 
     * In vanilla PHP, you'd manually check if user has permission to view tickets.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function viewTickets(User $user, User $model): bool
    {
        // Users can view their own tickets, or if they're admins/managers
        return $user->id === $model->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can view the user's statistics.
     * 
     * In vanilla PHP, you'd manually check if user has permission to view statistics.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function viewStatistics(User $user, User $model): bool
    {
        // Users can view their own statistics, or if they're admins/managers
        return $user->id === $model->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can manage the user's permissions.
     * 
     * In vanilla PHP, you'd manually check if user has permission to manage permissions.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function managePermissions(User $user, User $model): bool
    {
        // Only admins can manage user permissions
        return $user->hasRole('Admin');
    }
}