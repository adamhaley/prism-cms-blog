<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests\Fixtures;

use PrismCms\Contracts\PageTemplate as PageTemplateContract;
use PrismCms\Enums\PageSection;
use PrismCms\Templates\DescribesPageTemplate;

enum PageTemplate: string implements PageTemplateContract
{
    use DescribesPageTemplate;

    case Home = 'home';
    case Standard = 'standard';

    public function getLabel(): string
    {
        return ucfirst($this->value);
    }

    public function sections(): array
    {
        return [PageSection::Hero];
    }

    public function isSystem(): bool
    {
        return $this === self::Home;
    }
}
