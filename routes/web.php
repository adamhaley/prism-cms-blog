<?php

use Illuminate\Support\Facades\Route;
use PrismCms\Blog\Http\Controllers\FeedController;
use PrismCms\Blog\Http\Controllers\PostIndexController;
use PrismCms\Blog\Http\Controllers\ShowPostController;

Route::middleware('web')->prefix(trim(config('prism-blog.path'), '/'))->group(function (): void {
    Route::get('/', PostIndexController::class)->name('prism-blog.index');

    if (config('prism-blog.feed')) {
        Route::get('feed', FeedController::class)->name('prism-blog.feed');
    }

    Route::get('{slug}', ShowPostController::class)->where('slug', '[a-z0-9-]+')->name('prism-blog.show');
});
