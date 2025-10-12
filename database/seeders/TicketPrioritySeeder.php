<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TicketPriority;

/**
 * TicketPrioritySeeder
 * 
 * This seeder creates ticket priorities for the production management system.
 * It's similar to a plain PHP script that would insert data into the database,
 * but Laravel provides built-in features like database seeding,
 * model factories, and relationship management.
 * 
 * Key Laravel features used:
 * - Database seeding for initial data
 * - Model creation with relationships
 * - Data validation and consistency
 */
class TicketPrioritySeeder extends Seeder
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
        $priorities = [
            ['id' => 1, 'name' => 'Normal'],
            ['id' => 2, 'name' => 'High'],
            ['id' => 3, 'name' => 'Urgent/Show-stopper'],
            ['id' => 4, 'name' => 'Time-sensitive'],
        ];

        foreach ($priorities as $priority) {
            TicketPriority::firstOrCreate(
                ['id' => $priority['id']],
                ['name' => $priority['name']]
            );
        }

        $this->command->info('Ticket priorities created successfully!');
    }
}