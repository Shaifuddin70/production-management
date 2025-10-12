<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * User Model
 * 
 * This Eloquent model represents users in the production management system.
 * It extends Laravel's Authenticatable class (similar to a plain PHP class that handles authentication)
 * and includes relationships to other entities like companies, sites, tickets, and work logs.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Sanctum for API token authentication
 * - Spatie Permission for role-based access control
 * - Mass assignment protection with fillable attributes
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    /**
     * The attributes that are mass assignable.
     * 
     * In vanilla PHP, you'd manually check each field before saving to database.
     * Laravel's fillable property automatically handles this validation.
     */
    protected $fillable = [
        'username',
        'email',
        'full_name',
        'role_id',
        'company',
        'photo',
        'job_title',
        'phone',
        'date_of_birth',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     * 
     * Similar to not including sensitive data in JSON responses in vanilla PHP.
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship: User belongs to a Role
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the roles table and returns a role object.
     */
    public function role()
    {
        return $this->belongsTo(\Spatie\Permission\Models\Role::class);
    }

    /**
     * Relationship: User can be contact person for multiple companies
     * 
     * This is a one-to-many relationship. In vanilla PHP, you'd write a method
     * that queries the companies table where contact_person_id = this user's id.
     */
    public function companies()
    {
        return $this->hasMany(Company::class, 'contact_person_id');
    }

    /**
     * Relationship: User can be account manager for multiple sites
     * 
     * This is a one-to-many relationship.
     */
    public function managedSites()
    {
        return $this->hasMany(Site::class, 'account_manager_id');
    }

    /**
     * Relationship: User can be assigned to multiple tickets
     * 
     * This is a one-to-many relationship.
     */
    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_to_id');
    }

    /**
     * Relationship: User can have multiple ticket comments
     * 
     * This is a one-to-many relationship.
     */
    public function ticketComments()
    {
        return $this->hasMany(TicketComment::class);
    }

    /**
     * Relationship: User can have multiple work logs
     * 
     * This is a one-to-many relationship.
     */
    public function workLogs()
    {
        return $this->hasMany(WorkLog::class);
    }

    /**
     * Relationship: User can approve multiple work logs
     * 
     * This is a one-to-many relationship.
     */
    public function approvedWorkLogs()
    {
        return $this->hasMany(WorkLog::class, 'approved_by');
    }

    /**
     * Relationship: User can have multiple ticket attachments
     * 
     * This is a one-to-many relationship.
     */
    public function ticketAttachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    /**
     * Relationship: User can have multiple audit logs
     * 
     * This is a one-to-many relationship.
     */
    public function auditLogs()
    {
        return $this->hasMany(TicketAuditLog::class);
    }

    /**
     * Get user's full name or fallback to username
     * 
     * This is a simple accessor method. In vanilla PHP, you'd write a method
     * that returns the full_name if it exists, otherwise returns username.
     */
    public function getDisplayNameAttribute()
    {
        return $this->full_name ?: $this->username;
    }
}
