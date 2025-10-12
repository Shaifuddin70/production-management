<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * TicketTag Model
 * 
 * This Eloquent model represents the pivot table for many-to-many relationship
 * between tickets and tags. Links tickets with tags for categorization and filtering.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Pivot table relationships
 * - Query scopes for filtering
 */
class TicketTag extends Model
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
        'tag_id',
        'assigned_by',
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
     * Relationship: TicketTag belongs to a Ticket
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the tickets table and returns a ticket object.
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Relationship: TicketTag belongs to a Tag
     * 
     * This is a many-to-one relationship.
     */
    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }

    /**
     * Relationship: TicketTag belongs to a User (who assigned the tag)
     * 
     * This is a many-to-one relationship.
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Get the tag name
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that fetches the tag name from the related tag record.
     */
    public function getTagNameAttribute()
    {
        return $this->tag ? $this->tag->name : 'Unknown';
    }

    /**
     * Get the assigner's name
     * 
     * This is an accessor method for getting the user who assigned the tag.
     */
    public function getAssignerNameAttribute()
    {
        return $this->assignedBy ? $this->assignedBy->display_name : 'Unknown';
    }

    /**
     * Scope: Get tags for a specific ticket
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE ticket_id = $ticketId to your SQL query.
     */
    public function scopeForTicket($query, $ticketId)
    {
        return $query->where('ticket_id', $ticketId);
    }

    /**
     * Scope: Get tickets for a specific tag
     * 
     * This is a query scope for filtering by tag.
     */
    public function scopeForTag($query, $tagId)
    {
        return $query->where('tag_id', $tagId);
    }

    /**
     * Scope: Get tags assigned by a specific user
     * 
     * This is a query scope for filtering by assigner.
     */
    public function scopeAssignedBy($query, $userId)
    {
        return $query->where('assigned_by', $userId);
    }
}