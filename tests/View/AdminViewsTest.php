<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests\View;

use PHPUnit\Framework\Attributes\Test;
use PrismCms\Blog\Tests\TestCase;

class AdminViewsTest extends TestCase
{
    #[Test]
    public function the_equation_preview_renders_what_is_typed(): void
    {
        $html = view('prism-blog::filament.equation-preview', ['get' => fn (string $key): string => 'x^2'])->render();

        $this->assertStringContainsString('<prism-equation latex="x^2">', $html);
    }

    #[Test]
    public function the_cheat_sheet_shows_each_example_rendered(): void
    {
        $html = view('prism-blog::filament.latex-cheat-sheet')->render();

        $this->assertStringContainsString('<prism-equation latex="\frac{a}{b}" inline>', $html);
    }
}
