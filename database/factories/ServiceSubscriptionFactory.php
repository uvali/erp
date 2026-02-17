<?php

namespace Database\Factories;

use App\Models\Platform;
use App\Models\Service;
use App\Models\ServiceSubscription;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceSubscriptionFactory extends Factory
{
    protected $model = ServiceSubscription::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-1 year', 'now');

        return [
            'service_id' => Service::factory(),
            'platform_id' => Platform::factory(),
            'name' => fake()->words(3, true),
            'provider' => fake()->company(),
            'description' => fake()->optional()->sentence(),
            'cost' => fake()->randomFloat(2, 10, 500),
            'currency' => 'RON',
            'billing_cycle' => fake()->randomElement(['monthly', 'quarterly', 'yearly']),
            'start_date' => $startDate,
            'end_date' => fake()->optional()->dateTimeBetween($startDate, '+2 years'),
            'next_billing_date' => fake()->optional()->dateTimeBetween('now', '+3 months'),
            'auto_renew' => true,
            'status' => 'active',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function monthly(float $cost = 100): static
    {
        return $this->state([
            'billing_cycle' => 'monthly',
            'cost' => $cost,
        ]);
    }

    public function quarterly(float $cost = 300): static
    {
        return $this->state([
            'billing_cycle' => 'quarterly',
            'cost' => $cost,
        ]);
    }

    public function yearly(float $cost = 1200): static
    {
        return $this->state([
            'billing_cycle' => 'yearly',
            'cost' => $cost,
        ]);
    }

    public function oneTime(float $cost = 500): static
    {
        return $this->state([
            'billing_cycle' => 'one_time',
            'cost' => $cost,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(['status' => 'cancelled']);
    }

    public function expiringSoon(): static
    {
        return $this->state([
            'status' => 'active',
            'end_date' => now()->addDays(15),
        ]);
    }

    public function expired(): static
    {
        return $this->state([
            'status' => 'expired',
            'end_date' => now()->subDay(),
        ]);
    }
}