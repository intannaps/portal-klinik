<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PracticeSiteFactory extends Factory
{
    public function definition(): array
    {
        $name = 'RS Fiktif '.fake()->unique()->city().fake()->numberBetween(100, 999);

        return [
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 9999),
            'name' => $name,
            'type' => 'TIPE B',
            'category' => 'RS Umum',
            'city' => fake()->city(),
            'address' => fake()->address(),
            'description' => fake()->paragraph(),
            'units' => [fake()->words(2, true), fake()->words(2, true)],
            'quota' => fake()->numberBetween(10, 50),
            'status' => 'Aktif',
            'mou_until' => now()->addYears(2)->toDateString(),
            'image' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function forProgram(StudyProgram $program): static
    {
        return $this->afterCreating(function ($site) use ($program) {
            $site->studyPrograms()->syncWithoutDetaching([$program->id]);
        });
    }
}
