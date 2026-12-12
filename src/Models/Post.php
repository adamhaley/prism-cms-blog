<?php

declare(strict_types=1);

namespace PrismCms\Blog\Models;

use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use PrismCms\Blog\Database\Factories\PostFactory;
use PrismCms\Blog\RichContent\EquationBlock;

/**
 * A blog post. Its body is the rich editor's JSON. With no publish date it is a draft; with a
 * future one it is scheduled and goes live on that date.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property ?string $excerpt
 * @property ?array<string, mixed> $body
 * @property ?string $cover_image
 * @property ?string $cover_image_alt
 * @property ?string $meta_title
 * @property ?string $meta_description
 * @property ?Carbon $published_at
 */
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected $table = 'blog_posts';

    /** Slugs the blog's own routes use. */
    private const array ReservedSlugs = ['feed'];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            $post->slug = $post->uniqueSlug(Str::slug($post->slug ?: $post->title));
        });
    }

    /** The slug, with -2, -3 … added when another post has it. */
    private function uniqueSlug(string $slug): string
    {
        $slug = $slug ?: 'post';
        $candidate = $slug;

        for ($suffix = 2; in_array($candidate, self::ReservedSlugs, true) || static::query()->where('slug', $candidate)->whereKeyNot($this->getKey())->exists(); $suffix++) {
            $candidate = $slug.'-'.$suffix;
        }

        return $candidate;
    }

    protected static function newFactory(): PostFactory
    {
        return PostFactory::new();
    }

    /** Posts whose publish date has come. */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** Newest first. */
    #[Scope]
    protected function latestFirst(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    public function url(): string
    {
        return url(trim(config('prism-blog.path'), '/').'/'.$this->slug);
    }

    public function coverImageUrl(): ?string
    {
        return $this->cover_image ? Storage::disk(config('prism-blog.disk'))->url($this->cover_image) : null;
    }

    /** The summary, or the start of the text when there is none. */
    public function summary(): string
    {
        return $this->excerpt ?: Str::limit(trim(strip_tags($this->bodyHtml()->toHtml())), 200);
    }

    public function bodyHtml(): HtmlString
    {
        if (blank($this->body)) {
            return new HtmlString('');
        }

        return new HtmlString(RichContentRenderer::make($this->body)
            ->customBlocks([EquationBlock::class])
            ->fileAttachmentsDisk(config('prism-blog.disk'))
            ->toHtml());
    }

    /** Whether the body holds an equation, so the page loads KaTeX only when it needs it. */
    public function hasEquations(): bool
    {
        return collect(Arr::dot($this->body ?? []))
            ->contains(fn (mixed $value, string $key): bool => str_ends_with($key, '.attrs.id') && $value === EquationBlock::getId());
    }
}
