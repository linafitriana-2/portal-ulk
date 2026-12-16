<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'quote' => fake()->paragraph(3),
            'name' => $name,
            'meta' => fake()->jobTitle().' · '.fake()->company(),
            'initials' => Str::upper(Str::substr(fake()->firstName(), 0, 1).Str::substr(fake()->lastName(), 0, 1)),
            'photo' => null,
            'accent' => fake()->randomElement(['primary', 'gold']),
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
