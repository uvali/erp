<?php

namespace Database\Factories;

use App\Models\Contribution;
use App\Models\ContributionType;
use App\Models\PaymentMethod;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContributionFactory extends Factory
{
    protected $model = Contribution::class;

    public function definition(): array
    {
        return [
            'sponsor_id' => Sponsor::factory(),
            'contract_id' => null,
            'contribution_type_id' => ContributionType::factory(),
            'payment_method_id' => PaymentMethod::factory(),
            'amount' => fake()->randomFloat(2, 100, 10000),
            'currency' => 'RON',
            'description' => fake()->optional()->sentence(),
            'contribution_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+3 months'),
            'status' => 'pending',
            'receipt_number' => fake()->optional()->numerify('REC-####'),
            'invoice_number' => fake()->optional()->numerify('INV-####'),
            'notes' => fake()->optional()->sentence(),
            'created_by' => User::factory(),
        ];
    }

    public function received(): static
    {
        return $this->state(['status' => 'received']);
    }

    public function cancelled(): static
    {
        return $this->state(['status' => 'cancelled']);
    }
}