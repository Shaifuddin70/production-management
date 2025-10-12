<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Site Model
 * 
 * This Eloquent model represents websites/domains managed in the production management system.
 * It's similar to a plain PHP class that would handle database operations for the sites table.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Enum casting for account categories
 * - Relationship definitions
 * - Accessor methods for computed attributes
 */
class Site extends Model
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
        'domain',
        'is_live',
        'live_since',
        'test_site',
        'account_category',
        'company_id',
        'account_manager_id',
        'notes',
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
            'is_live' => 'boolean',
            'live_since' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Site belongs to a Company
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the companies table and returns a company object.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Relationship: Site belongs to a User (account manager)
     * 
     * This is a many-to-one relationship.
     */
    public function accountManager()
    {
        return $this->belongsTo(User::class, 'account_manager_id');
    }

    /**
     * Relationship: Site can have multiple tickets
     * 
     * This is a one-to-many relationship. In vanilla PHP, you'd write a method
     * that queries the tickets table where domain_id = this site's id.
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'domain_id');
    }

    /**
     * Relationship: Site can have multiple work logs
     * 
     * This is a one-to-many relationship.
     */
    public function workLogs()
    {
        return $this->hasMany(WorkLog::class);
    }

    /**
     * Get the site's status as a human-readable string
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that checks the is_live field and returns appropriate text.
     */
    public function getStatusAttribute()
    {
        return $this->is_live ? 'Live' : 'Development';
    }

    /**
     * Get the site's display name (domain)
     * 
     * Simple accessor method for consistent naming.
     */
    public function getDisplayNameAttribute()
    {
        return $this->domain;
    }

    /**
     * Scope: Get only live sites
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE is_live = 1 to your SQL query.
     */
    public function scopeLive($query)
    {
        return $query->where('is_live', true);
    }

    /**
     * Scope: Get only development sites
     * 
     * This is a query scope for filtering development sites.
     */
    public function scopeDevelopment($query)
    {
        return $query->where('is_live', false);
    }
}