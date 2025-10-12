<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * WorkLogResource
 * 
 * This API Resource class transforms work log data for API responses.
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
class WorkLogResource extends JsonResource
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
            'ticket_desc' => $this->ticket_desc,
            'work_time' => [
                'minutes' => $this->work_time_minutes,
                'hours' => $this->work_time_hours,
                'formatted' => $this->formatted_work_time,
            ],
            'work_date' => $this->work_date?->toDateString(),
            'ticket_cat' => $this->ticket_cat,
            'comment' => $this->comment,
            'status' => [
                'value' => $this->status,
                'display' => $this->status_display,
            ],
            'ticket' => $this->when($this->relationLoaded('ticket'), function () {
                return [
                    'id' => $this->ticket?->id,
                    'subject' => $this->ticket?->subject,
                    'status' => $this->ticket?->status_name,
                ];
            }),
            'site' => $this->when($this->relationLoaded('site'), function () {
                return [
                    'id' => $this->site?->id,
                    'domain' => $this->site?->domain,
                    'company' => $this->site?->company?->company_name,
                ];
            }),
            'user' => $this->when($this->relationLoaded('user'), function () {
                return [
                    'id' => $this->user?->id,
                    'name' => $this->user?->display_name,
                    'username' => $this->user?->username,
                    'email' => $this->user?->email,
                ];
            }),
            'category' => $this->when($this->relationLoaded('category'), function () {
                return [
                    'id' => $this->category?->id,
                    'name' => $this->category?->name,
                ];
            }),
            'approver' => $this->when($this->relationLoaded('approver'), function () {
                return [
                    'id' => $this->approver?->id,
                    'name' => $this->approver?->display_name,
                    'username' => $this->approver?->username,
                ];
            }),
            'approved_at' => $this->approved_at?->toISOString(),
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