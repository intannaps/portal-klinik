<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = 'Halaman '.fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($title),
            'title' => $title,
            'content' => fake()->paragraph(),
            'meta' => [],
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
