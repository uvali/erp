<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\TaskTimeEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskTimeEntryFactory extends Factory
{
    protected $model = TaskTimeEntry::class;

    public function definition(): array
    {
        $startedAt = fake()->dateTimeBetween('-1 month', '-1 hour');
        $endedAt = fake()->dateTimeBetween($startedAt, 'now');

        return [
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
            'description' => fake()->optional()->sentence(),
        ];
    }
}