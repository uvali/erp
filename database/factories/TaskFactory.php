<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'created_by' => User::factory(),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'status' => fake()->randomElement(['todo', 'in_progress', 'review', 'completed']),
            'start_date' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+1 month'),
            'estimated_hours' => fake()->optional()->numberBetween(1, 40),
        ];
    }
}