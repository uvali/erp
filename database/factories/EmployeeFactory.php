<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'type' => fake()->randomElement(['employee', 'volunteer', 'contractor']),
            'position' => fake()->jobTitle(),
            'hire_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'salary' => fake()->randomFloat(2, 2000, 10000),
            'currency' => 'RON',
            'contract_type' => fake()->randomElement(['full_time', 'part_time', 'volunteer', 'project']),
            'hours_per_week' => fake()->numberBetween(10, 40),
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }
}