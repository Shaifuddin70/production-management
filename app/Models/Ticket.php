<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Ticket Model
 * 
 * This Eloquent model represents tickets (work requests/issues) in the production management system.
 * It's the core entity that tracks work requests from creation to resolution.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Soft deletes for data retention
 * - Relationship definitions
 * - Accessor methods for computed attributes
 * - Query scopes for filtering
 */
class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     * 
     * In vanilla PHP, you'd manually validate each field before saving.
     * Laravel's fillable property handles this automatically.
     */
    protected $fillable = [
        'domain_id',
        'subject',
        'assigned_to_id',
        'status_id',
        'priority_id',
        'is_deleted',
    ];

    /**
     * Get the attributes that should be cast.
     * 
     * Laravel automatically converts these fields to appropriate types.
     * In vanilla PHP, you'd manually cast dates and booleans.
     */
    protected function casts(): array
    {
        return [
            'is_deleted' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Ticket belongs to a Site
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the sites table and returns a site object.
     */
    public function site()
    {
        return $this->belongsTo(Site::class, 'domain_id');
    }

    /**
     * Relationship: Ticket belongs to a User (assigned to)
     * 
     * This is a many-to-one relationship.
     */
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    /**
     * Relationship: Ticket belongs to a TicketStatus
     * 
     * This is a many-to-one relationship.
     */
    public function status()
    {
        return $this->belongsTo(TicketStatus::class);
    }

    /**
     * Relationship: Ticket belongs to a TicketPriority
     * 
     * This is a many-to-one relationship.
     */
    public function priority()
    {
        return $this->belongsTo(TicketPriority::class);
    }

    /**
     * Relationship: Ticket can have multiple comments
     * 
     * This is a one-to-many relationship. In vanilla PHP, you'd write a method
     * that queries the ticket_comments table where ticket_id = this ticket's id.
     */
    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    /**
     * Relationship: Ticket can have multiple attachments
     * 
     * This is a one-to-many relationship.
     */
    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    /**
     * Relationship: Ticket can have multiple audit logs
     * 
     * This is a one-to-many relationship.
     */
    public function auditLogs()
    {
        return $this->hasMany(TicketAuditLog::class);
    }

    /**
     * Relationship: Ticket can have multiple work logs
     * 
     * This is a one-to-many relationship.
     */
    public function workLogs()
    {
        return $this->hasMany(WorkLog::class);
    }

    /**
     * Relationship: Ticket can have multiple tags (many-to-many)
     * 
     * This is a many-to-many relationship through the ticket_tags pivot table.
     * In vanilla PHP, you'd write a method that queries the ticket_tags table
     * and then fetches the related tags.
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'ticket_tags');
    }

    /**
     * Get the ticket's status name
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that fetches the status name from the related status record.
     */
    public function getStatusNameAttribute()
    {
        return $this->status ? $this->status->name : 'Unknown';
    }

    /**
     * Get the ticket's priority name
     * 
     * This is an accessor method.
     */
    public function getPriorityNameAttribute()
    {
        return $this->priority ? $this->priority->name : 'Unknown';
    }

    /**
     * Get the ticket's assigned user name
     * 
     * This is an accessor method.
     */
    public function getAssignedUserNameAttribute()
    {
        return $this->assignedTo ? $this->assignedTo->display_name : 'Unassigned';
    }

    /**
     * Scope: Get tickets by status
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE status_id = $statusId to your SQL query.
     */
    public function scopeByStatus($query, $statusId)
    {
        return $query->where('status_id', $statusId);
    }

    /**
     * Scope: Get tickets by priority
     * 
     * This is a query scope for filtering by priority.
     */
    public function scopeByPriority($query, $priorityId)
    {
        return $query->where('priority_id', $priorityId);
    }

    /**
     * Scope: Get tickets assigned to a user
     * 
     * This is a query scope for filtering by assigned user.
     */
    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to_id', $userId);
    }

    /**
     * Scope: Get tickets for a specific site
     * 
     * This is a query scope for filtering by site.
     */
    public function scopeForSite($query, $siteId)
    {
        return $query->where('domain_id', $siteId);
    }

    /**
     * Get total time spent on this ticket
     * 
     * This method calculates the total time from work logs.
     * In vanilla PHP, you'd write a method that sums work_time_minutes
     * from the work_log table for this ticket.
     */
    public function getTotalTimeSpentAttribute()
    {
        return $this->workLogs()->sum('work_time_minutes');
    }

    /**
     * Get total time spent in hours
     * 
     * This method converts minutes to hours for display.
     */
    public function getTotalTimeSpentHoursAttribute()
    {
        return round($this->total_time_spent / 60, 2);
    }
}