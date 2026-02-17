<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'sponsor_id' => Sponsor::factory(),
            'contract_number' => 'CTR-' . date('Y') . '-' . fake()->unique()->numerify('####'),
            'title' => 'Contract ' . fake()->words(3, true),
            'type' => fake()->randomElement(['sponsorship', 'donation']),
            'total_value' => fake()->randomFloat(2, 1000, 50000),
            'currency' => 'RON',
            'start_date' => $startDate,
            'end_date' => fake()->dateTimeBetween($startDate, '+2 years'),
            'payment_schedule' => fake()->randomElement(['one_time', 'monthly', 'quarterly', 'yearly']),
            'installments' => fake()->optional()->numberBetween(1, 12),
            'status' => 'active',
            'description' => fake()->optional()->paragraph(),
            'created_by' => User::factory(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => 'draft']);
    }

    public function completed(): static
    {
        return $this->state(['status' => 'completed']);
    }

    public function expired(): static
    {
        return $this->state([
            'status' => 'active',
            'end_date' => now()->subDay(),
        ]);
    }

    public function sponsorship(): static
    {
        return $this->state(['type' => 'sponsorship']);
    }

    public function donation(): static
    {
        return $this->state(['type' => 'donation']);
    }
}