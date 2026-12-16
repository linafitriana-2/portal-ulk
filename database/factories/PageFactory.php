<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'title' => $title,
            'subtitle' => fake()->words(2, true),
            'meta_description' => fake()->sentence(12),
            'content' => [
                'paragraphs' => [fake()->paragraph(), fake()->paragraph()],
            ],
            'image' => null,
            'is_published' => true,
        ];
    }
}
