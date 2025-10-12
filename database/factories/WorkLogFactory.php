<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\Site;
use App\Models\User;
use App\Models\WorkCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Work Log Factory
 * 
 * This factory creates fake work log data for testing. It demonstrates
 * Laravel's factory system for generating related model data with
 * realistic business logic constraints.
 */
class WorkLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'site_id' => Site::factory(),
            'user_id' => User::factory(),
            'work_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'hours_worked' => $this->faker->randomFloat(1, 0.5, 8.0),
            'description' => $this->faker->paragraph(2),
            'category_id' => WorkCategory::factory(),
            'is_billable' => $this->faker->boolean(70), // 70% chance of being billable
            'is_approved' => false,
            'is_rejected' => false,
            'approved_by' => null,
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }

    /**
     * Create an approved work log
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_approved' => true,
            'is_rejected' => false,
            'approved_by' => User::factory(),
        ]);
    }

    /**
     * Create a rejected work log
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_approved' => false,
            'is_rejected' => true,
            'approved_by' => User::factory(),
        ]);
    }

    /**
     * Create a pending work log
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_approved' => false,
            'is_rejected' => false,
            'approved_by' => null,
        ]);
    }

    /**
     * Create a billable work log
     */
    public function billable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_billable' => true,
        ]);
    }

    /**
     * Create a non-billable work log
     */
    public function nonBillable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_billable' => false,
        ]);
    }

    /**
     * Create a work log with specific hours
     */
    public function withHours(float $hours): static
    {
        return $this->state(fn (array $attributes) => [
            'hours_worked' => $hours,
        ]);
    }

    /**
     * Create a work log for a specific date
     */
    public function forDate(string $date): static
    {
        return $this->state(fn (array $attributes) => [
            'work_date' => $date,
        ]);
    }
}
