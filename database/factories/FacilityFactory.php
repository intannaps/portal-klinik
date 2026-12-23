<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Fasilitas '.fake()->unique()->words(2, true),
            'meta' => fake()->words(2, true),
            'description' => fake()->paragraph(),
            'icon' => 'science',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
