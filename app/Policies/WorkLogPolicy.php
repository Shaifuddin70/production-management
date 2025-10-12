<?php

namespace App\Policies;

use App\Models\WorkLog;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * WorkLogPolicy
 * 
 * This policy class handles authorization for work log operations.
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
class WorkLogPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any work logs.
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
        // All authenticated users can view work logs
        // In a real application, you'd check specific permissions
        return true;
    }

    /**
     * Determine whether the user can view the work log.
     * 
     * In vanilla PHP, you'd manually check if user has access to the work log.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function view(User $user, WorkLog $workLog): bool
    {
        // Users can view their own work logs, or if they're admins/managers
        return $workLog->user_id === $user->id || 
               $user->hasRole(['Admin', 'Account Manager']) ||
               $this->isWorkLogOwner($user, $workLog);
    }

    /**
     * Determine whether the user can create work logs.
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
        // All authenticated users can create work logs
        // In a real application, you'd check specific permissions
        return true;
    }

    /**
     * Determine whether the user can update the work log.
     * 
     * In vanilla PHP, you'd manually check if user has permission to update.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions and role checking.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function update(User $user, WorkLog $workLog): bool
    {
        // Users can update their own work logs if not approved, or if they're admins/managers
        return ($workLog->user_id === $user->id && $workLog->status !== 'approved') || 
               $user->hasRole(['Admin', 'Account Manager']) ||
               $this->isWorkLogOwner($user, $workLog);
    }

    /**
     * Determine whether the user can delete the work log.
     * 
     * In vanilla PHP, you'd manually check if user has permission to delete.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions and role checking.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function delete(User $user, WorkLog $workLog): bool
    {
        // Users can delete their own work logs if not approved, or if they're admins
        return ($workLog->user_id === $user->id && $workLog->status !== 'approved') || 
               $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can restore the work log.
     * 
     * In vanilla PHP, you'd manually check if user has permission to restore.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function restore(User $user, WorkLog $workLog): bool
    {
        // Only admins can restore work logs
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can permanently delete the work log.
     * 
     * In vanilla PHP, you'd manually check if user has permission to permanently delete.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function forceDelete(User $user, WorkLog $workLog): bool
    {
        // Only admins can permanently delete work logs
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can approve the work log.
     * 
     * In vanilla PHP, you'd manually check if user has permission to approve.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function approve(User $user, WorkLog $workLog): bool
    {
        // Only admins and managers can approve work logs
        return $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can reject the work log.
     * 
     * In vanilla PHP, you'd manually check if user has permission to reject.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function reject(User $user, WorkLog $workLog): bool
    {
        // Only admins and managers can reject work logs
        return $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can view work logs for a specific user.
     * 
     * In vanilla PHP, you'd manually check if user has permission to view other users' work logs.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param User $targetUser
     * @return bool
     */
    public function viewUserWorkLogs(User $user, User $targetUser): bool
    {
        // Users can view their own work logs, or if they're admins/managers
        return $user->id === $targetUser->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can view work logs for a specific ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to view ticket work logs.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    public function viewTicketWorkLogs(User $user, WorkLog $workLog): bool
    {
        // Users can view work logs for tickets they're assigned to, or if they're admins/managers
        return $workLog->ticket->assigned_to_id === $user->id || 
               $user->hasRole(['Admin', 'Account Manager']) ||
               $this->isWorkLogOwner($user, $workLog);
    }

    /**
     * Check if the user is the owner of the work log's site
     * 
     * This is a helper method for checking site ownership.
     * In vanilla PHP, you'd manually check the relationship.
     * 
     * @param User $user
     * @param WorkLog $workLog
     * @return bool
     */
    private function isWorkLogOwner(User $user, WorkLog $workLog): bool
    {
        // Check if user is the account manager for the work log's site
        return $workLog->site && $workLog->site->account_manager_id === $user->id;
    }
}