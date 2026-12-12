<?php

declare(strict_types=1);

namespace PrismCms\Blog\Http\Controllers;

use Illuminate\Http\Response;
use PrismCms\Blog\BlogPage;
use PrismCms\Blog\Models\Post;

/** An RSS 2.0 feed of the latest published posts. */
class FeedController
{
    private const int FeedLength = 20;

    public function __invoke(): Response
    {
        return response()
            ->view('prism-blog::feed', [
                'page' => BlogPage::index(),
                'posts' => Post::query()->published()->latestFirst()->limit(self::FeedLength)->get(),
            ])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
