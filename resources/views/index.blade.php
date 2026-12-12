{{-- The blog index. Publish (`vendor:publish --tag=prism-blog-views`) to change the markup. --}}
<x-dynamic-component :component="config('prism-blog.layout')" :page="$page">
    <x-prism-blog::styles />
    <section class="blog blog-index">
        <header class="blog-header">
            <h1>{{ $page->hero_heading ?: $page->title }}</h1>
            @if ($page->hero_subheading)
                <p class="blog-lede">{{ $page->hero_subheading }}</p>
            @endif
        </header>

        @if ($posts->isEmpty())
            <p class="blog-empty">{{ __('prism-blog::blog.index.empty') }}</p>
        @else
            <ol class="blog-list" reversed>
                @foreach ($posts as $post)
                    <li class="blog-card">
                        @if ($post->coverImageUrl())
                            <a href="{{ $post->url() }}" tabindex="-1" aria-hidden="true"><img src="{{ $post->coverImageUrl() }}" alt="" loading="lazy"></a>
                        @endif
                        <time class="blog-date" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>
                        <h2><a href="{{ $post->url() }}">{{ $post->title }}</a></h2>
                        <p class="blog-summary">{{ $post->summary() }}</p>
                    </li>
                @endforeach
            </ol>

            @if ($posts->hasPages())
                <nav class="blog-pagination" aria-label="{{ __('prism-blog::blog.index.older') }}">
                    @if ($posts->previousPageUrl())
                        <a href="{{ $posts->previousPageUrl() }}" rel="prev">{{ __('prism-blog::blog.index.newer') }}</a>
                    @else
                        <span></span>
                    @endif
                    @if ($posts->nextPageUrl())
                        <a href="{{ $posts->nextPageUrl() }}" rel="next">{{ __('prism-blog::blog.index.older') }}</a>
                    @endif
                </nav>
            @endif
        @endif
    </section>
</x-dynamic-component>
