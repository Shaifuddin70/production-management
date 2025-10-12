<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Company Model
 * 
 * This Eloquent model represents companies (clients) in the production management system.
 * It's similar to a plain PHP class that would wrap database operations for the companies table.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Mass assignment protection
 * - Relationship definitions
 * - Accessor methods for computed attributes
 */
class Company extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 
     * In vanilla PHP, you'd manually validate each field before saving.
     * Laravel's fillable property handles this automatically.
     */
    protected $fillable = [
        'company_name',
        'street_address',
        'city',
        'state',
        'zip',
        'contact_person_id',
        'phone',
        'email',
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
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Company belongs to a User (contact person)
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the users table and returns a user object.
     */
    public function contactPerson()
    {
        return $this->belongsTo(User::class, 'contact_person_id');
    }

    /**
     * Relationship: Company can have multiple sites
     * 
     * This is a one-to-many relationship. In vanilla PHP, you'd write a method
     * that queries the sites table where company_id = this company's id.
     */
    public function sites()
    {
        return $this->hasMany(Site::class);
    }

    /**
     * Get the full address as a single string
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that concatenates address fields and returns the result.
     */
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->street_address,
            $this->city,
            $this->state,
            $this->zip
        ]);
        
        return implode(', ', $parts);
    }

    /**
     * Get the company's display name
     * 
     * Simple accessor method for consistent naming.
     */
    public function getDisplayNameAttribute()
    {
        return $this->company_name;
    }
}