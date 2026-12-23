<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => 'Mahasiswa',
            'quote' => fake()->sentence(12),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
