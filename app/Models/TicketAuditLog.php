<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * TicketAuditLog Model
 * 
 * This Eloquent model represents audit logs for tracking ticket changes.
 * Provides audit trail for status changes, assignments, priority changes, etc.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Enum casting for action types
 * - Relationship definitions
 * - Query scopes for filtering
 */
class TicketAuditLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 
     * In vanilla PHP, you'd manually validate each field before saving.
     * Laravel's fillable property handles this automatically.
     */
    protected $fillable = [
        'ticket_id',
        'user_id',
        'action_type',
        'old_value',
        'new_value',
        'comment',
    ];

    /**
     * Get the attributes that should be cast.
     * 
     * Laravel automatically converts these fields to appropriate types.
     * In vanilla PHP, you'd manually cast dates.
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * Relationship: AuditLog belongs to a Ticket
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the tickets table and returns a ticket object.
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Relationship: AuditLog belongs to a User (who made the change)
     * 
     * This is a many-to-one relationship.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user's name who made the change
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that fetches the user's name from the related user record.
     */
    public function getUserNameAttribute()
    {
        return $this->user ? $this->user->display_name : 'Unknown';
    }

    /**
     * Get the action description
     * 
     * This is an accessor method for human-readable action descriptions.
     */
    public function getActionDescriptionAttribute()
    {
        $descriptions = [
            'Status Change' => 'Changed status',
            'Assignment' => 'Assigned ticket',
            'Priority Change' => 'Changed priority',
            'Comment Edited' => 'Edited comment',
            'Ticket Edited' => 'Edited ticket',
        ];
        
        return $descriptions[$this->action_type] ?? $this->action_type;
    }

    /**
     * Scope: Get audit logs for a specific ticket
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE ticket_id = $ticketId to your SQL query.
     */
    public function scopeForTicket($query, $ticketId)
    {
        return $query->where('ticket_id', $ticketId);
    }

    /**
     * Scope: Get audit logs by a specific user
     * 
     * This is a query scope for filtering by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Get audit logs by action type
     * 
     * This is a query scope for filtering by action type.
     */
    public function scopeByActionType($query, $actionType)
    {
        return $query->where('action_type', $actionType);
    }

    /**
     * Scope: Get recent audit logs
     * 
     * This is a query scope for getting recent changes.
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}