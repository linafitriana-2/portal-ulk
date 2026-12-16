<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'user_id' => User::factory(),
            'type' => Post::TYPE_NEWS,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('###'),
            'category' => fake()->randomElement(Post::CATEGORIES),
            'badge' => null,
            'variant' => null,
            'author' => fake()->name(),
            'excerpt' => fake()->sentence(16),
            'content' => fake()->paragraph()."\n\n".fake()->paragraph(),
            'image' => 'images/news-graduation.svg',
            'published_at' => now(),
            'is_published' => true,
        ];
    }

    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_ANNOUNCEMENT,
            'category' => null,
            'badge' => 'Penting',
            'variant' => 'gold',
            'image' => null,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
