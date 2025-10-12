<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * TicketPolicy
 * 
 * This policy class handles authorization for ticket operations.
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
class TicketPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any tickets.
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
        // All authenticated users can view tickets
        // In a real application, you'd check specific permissions
        return true;
    }

    /**
     * Determine whether the user can view the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has access to the ticket.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function view(User $user, Ticket $ticket): bool
    {
        // Users can view tickets they're assigned to, or if they're admins/managers
        return $ticket->assigned_to_id === $user->id || 
               $user->hasRole(['Admin', 'Account Manager']) ||
               $this->isTicketOwner($user, $ticket);
    }

    /**
     * Determine whether the user can create tickets.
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
        // All authenticated users can create tickets
        // In a real application, you'd check specific permissions
        return true;
    }

    /**
     * Determine whether the user can update the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to update.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions and role checking.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function update(User $user, Ticket $ticket): bool
    {
        // Users can update tickets they're assigned to, or if they're admins/managers
        return $ticket->assigned_to_id === $user->id || 
               $user->hasRole(['Admin', 'Account Manager']) ||
               $this->isTicketOwner($user, $ticket);
    }

    /**
     * Determine whether the user can delete the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to delete.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        // Only admins can delete tickets
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can restore the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to restore.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function restore(User $user, Ticket $ticket): bool
    {
        // Only admins can restore tickets
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can permanently delete the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to permanently delete.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function forceDelete(User $user, Ticket $ticket): bool
    {
        // Only admins can permanently delete tickets
        return $user->hasRole('Admin');
    }

    /**
     * Determine whether the user can assign the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to assign.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function assign(User $user, Ticket $ticket): bool
    {
        // Only admins and managers can assign tickets
        return $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can change the ticket status.
     * 
     * In vanilla PHP, you'd manually check if user has permission to change status.
     * Laravel's policy system handles this automatically with
     * role-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function changeStatus(User $user, Ticket $ticket): bool
    {
        // Users can change status of tickets they're assigned to, or if they're admins/managers
        return $ticket->assigned_to_id === $user->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Determine whether the user can add comments to the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to comment.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function comment(User $user, Ticket $ticket): bool
    {
        // All authenticated users can comment on tickets
        return true;
    }

    /**
     * Determine whether the user can attach files to the ticket.
     * 
     * In vanilla PHP, you'd manually check if user has permission to attach files.
     * Laravel's policy system handles this automatically with
     * relationship-based permissions.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    public function attach(User $user, Ticket $ticket): bool
    {
        // Users can attach files to tickets they're assigned to, or if they're admins/managers
        return $ticket->assigned_to_id === $user->id || 
               $user->hasRole(['Admin', 'Account Manager']);
    }

    /**
     * Check if the user is the owner of the ticket's site
     * 
     * This is a helper method for checking site ownership.
     * In vanilla PHP, you'd manually check the relationship.
     * 
     * @param User $user
     * @param Ticket $ticket
     * @return bool
     */
    private function isTicketOwner(User $user, Ticket $ticket): bool
    {
        // Check if user is the account manager for the ticket's site
        return $ticket->site && $ticket->site->account_manager_id === $user->id;
    }
}