<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(8),
            'description' => fake()->paragraph(),
            'image' => null,
            'primary_text' => 'Selengkapnya',
            'primary_url' => '/',
            'secondary_text' => null,
            'secondary_url' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
