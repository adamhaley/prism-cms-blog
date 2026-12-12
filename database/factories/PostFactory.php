<?php

declare(strict_types=1);

namespace PrismCms\Blog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use PrismCms\Blog\Models\Post;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(4),
            'excerpt' => fake()->sentence(12),
            'body' => self::doc([self::paragraph(fake()->paragraph())]),
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(['published_at' => now()->addWeek()]);
    }

    /** A body with a paragraph and an Equation block holding this LaTeX. */
    public function withEquation(string $latex): static
    {
        return $this->state(['body' => self::doc([
            self::paragraph('The lethality is:'),
            ['type' => 'customBlock', 'attrs' => ['id' => 'equation', 'config' => ['latex' => $latex]]],
        ])]);
    }

    /**
     * @param  list<array<string, mixed>>  $content
     * @return array<string, mixed>
     */
    public static function doc(array $content): array
    {
        return ['type' => 'doc', 'content' => $content];
    }

    /** @return array<string, mixed> */
    public static function paragraph(string $text): array
    {
        return ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => $text]]];
    }
}
