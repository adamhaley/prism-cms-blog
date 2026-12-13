<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests\Models;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Blog\Database\Factories\PostFactory;
use PrismCms\Blog\Models\Post;
use PrismCms\Blog\Tests\TestCase;

#[CoversClass(Post::class)]
class PostTest extends TestCase
{
    #[Test]
    public function it_takes_a_unique_slug_from_its_title(): void
    {
        Post::factory()->create(['title' => 'Heat penetration']);

        $this->assertSame('heat-penetration-2', Post::factory()->create(['title' => 'Heat Penetration'])->slug);
    }

    #[Test]
    public function it_never_takes_the_feed_route_as_its_slug(): void
    {
        $this->assertSame('feed-2', Post::factory()->create(['title' => 'Feed'])->slug);
    }

    #[Test]
    public function only_posts_whose_date_has_come_are_published(): void
    {
        $published = Post::factory()->create();
        Post::factory()->draft()->create();
        Post::factory()->scheduled()->create();

        $this->assertSame([$published->id], Post::query()->published()->pluck('id')->all());
    }

    #[Test]
    public function it_knows_when_its_body_holds_an_equation(): void
    {
        $this->assertSame(
            [true, false],
            [Post::factory()->withEquation('F_0')->make()->hasEquations(), Post::factory()->make()->hasEquations()],
        );
    }

    #[Test]
    public function its_summary_falls_back_to_the_start_of_the_text(): void
    {
        $post = Post::factory()->make([
            'excerpt' => null,
            'body' => PostFactory::doc([PostFactory::paragraph('Heat penetration tests come first.')]),
        ]);

        $this->assertSame('Heat penetration tests come first.', $post->summary());
    }
}
