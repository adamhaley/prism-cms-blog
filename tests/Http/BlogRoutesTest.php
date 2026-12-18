<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests\Http;

use Illuminate\Support\Facades\View;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Blog\BlogPage;
use PrismCms\Blog\Http\Controllers\FeedController;
use PrismCms\Blog\Http\Controllers\PostIndexController;
use PrismCms\Blog\Http\Controllers\ShowPostController;
use PrismCms\Blog\Models\Post;
use PrismCms\Blog\PrismBlogServiceProvider;
use PrismCms\Blog\Tests\TestCase;
use PrismCms\Models\Page;

#[CoversClass(PostIndexController::class)]
#[CoversClass(ShowPostController::class)]
#[CoversClass(FeedController::class)]
#[CoversClass(BlogPage::class)]
#[CoversClass(PrismBlogServiceProvider::class)]
class BlogRoutesTest extends TestCase
{
    #[Test]
    public function the_index_lists_only_published_posts(): void
    {
        $published = Post::factory()->create(['title' => 'Published post']);
        Post::factory()->draft()->create(['title' => 'Draft post']);

        $this->get('/insights')->assertOk()->assertSee($published->title)->assertDontSee('Draft post');
    }

    #[Test]
    public function the_index_takes_its_title_and_intro_from_the_page_at_its_path(): void
    {
        Page::factory()->create(['title' => 'Insights', 'slug' => 'insights', 'template' => 'standard', 'hero_heading' => 'Notes from the plant floor']);

        $this->get('/insights')->assertSee('Notes from the plant floor');
    }

    #[Test]
    public function the_index_draws_its_page_with_the_sites_hero(): void
    {
        $views = sys_get_temp_dir().'/prism-blog-hero-'.bin2hex(random_bytes(4));
        mkdir($views.'/pages/partials', recursive: true);
        file_put_contents($views.'/pages/partials/hero.blade.php', '<section class="site-hero">{{ $page->hero_heading }}</section>');
        View::addLocation($views);
        Page::factory()->create(['title' => 'Insights', 'slug' => 'insights', 'template' => 'standard', 'hero_heading' => 'Notes from the plant floor']);

        $this->get('/insights')->assertSee('<section class="site-hero">Notes from the plant floor</section>', escape: false);
    }

    #[Test]
    public function without_a_page_the_index_uses_the_configured_title(): void
    {
        $this->get('/insights')->assertOk()->assertSee('<title>Insights | Site</title>', escape: false);
    }

    #[Test]
    public function a_post_page_carries_the_posts_title_and_the_index_pages_place_in_the_nav(): void
    {
        $index = Page::factory()->create(['title' => 'Insights', 'slug' => 'insights', 'template' => 'standard']);
        $post = Post::factory()->create(['title' => 'Retort come-up', 'meta_description' => 'About come-up time']);

        $this->get($post->url())
            ->assertOk()
            ->assertSee('<title>Retort come-up | Site</title>', escape: false)
            ->assertSee('content="About come-up time"', escape: false)
            ->assertSee('data-page-id="'.$index->id.'"', escape: false);
    }

    #[Test]
    public function a_draft_is_hidden_from_visitors(): void
    {
        $this->get(Post::factory()->draft()->create()->url())->assertNotFound();
    }

    #[Test]
    public function a_signed_in_user_can_preview_a_draft(): void
    {
        $this->signIn();

        $this->get(Post::factory()->draft()->create()->url())->assertOk()->assertSee(__('prism-blog::blog.post.draft'));
    }

    #[Test]
    public function a_post_with_an_equation_loads_katex(): void
    {
        $this->get(Post::factory()->withEquation('F_0')->create()->url())->assertSee('vendor/prism-blog/katex/katex.min.js');
    }

    #[Test]
    public function a_post_without_equations_does_not_load_katex(): void
    {
        $this->get(Post::factory()->create()->url())->assertDontSee('katex.min.js');
    }

    #[Test]
    public function the_feed_lists_published_posts_as_rss(): void
    {
        $post = Post::factory()->create(['title' => 'Lethality and F-values']);
        Post::factory()->draft()->create(['title' => 'Unfinished']);

        $this->get('/insights/feed')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->assertSee('<link>'.$post->url().'</link>', escape: false)
            ->assertDontSee('Unfinished');
    }

    #[Test]
    public function the_sites_sitemap_lists_published_posts(): void
    {
        config(['prism.launch.mode' => 'live']);
        $post = Post::factory()->create(['slug' => 'lethality-and-f-values']);
        Post::factory()->draft()->create(['slug' => 'unfinished']);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>'.$post->url().'</loc>', escape: false)
            ->assertDontSee('unfinished');
    }
}
