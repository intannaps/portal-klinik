<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SiteLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'label' => 'Tautan '.fake()->unique()->words(2, true),
            'url' => 'https://example.com',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
