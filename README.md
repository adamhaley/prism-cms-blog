# Prism CMS blog

[![Packagist](https://img.shields.io/packagist/v/adamhaley/prism-cms-blog)](https://packagist.org/packages/adamhaley/prism-cms-blog)
[![Tests](https://github.com/adamhaley/prism-cms-blog/actions/workflows/tests.yml/badge.svg)](https://github.com/adamhaley/prism-cms-blog/actions/workflows/tests.yml)

Posts for Prism CMS sites: a Word-style rich text editor in the admin, equations typed as LaTeX
and rendered with [KaTeX](https://katex.org), an index, article pages and an RSS feed. Requires
[`adamhaley/prism-cms-core`](https://github.com/adamhaley/prism-cms-core).

## Install

```bash
composer require adamhaley/prism-cms-blog
php artisan prism:blog-install
```

`prism:blog-install` publishes `config/prism-blog.php`, adds Posts to the admin panel
(`PrismBlogPlugin`, next to `PrismCmsPlugin`), publishes KaTeX and the equation element to
`public/vendor/prism-blog`, lists the package in `boost.json` on a site with Laravel Boost, and
migrates the `blog_posts` table. It's safe to run again; `--force` rewrites the config.

Then add a published page at the blog's path (`blog` by default) and show it in the nav. The
blog's routes answer at that path, and the page gives the index its title (`hero_heading`, or
the page title), intro (`hero_subheading`), navigation entry and SEO fields. The index draws
that page with the site's own hero, `pages.partials.hero` (published by `prism:install`), so it
matches the site's other pages and its hero is edited like theirs; a site without that partial
gets the blog's plain `blog-header`. Without a page the index still works, titled by `title` in
the config.

| URL | |
|---|---|
| `/{path}` | Published posts, newest first, paginated (`prism-blog.index`). |
| `/{path}/{slug}` | One post (`prism-blog.show`). Drafts and scheduled posts are visible only to signed-in users. |
| `/{path}/feed` | RSS 2.0, the latest 20 posts (`prism-blog.feed`). |

Published posts are also listed in the site's `/sitemap.xml`, which Prism core serves once the
site's launch mode is `live` (core 0.10 or later). They also go into the site's content
snapshot (`php artisan prism:content-export`, core 0.11 or later), with the files they use;
drafts and scheduled posts stay out.

## Writing posts

A post has a title, a summary, the text, a cover image with its description, search fields and
a publish date. **No date means a draft; a future date publishes it then.** The slug comes from
the title unless one is typed.

The editor has bold, italic, links, headings, lists, quotes, tables and images. Images are
stored on the `disk` and in the `directory` from the config (`public`, `blog`): run
`php artisan storage:link` if the site hasn't.

### Equations

With `equations` on, the editor's blocks panel has **Equation**. Its dialog takes the LaTeX
(no `$` signs), previews it as you type, and has a collapsible LaTeX cheat sheet (fractions,
sub- and superscripts, Greek letters, integrals, sums, logs, derivatives, brackets, units,
aligned lines, cases). A mistake shows KaTeX's error message under the LaTeX instead of an
equation.

Equations sit on their own line, centred, and scroll sideways on narrow screens. The page
renders them in the browser with the `<prism-equation latex="…">` element; KaTeX loads only on
posts that have one, and the LaTeX itself stays as the fallback text. KaTeX (MIT) is bundled
and served from the site, not a CDN. Its assets are also tagged `laravel-assets`, so a Laravel
app republishes them on `composer update`.

## Configure

In `config/prism-blog.php`:

| Key | Default | |
|---|---|---|
| `path` | `blog` | Where the blog lives. |
| `title` | `Blog` | The index's title when no page sits at `path`. |
| `per_page` | `10` | Posts per index page. |
| `layout` | `layouts.site` | The site's layout component; it's given the page as `page`. |
| `disk`, `directory` | `public`, `blog` | Where cover images and images in posts are stored. |
| `equations` | `true` | Offer the Equation block. |
| `feed` | `true` | Publish the RSS feed. |
| `routes` | `true` | Register the routes. |

Labels and messages are translations: override them in `lang/vendor/prism-blog/en/blog.php`.

## Styling

The views use only Prism's theme tokens, through classes (`blog`, `blog-header`, `blog-lede`,
`blog-list`, `blog-card`, `blog-date`, `blog-summary`, `blog-pagination`, `blog-article`,
`blog-cover`, `blog-body`, `blog-draft`, `blog-back`, `prism-equation`) whose defaults have zero
specificity, so a site's stylesheet wins. Publish the views
(`php artisan vendor:publish --tag=prism-blog-views`) only when the markup must change.

For a post page, the layout gets the blog's page with the post's title, description
(`meta_description`, else the summary) and cover image as `og_image`, so the layout's `<title>`,
meta tags and current-page marker work unchanged. To advertise the feed, add
`<link rel="alternate" type="application/rss+xml" href="{{ route('prism-blog.feed') }}">` to the
layout's `<head>`.

## Development

```bash
composer install
composer test     # PHPUnit against MySQL: database prism_cms_blog_test, root, no password
composer format   # Pint
```

## Licence

MIT. Bundles KaTeX (MIT), licence in `resources/dist/katex/LICENSE`.
