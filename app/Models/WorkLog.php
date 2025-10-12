<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * WorkLog Model
 * 
 * This Eloquent model represents work log entries for tracking time spent on tickets.
 * It's a core feature for time tracking and work logging in the production management system.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Soft deletes for data retention
 * - Enum casting for status
 * - Relationship definitions
 * - Accessor methods for computed attributes
 * - Query scopes for filtering
 */
class WorkLog extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'work_log';

    /**
     * The attributes that are mass assignable.
     * 
     * In vanilla PHP, you'd manually validate each field before saving.
     * Laravel's fillable property handles this automatically.
     */
    protected $fillable = [
        'ticket_id',
        'site_id',
        'user_id',
        'ticket_desc',
        'work_time_minutes',
        'work_date',
        'ticket_cat',
        'category_id',
        'comment',
        'is_deleted',
        'status',
        'approved_by',
        'approved_at',
        'hours_worked', // Virtual attribute for form handling
    ];

    /**
     * Get the attributes that should be cast.
     * 
     * Laravel automatically converts these fields to appropriate types.
     * In vanilla PHP, you'd manually cast dates, booleans, and enums.
     */
    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'is_deleted' => 'boolean',
            'approved_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['hours_worked'];

    /**
     * Relationship: WorkLog belongs to a Ticket
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the tickets table and returns a ticket object.
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Relationship: WorkLog belongs to a Site
     * 
     * This is a many-to-one relationship.
     */
    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    /**
     * Relationship: WorkLog belongs to a User (who did the work)
     * 
     * This is a many-to-one relationship.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: WorkLog belongs to a WorkCategory
     * 
     * This is a many-to-one relationship.
     */
    public function category()
    {
        return $this->belongsTo(WorkCategory::class);
    }

    /**
     * Relationship: WorkLog belongs to a User (who approved it)
     * 
     * This is a many-to-one relationship.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the work time in hours
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that converts minutes to hours and returns the result.
     */
    public function getWorkTimeHoursAttribute()
    {
        return round($this->work_time_minutes / 60, 2);
    }

    /**
     * Get the work time formatted as hours and minutes
     * 
     * This is an accessor method for display purposes.
     */
    public function getFormattedWorkTimeAttribute()
    {
        $hours = floor($this->work_time_minutes / 60);
        $minutes = $this->work_time_minutes % 60;
        
        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }
        
        return $minutes . 'm';
    }

    /**
     * Get the status display name
     * 
     * This is an accessor method for human-readable status.
     */
    public function getStatusDisplayAttribute()
    {
        return ucfirst($this->status);
    }

    /**
     * Scope: Get work logs by status
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE status = $status to your SQL query.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Get work logs by user
     * 
     * This is a query scope for filtering by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Get work logs by date range
     * 
     * This is a query scope for filtering by date range.
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('work_date', [$startDate, $endDate]);
    }

    /**
     * Scope: Get approved work logs
     * 
     * This is a query scope for filtering approved work logs.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: Get pending work logs
     * 
     * This is a query scope for filtering pending work logs.
     */
    public function scopePending($query)
    {
        return $query->whereIn('status', ['draft', 'submitted']);
    }

    /**
     * Get hours worked (accessor for work_time_minutes)
     * 
     * This accessor converts work_time_minutes to hours for display.
     */
    public function getHoursWorkedAttribute()
    {
        return $this->work_time_minutes / 60;
    }

    /**
     * Set hours worked (mutator for work_time_minutes)
     * 
     * This mutator converts hours to minutes for storage.
     */
    public function setHoursWorkedAttribute($value)
    {
        $this->attributes['work_time_minutes'] = $value * 60;
    }

    /**
     * Get total work time for a user in a date range
     * 
     * This method calculates total time for reporting.
     * In vanilla PHP, you'd write a method that sums work_time_minutes
     * from the work_log table for the specified criteria.
     */
    public static function getTotalTimeForUser($userId, $startDate = null, $endDate = null)
    {
        $query = static::where('user_id', $userId)
                      ->where('status', 'approved')
                      ->where('is_deleted', false);
        
        if ($startDate && $endDate) {
            $query->whereBetween('work_date', [$startDate, $endDate]);
        }
        
        return $query->sum('work_time_minutes');
    }
}