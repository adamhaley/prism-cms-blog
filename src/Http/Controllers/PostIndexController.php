<?php

declare(strict_types=1);

namespace PrismCms\Blog\Http\Controllers;

use Illuminate\Contracts\View\View;
use PrismCms\Blog\BlogPage;
use PrismCms\Blog\Models\Post;

/** The list of published posts, newest first. */
class PostIndexController
{
    public function __invoke(): View
    {
        return view('prism-blog::index', [
            'page' => BlogPage::index(),
            'posts' => Post::query()->published()->latestFirst()->paginate(config('prism-blog.per_page')),
        ]);
    }
}
