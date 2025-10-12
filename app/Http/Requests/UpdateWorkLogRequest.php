<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * UpdateWorkLogRequest
 * 
 * This FormRequest class handles validation for updating existing work logs.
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
class UpdateWorkLogRequest extends FormRequest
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
        // For now, allow all authenticated users to update work logs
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
            'ticket_desc' => 'sometimes|string',
            'work_time_minutes' => 'sometimes|integer|min:1|max:1440', // Max 24 hours
            'work_date' => 'sometimes|date|before_or_equal:today',
            'ticket_cat' => 'sometimes|string|max:100',
            'category_id' => 'nullable|exists:work_categories,id',
            'comment' => 'nullable|string',
            'status' => 'sometimes|in:draft,submitted,approved,rejected',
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
            'work_time_minutes.min' => 'Work time must be at least 1 minute.',
            'work_time_minutes.max' => 'Work time cannot exceed 24 hours (1440 minutes).',
            'work_date.before_or_equal' => 'Work date cannot be in the future.',
            'ticket_cat.max' => 'The category name cannot exceed 100 characters.',
            'category_id.exists' => 'The selected work category does not exist.',
            'status.in' => 'The status must be one of: draft, submitted, approved, rejected.',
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
            'ticket_desc' => 'work description',
            'work_time_minutes' => 'work time',
            'work_date' => 'work date',
            'ticket_cat' => 'work category',
            'category_id' => 'work category',
        ];
    }
}