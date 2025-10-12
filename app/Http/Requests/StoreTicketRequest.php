<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreTicketRequest
 * 
 * This FormRequest class handles validation for creating new tickets.
 * It's similar to a plain PHP class that would validate input data,
 * but Laravel provides built-in validation rules, error handling,
 * and automatic JSON responses for validation failures.
 * 
 * Key Laravel features used:
 * - FormRequest validation with custom rules
 * - Automatic error handling and JSON responses
 * - Authorization checks
 * - Custom validation messages
 */
class StoreTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * In vanilla PHP, you'd manually check user permissions.
     * Laravel's authorization system handles this automatically.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        // For now, allow all authenticated users to create tickets
        // In a real application, you'd check specific permissions
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * In vanilla PHP, you'd manually check each field and return errors.
     * Laravel's validation system handles this automatically with
     * built-in rules and custom error messages.
     * 
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'domain_id' => 'required|exists:sites,id',
            'subject' => 'required|string|max:255',
            'assigned_to_id' => 'nullable|exists:users,id',
            'status_id' => 'nullable|exists:ticket_statuses,id',
            'priority_id' => 'nullable|exists:ticket_priorities,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ];
    }

    /**
     * Get custom validation messages.
     * 
     * In vanilla PHP, you'd manually return error messages.
     * Laravel's validation system allows custom messages for each rule.
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'domain_id.required' => 'Please select a site for this ticket.',
            'domain_id.exists' => 'The selected site does not exist.',
            'subject.required' => 'Please provide a subject for the ticket.',
            'subject.max' => 'The subject cannot exceed 255 characters.',
            'assigned_to_id.exists' => 'The assigned user does not exist.',
            'status_id.exists' => 'The selected status does not exist.',
            'priority_id.exists' => 'The selected priority does not exist.',
            'tags.array' => 'Tags must be provided as an array.',
            'tags.*.exists' => 'One or more selected tags do not exist.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     * 
     * This allows you to customize how field names appear in error messages.
     * 
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'domain_id' => 'site',
            'assigned_to_id' => 'assigned user',
            'status_id' => 'status',
            'priority_id' => 'priority',
        ];
    }

    /**
     * Prepare the data for validation.
     * 
     * This method is called before validation rules are applied.
     * You can modify the data here if needed.
     * 
     * @return void
     */
    protected function prepareForValidation(): void
    {
        // Set default values if not provided
        if (!$this->has('status_id')) {
            $this->merge(['status_id' => 1]); // Default to 'New' status
        }
        
        if (!$this->has('priority_id')) {
            $this->merge(['priority_id' => 1]); // Default to 'Normal' priority
        }
    }
}