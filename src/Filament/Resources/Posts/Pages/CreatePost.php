<?php

declare(strict_types=1);

namespace PrismCms\Blog\Filament\Resources\Posts\Pages;

use Filament\Resources\Pages\CreateRecord;
use PrismCms\Blog\Filament\Resources\Posts\PostResource;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;
}
