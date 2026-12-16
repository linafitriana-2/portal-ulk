<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'group_name' => 'sistem-informasi',
            'label' => fake()->words(3, true),
            'url' => fake()->url(),
            'icon' => null,
            'is_external' => true,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function internal(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_external' => false,
            'url' => '/berita',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
