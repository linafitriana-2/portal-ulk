<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->jobTitle();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'faculty' => fake()->randomElement([
                'Teknik & Sains',
                'Ekonomi & Bisnis',
                'Hukum & Sosial',
                'Ilmu Kesehatan',
            ]),
            'degree' => fake()->randomElement(['S1', 'S2']),
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali']),
            'description' => fake()->sentence(14),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
