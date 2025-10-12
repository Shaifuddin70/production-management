<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * TicketResource
 * 
 * This API Resource class transforms ticket data for API responses.
 * It's similar to a plain PHP class that would format data for JSON output,
 * but Laravel provides built-in features like conditional fields,
 * relationship loading, and consistent response formatting.
 * 
 * Key Laravel features used:
 * - API Resources for data transformation
 * - Conditional field inclusion
 * - Relationship loading
 * - Consistent response formatting
 */
class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * 
     * In vanilla PHP, you'd manually format each field and handle relationships.
     * Laravel's API Resources handle this automatically with
     * built-in methods and conditional field inclusion.
     * 
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'status' => [
                'id' => $this->status_id,
                'name' => $this->status_name,
            ],
            'priority' => [
                'id' => $this->priority_id,
                'name' => $this->priority_name,
            ],
            'assigned_to' => $this->when($this->assignedTo, [
                'id' => $this->assignedTo?->id,
                'name' => $this->assignedTo?->display_name,
                'username' => $this->assignedTo?->username,
                'email' => $this->assignedTo?->email,
            ]),
            'site' => $this->when($this->site, [
                'id' => $this->site?->id,
                'domain' => $this->site?->domain,
                'company' => $this->site?->company?->company_name,
            ]),
            'tags' => $this->when($this->relationLoaded('tags'), function () {
                return $this->tags->map(function ($tag) {
                    return [
                        'id' => $tag->id,
                        'name' => $tag->name,
                    ];
                });
            }),
            'comments_count' => $this->when($this->relationLoaded('comments'), function () {
                return $this->comments->count();
            }),
            'attachments_count' => $this->when($this->relationLoaded('attachments'), function () {
                return $this->attachments->count();
            }),
            'work_logs_count' => $this->when($this->relationLoaded('workLogs'), function () {
                return $this->workLogs->count();
            }),
            'total_time_spent' => $this->when($this->relationLoaded('workLogs'), function () {
                return [
                    'minutes' => $this->total_time_spent,
                    'hours' => $this->total_time_spent_hours,
                ];
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     * 
     * This method allows you to add extra data to the response.
     * In vanilla PHP, you'd manually add these fields to your array.
     * 
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'version' => '1.0',
                'timestamp' => now()->toISOString(),
            ],
        ];
    }
}