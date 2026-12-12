<?php

declare(strict_types=1);

namespace PrismCms\Blog\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use PrismCms\Blog\BlogPage;
use PrismCms\Blog\Models\Post;

/** One post. Drafts and scheduled posts are visible only to signed-in users, as pages are. */
class ShowPostController
{
    public function __invoke(Request $request, string $slug): View
    {
        $post = Post::query()
            ->where('slug', $slug)
            ->when(! $request->user(), fn ($query) => $query->published())
            ->firstOrFail();

        return view('prism-blog::show', [
            'page' => BlogPage::forPost($post),
            'post' => $post,
        ]);
    }
}
