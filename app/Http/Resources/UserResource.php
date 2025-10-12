<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * UserResource
 * 
 * This API Resource class transforms user data for API responses.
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
class UserResource extends JsonResource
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
            'username' => $this->username,
            'email' => $this->email,
            'full_name' => $this->full_name,
            'display_name' => $this->display_name,
            'company' => $this->company,
            'job_title' => $this->job_title,
            'phone' => $this->phone,
            'date_of_birth' => $this->date_of_birth?->toDateString(),
            'photo' => $this->photo,
            'role' => $this->when($this->relationLoaded('role'), function () {
                return [
                    'id' => $this->role?->id,
                    'name' => $this->role?->name,
                ];
            }),
            'companies' => $this->when($this->relationLoaded('companies'), function () {
                return $this->companies->map(function ($company) {
                    return [
                        'id' => $company->id,
                        'name' => $company->company_name,
                        'email' => $company->email,
                    ];
                });
            }),
            'managed_sites' => $this->when($this->relationLoaded('managedSites'), function () {
                return $this->managedSites->map(function ($site) {
                    return [
                        'id' => $site->id,
                        'domain' => $site->domain,
                        'company' => $site->company?->company_name,
                    ];
                });
            }),
            'assigned_tickets_count' => $this->when($this->relationLoaded('assignedTickets'), function () {
                return $this->assignedTickets->count();
            }),
            'work_logs_count' => $this->when($this->relationLoaded('workLogs'), function () {
                return $this->workLogs->count();
            }),
            'total_work_time' => $this->when($this->relationLoaded('workLogs'), function () {
                $totalMinutes = $this->workLogs->sum('work_time_minutes');
                return [
                    'minutes' => $totalMinutes,
                    'hours' => round($totalMinutes / 60, 2),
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