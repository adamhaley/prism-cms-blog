<?php

declare(strict_types=1);

namespace PrismCms\Blog;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use PrismCms\Blog\Console\InstallCommand;
use PrismCms\Blog\Models\Post;
use PrismCms\Launch\Sitemap;
use PrismCms\Snapshot\ContentTables;

class PrismBlogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/prism-blog.php', 'prism-blog');
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/prism-blog.php' => config_path('prism-blog.php')], 'prism-blog-config');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        // Posts are content: the site's snapshot keeps the published ones.
        $this->app->make(ContentTables::class)->register('blog_posts', fn (Builder $query) => $query
            ->whereNotNull('published_at')->where('published_at', '<=', now()));
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'prism-blog');
        // prism-blog::index and ::show, and <x-prism-blog::equation />. A site overrides the
        // markup with its own copies in resources/views/vendor/prism-blog.
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'prism-blog');
        Blade::anonymousComponentNamespace('prism-blog::components', 'prism-blog');
        $this->publishes([__DIR__.'/../resources/views' => resource_path('views/vendor/prism-blog')], 'prism-blog-views');

        // KaTeX and the <prism-equation> element. Also tagged laravel-assets, which a Laravel
        // app republishes on every `composer update`, so they stay in step with the package.
        $this->publishes([
            __DIR__.'/../resources/dist/katex' => public_path('vendor/prism-blog/katex'),
            __DIR__.'/../resources/js/prism-equation.js' => public_path('vendor/prism-blog/prism-equation.js'),
        ], ['prism-blog-assets', 'laravel-assets']);

        if ($this->app->runningInConsole()) {
            $this->commands([InstallCommand::class]);
        }

        if (config('prism-blog.routes')) {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

            // Published posts in the site's /sitemap.xml, beside its pages.
            $this->app->make(Sitemap::class)->register(fn () => Post::query()->published()->latestFirst()->get()
                ->map(fn (Post $post): array => ['url' => $post->url(), 'lastmod' => $post->updated_at]));
        }
    }
}
