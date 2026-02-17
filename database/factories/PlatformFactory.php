<?php

namespace Database\Factories;

use App\Models\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PlatformFactory extends Factory
{
    protected $model = Platform::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'type' => fake()->randomElement(['website', 'social_media', 'application', 'other']),
            'url' => fake()->optional()->url(),
            'description' => fake()->optional()->sentence(),
            'status' => 'active',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }

    public function maintenance(): static
    {
        return $this->state(['status' => 'maintenance']);
    }

    public function website(): static
    {
        return $this->state(['type' => 'website']);
    }

    public function socialMedia(): static
    {
        return $this->state(['type' => 'social_media']);
    }
}