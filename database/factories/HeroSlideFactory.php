<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'badge' => fake()->words(2, true),
            'title' => fake()->sentence(8),
            'description' => fake()->paragraph(3),
            'image' => 'images/hero-campus-main.svg',
            'primary_label' => 'Selengkapnya',
            'primary_url' => '/program-studi',
            'secondary_label' => 'Berita Kampus',
            'secondary_url' => '/berita',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
