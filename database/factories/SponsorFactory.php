<?php

namespace Database\Factories;

use App\Models\Sponsor;
use App\Models\SupporterType;
use Illuminate\Database\Eloquent\Factories\Factory;

class SponsorFactory extends Factory
{
    protected $model = Sponsor::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company_name' => fake()->company(),
            'supporter_type_id' => SupporterType::factory(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'address' => fake()->address(),
            'fiscal_code' => 'RO' . fake()->numerify('########'),
            'registration_number' => 'J' . fake()->numerify('##/####/####'),
            'notes' => fake()->optional()->sentence(),
            'partnership_start' => fake()->dateTimeBetween('-2 years', '-1 month'),
            'partnership_end' => fake()->optional()->dateTimeBetween('+1 month', '+2 years'),
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }
}