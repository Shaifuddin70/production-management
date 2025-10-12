<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * WorkCategory Model
 * 
 * This Eloquent model represents work categories for categorizing work log entries.
 * Categories: Bug Fix, Feature Development, Performance, UI/UX, Security, etc.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - One-to-many relationships
 * - Query scopes for filtering
 */
class WorkCategory extends Model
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
        ];
    }

    /**
     * Relationship: Category can have multiple work logs
     * 
     * This is a one-to-many relationship. In vanilla PHP, you'd write a method
     * that queries the work_log table where category_id = this category's id.
     */
    public function workLogs()
    {
        return $this->hasMany(WorkLog::class);
    }

    /**
     * Get the category's display name
     * 
     * Simple accessor method for consistent naming.
     */
    public function getDisplayNameAttribute()
    {
        return $this->name;
    }

    /**
     * Scope: Get only active categories
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE is_active = 1 to your SQL query.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get category by name
     * 
     * This is a query scope for finding categories by name.
     */
    public function scopeByName($query, $name)
    {
        return $query->where('name', $name);
    }
}