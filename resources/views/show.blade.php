{{-- One post. Publish (`vendor:publish --tag=prism-blog-views`) to change the markup. --}}
<x-dynamic-component :component="config('prism-blog.layout')" :page="$page">
    <x-prism-blog::styles />
    @if ($post->hasEquations())
        <x-prism-blog::equation-assets />
    @endif
    <article class="blog blog-article">
        @unless ($post->isPublished())
            <p class="blog-draft">{{ __('prism-blog::blog.post.draft') }}</p>
        @endunless
        <header class="blog-header">
            @if ($post->published_at)
                <time class="blog-date" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>
            @endif
            <h1>{{ $post->title }}</h1>
            @if ($post->excerpt)
                <p class="blog-lede">{{ $post->excerpt }}</p>
            @endif
        </header>
        @if ($post->coverImageUrl())
            <figure class="blog-cover"><img src="{{ $post->coverImageUrl() }}" alt="{{ $post->cover_image_alt }}"></figure>
        @endif
        <div class="blog-body">{{ $post->bodyHtml() }}</div>
        <a class="blog-back" href="{{ route('prism-blog.index') }}">{{ __('prism-blog::blog.post.back') }}</a>
    </article>
</x-dynamic-component>
