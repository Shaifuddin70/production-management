<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TicketStatus;

/**
 * TicketStatusSeeder
 * 
 * This seeder creates ticket statuses for the production management system.
 * It's similar to a plain PHP script that would insert data into the database,
 * but Laravel provides built-in features like database seeding,
 * model factories, and relationship management.
 * 
 * Key Laravel features used:
 * - Database seeding for initial data
 * - Model creation with relationships
 * - Data validation and consistency
 */
class TicketStatusSeeder extends Seeder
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
        $statuses = [
            ['id' => 1, 'name' => 'New'],
            ['id' => 2, 'name' => 'Assigned'],
            ['id' => 3, 'name' => 'In-progress'],
            ['id' => 4, 'name' => 'Pending Review'],
            ['id' => 5, 'name' => 'Client\'s Feedback Needed'],
            ['id' => 6, 'name' => 'Closed'],
        ];

        foreach ($statuses as $status) {
            TicketStatus::firstOrCreate(
                ['id' => $status['id']],
                ['name' => $status['name']]
            );
        }

        $this->command->info('Ticket statuses created successfully!');
    }
}