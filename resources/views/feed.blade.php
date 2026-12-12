{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ ($page->meta_title ?: $page->title).' | '.config('app.name') }}</title>
        <link>{{ route('prism-blog.index') }}</link>
        <atom:link href="{{ route('prism-blog.feed') }}" rel="self" type="application/rss+xml" />
        <description>{{ $page->meta_description ?: $page->hero_subheading ?: config('app.name') }}</description>
        <language>{{ str_replace('_', '-', app()->getLocale()) }}</language>
        @foreach ($posts as $post)
            <item>
                <title>{{ $post->title }}</title>
                <link>{{ $post->url() }}</link>
                <guid isPermaLink="true">{{ $post->url() }}</guid>
                <pubDate>{{ $post->published_at->toRssString() }}</pubDate>
                <description>{{ $post->summary() }}</description>
            </item>
        @endforeach
    </channel>
</rss>
