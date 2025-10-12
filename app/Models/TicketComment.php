<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * TicketComment Model
 * 
 * This Eloquent model represents comments on tickets for threaded discussions.
 * Allows users to discuss and collaborate on ticket resolution.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Relationship definitions
 * - Query scopes for filtering
 */
class TicketComment extends Model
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
        'comment',
        'version',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     * 
     * Laravel automatically converts these fields to appropriate types.
     * In vanilla PHP, you'd manually cast booleans.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Comment belongs to a Ticket
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the tickets table and returns a ticket object.
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Relationship: Comment belongs to a User (who wrote it)
     * 
     * This is a many-to-one relationship.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the comment author's name
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that fetches the user's name from the related user record.
     */
    public function getAuthorNameAttribute()
    {
        return $this->user ? $this->user->display_name : 'Unknown';
    }

    /**
     * Scope: Get only active comments
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE is_active = 1 to your SQL query.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get comments for a specific ticket
     * 
     * This is a query scope for filtering by ticket.
     */
    public function scopeForTicket($query, $ticketId)
    {
        return $query->where('ticket_id', $ticketId);
    }

    /**
     * Scope: Get comments by a specific user
     * 
     * This is a query scope for filtering by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}