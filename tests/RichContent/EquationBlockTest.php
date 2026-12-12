<?php

declare(strict_types=1);

namespace PrismCms\Blog\Tests\RichContent;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PrismCms\Blog\Models\Post;
use PrismCms\Blog\RichContent\EquationBlock;
use PrismCms\Blog\Tests\TestCase;

#[CoversClass(EquationBlock::class)]
class EquationBlockTest extends TestCase
{
    #[Test]
    public function a_post_renders_its_equation_for_katex(): void
    {
        $html = Post::factory()->withEquation('\frac{a}{b}')->make()->bodyHtml()->toHtml();

        $this->assertStringContainsString('<prism-equation latex="\frac{a}{b}"><code>\frac{a}{b}</code></prism-equation>', $html);
    }

    #[Test]
    public function it_escapes_what_was_typed(): void
    {
        $html = EquationBlock::toHtml(['latex' => '"><script>alert(1)</script>'], []);

        $this->assertStringNotContainsString('<script>', $html);
    }
}
