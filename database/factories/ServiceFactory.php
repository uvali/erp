<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => fake()->optional()->paragraph(),
            'type' => fake()->randomElement(['internal', 'external', 'both']),
            'status' => 'active',
            'cost' => fake()->optional()->randomFloat(2, 50, 5000),
            'currency' => 'RON',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }

    public function planned(): static
    {
        return $this->state(['status' => 'planned']);
    }

    public function internal(): static
    {
        return $this->state(['type' => 'internal']);
    }

    public function external(): static
    {
        return $this->state(['type' => 'external']);
    }
}