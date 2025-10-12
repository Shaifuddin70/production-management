<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * TicketStatus Model
 * 
 * This Eloquent model represents ticket statuses (New, Assigned, In-progress, etc.).
 * It's a lookup table that defines the possible states a ticket can be in.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - One-to-many relationships
 * - Query scopes for filtering
 */
class TicketStatus extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 
     * In vanilla PHP, you'd manually validate each field before saving.
     * Laravel's fillable property handles this automatically.
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Relationship: Status can have multiple tickets
     * 
     * This is a one-to-many relationship. In vanilla PHP, you'd write a method
     * that queries the tickets table where status_id = this status's id.
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Get the status's display name
     * 
     * Simple accessor method for consistent naming.
     */
    public function getDisplayNameAttribute()
    {
        return $this->name;
    }

    /**
     * Scope: Get status by name
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE name = $name to your SQL query.
     */
    public function scopeByName($query, $name)
    {
        return $query->where('name', $name);
    }
}