<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'title' => $title,
            'type' => 'berita',
            'category' => 'Berita Kampus',
            'excerpt' => fake()->sentence(12),
            'content' => [fake()->paragraph(), fake()->paragraph()],
            'author_id' => User::factory(),
            'status' => 'published',
            'published_at' => now()->subDay(),
            'image' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => 'published', 'published_at' => now()->subDay()]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => 'draft', 'published_at' => null]);
    }

    public function announcement(): static
    {
        return $this->state(fn () => ['type' => 'pengumuman', 'category' => 'Pengumuman Resmi']);
    }
}
