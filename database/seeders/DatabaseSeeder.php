<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * DatabaseSeeder
 * 
 * This seeder runs all the other seeders in the correct order.
 * It's similar to a plain PHP script that would run multiple scripts,
 * but Laravel provides built-in features like seeder chaining,
 * dependency management, and transaction handling.
 * 
 * Key Laravel features used:
 * - Seeder chaining for dependency management
 * - Transaction handling for data consistency
 * - Order management for proper data relationships
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * In vanilla PHP, you'd manually run multiple scripts in order.
     * Laravel's seeding system handles this automatically with
     * built-in methods and dependency management.
     * 
     * @return void
     */
    public function run(): void
    {
        // Run seeders in the correct order to maintain data relationships
        $this->call([
            RoleSeeder::class,
            TicketStatusSeeder::class,
            TicketPrioritySeeder::class,
            WorkCategorySeeder::class,
            TagSeeder::class,
            AdminUserSeeder::class,
            SampleDataSeeder::class,
        ]);
    }
}
