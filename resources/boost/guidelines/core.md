## Prism CMS blog

The site's posts come from `adamhaley/prism-cms-blog`.

- **Routes:** the index at `/{prism-blog.path}`, posts at `/{path}/{slug}`, RSS at `/{path}/feed`.
  The published page at that path gives the index its nav entry, title and intro, drawn by the
  site's own hero partial (`pages.partials.hero`); content is CMS data, so seed it, don't
  hard-code it, and style the index's title through the hero, not the blog.
- **Posts:** `PrismCms\Blog\Models\Post` (table `blog_posts`). No `published_at` is a draft; a
  future one is scheduled. Query visible posts with `Post::query()->published()->latestFirst()`.
  The body is the rich editor's JSON: render it with `$post->bodyHtml()`, never by hand.
- **Equations:** the Equation block stores LaTeX; pages render it with KaTeX through
  `<prism-equation>`. Views that show a post body include `<x-prism-blog::equation-assets />`
  when `$post->hasEquations()`.
- **Styling:** style the `blog-*` classes and `.prism-equation` in the site's stylesheet with
  the theme tokens. Publish the views (`vendor:publish --tag=prism-blog-views`) only when the
  markup must change. Labels are translations in `lang/vendor/prism-blog/en/blog.php`.
- **Tests:** `PrismCms\Blog\Models\Post::factory()` has `draft()`, `scheduled()` and
  `withEquation($latex)` states.
