<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * TicketAttachment Model
 * 
 * This Eloquent model represents file attachments on tickets.
 * Allows users to attach files (screenshots, documents, etc.) to tickets.
 * 
 * Key Laravel features used:
 * - Eloquent ORM for database interactions
 * - Relationship definitions
 * - Accessor methods for file handling
 * - Query scopes for filtering
 */
class TicketAttachment extends Model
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
        'file_path',
        'file_name',
        'file_type',
        'uploaded_at',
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
            'uploaded_at' => 'datetime',
        ];
    }

    /**
     * Relationship: Attachment belongs to a Ticket
     * 
     * This is a many-to-one relationship. In vanilla PHP, you'd write a method
     * that queries the tickets table and returns a ticket object.
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Relationship: Attachment belongs to a User (who uploaded it)
     * 
     * This is a many-to-one relationship.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the file size in human-readable format
     * 
     * This is an accessor method. In vanilla PHP, you'd write a method
     * that gets the file size and formats it appropriately.
     */
    public function getFileSizeAttribute()
    {
        if (file_exists(storage_path('app/' . $this->file_path))) {
            $bytes = filesize(storage_path('app/' . $this->file_path));
            $units = ['B', 'KB', 'MB', 'GB'];
            
            for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
                $bytes /= 1024;
            }
            
            return round($bytes, 2) . ' ' . $units[$i];
        }
        
        return 'Unknown';
    }

    /**
     * Get the file URL for download
     * 
     * This is an accessor method for generating download URLs.
     */
    public function getDownloadUrlAttribute()
    {
        return route('attachments.download', $this->id);
    }

    /**
     * Get the file extension
     * 
     * This is an accessor method for getting file extension.
     */
    public function getFileExtensionAttribute()
    {
        return pathinfo($this->file_name, PATHINFO_EXTENSION);
    }

    /**
     * Scope: Get attachments for a specific ticket
     * 
     * This is a query scope. In vanilla PHP, you'd write a method
     * that adds WHERE ticket_id = $ticketId to your SQL query.
     */
    public function scopeForTicket($query, $ticketId)
    {
        return $query->where('ticket_id', $ticketId);
    }

    /**
     * Scope: Get attachments by a specific user
     * 
     * This is a query scope for filtering by user.
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope: Get attachments by file type
     * 
     * This is a query scope for filtering by file type.
     */
    public function scopeByFileType($query, $fileType)
    {
        return $query->where('file_type', $fileType);
    }
}