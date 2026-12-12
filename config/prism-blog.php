<?php

return [

    /*
    | Where the blog lives: the index at /{path}, posts at /{path}/{slug} and the feed at
    | /{path}/feed. A published page at the same path (in the page tree) gives the index its
    | navigation entry, title, intro and SEO fields; without one the index uses `title` below.
    */
    'path' => 'blog',

    // The index's title when no page sits at `path`.
    'title' => 'Blog',

    // Register the index, post and feed routes.
    'routes' => true,

    // Posts per index page.
    'per_page' => 10,

    // The site's layout component, given the page as `page` (Prism's is layouts.site).
    'layout' => 'layouts.site',

    // Where cover images and images in posts are stored.
    'disk' => 'public',
    'directory' => 'blog',

    // Offer the Equation block in the editor (LaTeX, rendered with KaTeX).
    'equations' => true,

    // Publish an RSS feed of the latest posts.
    'feed' => true,

];
