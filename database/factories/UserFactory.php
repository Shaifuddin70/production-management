<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * User Factory
 * 
 * This factory creates fake user data for testing. It's similar to a PHP class
 * that generates test data, but Laravel's factory system provides a more
 * structured and reusable approach.
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => $this->faker->unique()->userName(),
            'email' => $this->faker->unique()->safeEmail(),
            'full_name' => $this->faker->name(),
            'role_id' => 1, // Default to first role
            'company' => $this->faker->company(),
            'photo' => null,
            'job_title' => $this->faker->jobTitle(),
            'phone' => $this->faker->phoneNumber(),
            'date_of_birth' => $this->faker->date('Y-m-d', '2000-01-01'),
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Create a user with admin role
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => 1, // Admin role
            'job_title' => 'System Administrator',
        ]);
    }

    /**
     * Create a user with manager role
     */
    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => 2, // Manager role
            'job_title' => 'Project Manager',
        ]);
    }

    /**
     * Create a user with developer role
     */
    public function developer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => 3, // Developer role
            'job_title' => 'Software Developer',
        ]);
    }

    /**
     * Create a user with user role
     */
    public function user(): static
    {
        return $this->state(fn (array $attributes) => [
            'role_id' => 4, // User role
            'job_title' => 'End User',
        ]);
    }
}