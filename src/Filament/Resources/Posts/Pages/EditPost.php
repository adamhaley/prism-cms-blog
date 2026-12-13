<?php

declare(strict_types=1);

namespace PrismCms\Blog\Filament\Resources\Posts\Pages;

use PrismCms\Blog\Filament\Resources\Posts\PostResource;
use PrismCms\Filament\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;
}
