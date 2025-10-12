<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Admin User Seeder
 * 
 * This seeder creates an admin user for testing the application.
 * It's useful for initial setup and testing purposes.
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'full_name' => 'System Administrator',
            'role_id' => 1, // Admin role
            'company' => 'Production Management Inc.',
            'job_title' => 'System Administrator',
            'phone' => '+1-555-0123',
            'email_verified_at' => now(),
        ]);

        // Create manager user
        User::create([
            'username' => 'manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('password123'),
            'full_name' => 'Project Manager',
            'role_id' => 2, // Manager role
            'company' => 'Production Management Inc.',
            'job_title' => 'Project Manager',
            'phone' => '+1-555-0124',
            'email_verified_at' => now(),
        ]);

        // Create developer user
        User::create([
            'username' => 'developer',
            'email' => 'developer@example.com',
            'password' => Hash::make('password123'),
            'full_name' => 'Software Developer',
            'role_id' => 3, // Developer role
            'company' => 'Production Management Inc.',
            'job_title' => 'Software Developer',
            'phone' => '+1-555-0125',
            'email_verified_at' => now(),
        ]);
    }
}
