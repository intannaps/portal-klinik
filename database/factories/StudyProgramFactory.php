<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Program Studi Fiktif '.fake()->unique()->numberBetween(1, 9999);

        return [
            'slug' => Str::slug($name),
            'name' => $name,
            'short_name' => fake()->words(2, true),
            'code' => 'PRODI-'.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->paragraph(),
            'competencies' => [fake()->words(2, true), fake()->words(2, true)],
            'careers' => [fake()->words(2, true)],
            'icon' => 'school',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
