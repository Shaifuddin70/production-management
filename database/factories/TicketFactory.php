<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\User;
use App\Models\TicketStatus;
use App\Models\TicketPriority;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Ticket Factory
 * 
 * This factory creates fake ticket data for testing. It demonstrates
 * Laravel's factory system for generating related model data.
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'domain_id' => Site::factory(),
            'subject' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(3),
            'assigned_to_id' => User::factory(),
            'status_id' => TicketStatus::factory(),
            'priority_id' => TicketPriority::factory(),
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * Create a ticket with open status
     */
    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_id' => 1, // Open status
        ]);
    }

    /**
     * Create a ticket with in progress status
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_id' => 2, // In Progress status
        ]);
    }

    /**
     * Create a ticket with resolved status
     */
    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_id' => 3, // Resolved status
        ]);
    }

    /**
     * Create a ticket with closed status
     */
    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status_id' => 4, // Closed status
        ]);
    }

    /**
     * Create a ticket with high priority
     */
    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority_id' => 1, // High priority
        ]);
    }

    /**
     * Create a ticket with medium priority
     */
    public function mediumPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority_id' => 2, // Medium priority
        ]);
    }

    /**
     * Create a ticket with low priority
     */
    public function lowPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority_id' => 3, // Low priority
        ]);
    }

    /**
     * Create a ticket with critical priority
     */
    public function criticalPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority_id' => 4, // Critical priority
        ]);
    }
}
