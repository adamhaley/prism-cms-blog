<?php

declare(strict_types=1);

namespace PrismCms\Blog;

use PrismCms\Blog\Models\Post;
use PrismCms\Models\Page;

/**
 * The page the site's layout is given for blog URLs. The index uses the published page at the
 * blog's path, so its title, intro, navigation entry and SEO fields come from the page tree;
 * a post's page is that page with the post's title, description and image, so the layout's
 * <title>, meta tags and current-page marker work unchanged.
 */
class BlogPage
{
    public static function index(): Page
    {
        /** @var class-string<Page> $pageModel */
        $pageModel = config('prism.models.page');
        $path = trim(config('prism-blog.path'), '/');

        $page = $pageModel::query()->where('path', $path)->where('is_published', true)->first();

        if ($page) {
            return $page;
        }

        $page = new $pageModel;
        $page->forceFill([
            'title' => config('prism-blog.title'),
            'path' => $path,
            'template' => self::fallbackTemplate(),
            'is_published' => true,
        ]);

        return $page;
    }

    public static function forPost(Post $post): Page
    {
        $index = self::index();
        $page = $index->replicate();
        $page->setAttribute($index->getKeyName(), $index->getKey());
        $page->forceFill([
            'title' => $post->title,
            'meta_title' => $post->meta_title,
            'meta_description' => $post->meta_description ?: $post->excerpt,
            'hero_heading' => $post->title,
            'hero_subheading' => $post->excerpt,
            'hero_image' => null,
            'og_image' => $post->cover_image,
        ]);

        return $page;
    }

    /** A template for an index with no page behind it: the first one that isn't the home page's. */
    private static function fallbackTemplate(): string
    {
        $templates = config('prism.page_template')::cases();

        return collect($templates)->first(fn ($template): bool => ! $template->isHome(), $templates[0])->value;
    }
}
