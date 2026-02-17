<?php

namespace Database\Factories;

use App\Models\SponsorContact;
use App\Models\Sponsor;
use Illuminate\Database\Eloquent\Factories\Factory;

class SponsorContactFactory extends Factory
{
    protected $model = SponsorContact::class;

    public function definition(): array
    {
        return [
            'sponsor_id' => Sponsor::factory(),
            'name' => fake()->name(),
            'position' => fake()->jobTitle(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'is_primary' => false,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function primary(): static
    {
        return $this->state(['is_primary' => true]);
    }
}