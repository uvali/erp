<?php

namespace Database\Factories;

use App\Models\SupporterType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SupporterTypeFactory extends Factory
{
    protected $model = SupporterType::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'priority' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}