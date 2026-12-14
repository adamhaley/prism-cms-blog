<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests;

use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Blog\Models\Post;
use PrismCms\Blog\PrismBlogServiceProvider;
use PrismCms\Snapshot\ContentSnapshotSeeder;

#[CoversClass(PrismBlogServiceProvider::class)]
class ContentSnapshotTest extends TestCase
{
    #[Test]
    public function the_sites_content_snapshot_keeps_published_posts_only(): void
    {
        $base = sys_get_temp_dir().'/prism-blog-snapshot-'.uniqid();
        Post::factory()->create(['title' => 'Pham’s method']);
        Post::factory()->draft()->create(['title' => 'Unfinished']);
        Post::factory()->scheduled()->create(['title' => 'Next week']);

        $this->artisan('prism:content-export', ['--path' => $base])->assertSuccessful();
        Post::query()->delete();
        (new ContentSnapshotSeeder)->run($base);
        File::deleteDirectory($base);

        $this->assertSame(['Pham’s method'], Post::query()->pluck('title')->all());
    }
}
