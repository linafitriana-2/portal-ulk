<?php

namespace Database\Factories;

use App\Models\CampusEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CampusEvent>
 */
class CampusEventFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'start_date' => fake()->dateTimeBetween('now', '+6 months')->format('Y-m-d'),
            'time' => '09.00 – 15.00 WIB',
            'location' => 'Auditorium Utama Khatulistiwa',
            'organizer' => fake()->randomElement([
                'Fakultas Teknik & Sains',
                'Direktorat Kemahasiswaan',
                'Fakultas Ekonomi & Bisnis',
            ]),
            'poster' => 'images/event-symposium.svg',
            'excerpt' => fake()->sentence(14),
            'description' => fake()->paragraph()."\n\n".fake()->paragraph(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
