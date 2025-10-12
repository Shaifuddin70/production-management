<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Tag Model
 * 
 * This Eloquent model represents tags for categorizing tickets.
 * Tags help organize and filter tickets (Bug, High Priority, Security, etc.).
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Many-to-many relationships
 * - Query scopes for filtering
 */
class Tag extends Model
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
     * Get the attributes that should be cast.
     * 
     * Laravel automatically converts these fields to appropriate types.
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Tag can be assigned to multiple tickets (many-to-many)
     * 
     * This is a many-to-many relationship through the ticket_tags pivot table.
     * In vanilla PHP, you'd write a method that queries the ticket_tags table
     * and then fetches the related tickets.
     */
    public function tickets()
    {
        return $this->belongsToMany(Ticket::class, 'ticket_tags');
    }

    /**
     * Get the tag's display name
     * 
     * Simple accessor method for consistent naming.
     */
    public function getDisplayNameAttribute()
    {
        return $this->name;
    }

    /**
     * Scope: Get tags by name (case insensitive)
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE name LIKE '%$name%' to your SQL query.
     */
    public function scopeByName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
}