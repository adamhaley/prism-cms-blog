<?php

declare(strict_types=1);

namespace PrismCms\Blog\Filament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use PrismCms\Blog\Filament\Resources\Posts\PostResource;

/**
 * Adds posts to a Filament panel: `$panel->plugin(PrismBlogPlugin::make())`. With equations on,
 * the panel also loads KaTeX so the editor previews them.
 */
class PrismBlogPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'prism-cms-blog';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([PostResource::class]);

        if (config('prism-blog.equations')) {
            $panel->renderHook(PanelsRenderHook::HEAD_END, fn (): string => view('prism-blog::components.equation-assets')->render());
        }
    }

    public function boot(Panel $panel): void {}
}
