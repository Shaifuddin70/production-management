<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

/**
 * TagSeeder
 * 
 * This seeder creates tags for the production management system.
 * It's similar to a plain PHP script that would insert data into the database,
 * but Laravel provides built-in features like database seeding,
 * model factories, and relationship management.
 * 
 * Key Laravel features used:
 * - Database seeding for initial data
 * - Model creation with relationships
 * - Data validation and consistency
 */
class TagSeeder extends Seeder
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
        $tags = [
            'Bug',
            'High Priority',
            'Security',
            'Client Request',
            'Feature',
            'Enhancement',
            'Critical',
            'Low Priority',
            'Documentation',
            'Testing',
            'Performance',
            'UI/UX',
            'Integration',
            'Maintenance',
            'Emergency',
        ];

        foreach ($tags as $tagName) {
            Tag::firstOrCreate(['name' => $tagName]);
        }

        $this->command->info('Tags created successfully!');
    }
}