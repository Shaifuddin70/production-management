<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * StoreUserRequest
 * 
 * This FormRequest class handles validation for creating new users.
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
class StoreUserRequest extends FormRequest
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
        // For now, allow all authenticated users to create users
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
            'username' => 'required|string|max:100|unique:users',
            'email' => 'required|string|email|max:150|unique:users',
            'password' => 'required|string|min:8',
            'full_name' => 'nullable|string|max:150',
            'role_id' => 'nullable|exists:roles,id',
            'company' => 'nullable|string|max:150',
            'photo' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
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
            'username.required' => 'Please provide a username.',
            'username.unique' => 'This username is already taken.',
            'username.max' => 'The username cannot exceed 100 characters.',
            'email.required' => 'Please provide an email address.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'email.max' => 'The email address cannot exceed 150 characters.',
            'password.required' => 'Please provide a password.',
            'password.min' => 'The password must be at least 8 characters long.',
            'full_name.max' => 'The full name cannot exceed 150 characters.',
            'role_id.exists' => 'The selected role does not exist.',
            'company.max' => 'The company name cannot exceed 150 characters.',
            'photo.max' => 'The photo path cannot exceed 255 characters.',
            'job_title.max' => 'The job title cannot exceed 100 characters.',
            'phone.max' => 'The phone number cannot exceed 20 characters.',
            'date_of_birth.before' => 'The date of birth must be in the past.',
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
            'role_id' => 'role',
            'full_name' => 'full name',
            'job_title' => 'job title',
            'date_of_birth' => 'date of birth',
        ];
    }
}