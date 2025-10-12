<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\WorkCategory;

/**
 * WorkCategorySeeder
 * 
 * This seeder creates work categories for the production management system.
 * It's similar to a plain PHP script that would insert data into the database,
 * but Laravel provides built-in features like database seeding,
 * model factories, and relationship management.
 * 
 * Key Laravel features used:
 * - Database seeding for initial data
 * - Model creation with relationships
 * - Data validation and consistency
 */
class WorkCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * In vanilla PHP, you'd manually insert data into the database.
     * Laravel's seeding system handles this automatically with
     * built-in methods and relationship management.
     * 
     * @return void
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Bug Fix', 'is_active' => true],
            ['name' => 'Feature Development', 'is_active' => true],
            ['name' => 'Performance', 'is_active' => true],
            ['name' => 'UI/UX', 'is_active' => true],
            ['name' => 'Security', 'is_active' => true],
            ['name' => 'Integration', 'is_active' => true],
            ['name' => 'Maintenance', 'is_active' => true],
            ['name' => 'Documentation', 'is_active' => true],
            ['name' => 'Testing', 'is_active' => true],
            ['name' => 'Meeting', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            WorkCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        $this->command->info('Work categories created successfully!');
    }
}