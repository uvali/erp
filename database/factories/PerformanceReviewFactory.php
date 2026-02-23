<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\PerformanceReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PerformanceReviewFactory extends Factory
{
    protected $model = PerformanceReview::class;

    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'reviewer_id' => User::factory(),
            'period' => fake()->randomElement(['Q1 2025', 'Q2 2025', 'Q3 2025', 'Q4 2025', 'An 2025']),
            'review_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'rating' => fake()->optional()->numberBetween(1, 5),
            'strengths' => fake()->optional()->sentence(),
            'areas_for_improvement' => fake()->optional()->sentence(),
            'goals' => fake()->optional()->sentence(),
            'comments' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['draft', 'acknowledged']),
        ];
    }
}