<?php

namespace Database\Factories;

use App\Models\ContributionType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ContributionTypeFactory extends Factory
{
    protected $model = ContributionType::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'category' => 'financial',
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }

    public function sponsorizare(): static
    {
        return $this->state([
            'name' => 'Sponsorizare',
            'slug' => 'sponsorizare',
            'category' => 'financial',
        ]);
    }

    public function donatie(): static
    {
        return $this->state([
            'name' => 'Donație',
            'slug' => 'donatie',
            'category' => 'financial',
        ]);
    }

    public function nonFinancial(): static
    {
        return $this->state(['category' => 'non_financial']);
    }
}