@once
    <style>
        /* Defaults at zero specificity, from the theme tokens: the site's stylesheet wins. */
        :where(.blog) { max-width: var(--max, 72rem); margin-inline: auto; padding: var(--space-xl, 4rem) var(--gutter, 1.5rem); }
        :where(.blog-header) { margin-bottom: var(--space-l, 3rem); }
        :where(.blog-header h1) { font-family: var(--font-display, inherit); font-size: var(--step-4, 2.5rem); margin: 0; }
        :where(.blog-header .blog-lede) { font-size: var(--step-1, 1.125rem); color: var(--text-dim, inherit); max-width: 40em; }
        :where(.blog-list) { list-style: none; margin: 0; padding: 0; display: grid; gap: var(--space-l, 3rem); }
        :where(.blog-card) { display: grid; gap: var(--space-s, 0.75rem); }
        :where(.blog-card h2) { font-family: var(--font-display, inherit); font-size: var(--step-2, 1.5rem); margin: 0; }
        :where(.blog-card h2 a) { color: inherit; text-decoration: none; }
        :where(.blog-card h2 a:hover) { color: var(--accent, inherit); }
        :where(.blog-card img, .blog-cover img) { width: 100%; height: auto; display: block; }
        :where(.blog-date) { font-size: var(--step--1, 0.875rem); color: var(--text-dim, inherit); }
        :where(.blog-summary) { margin: 0; color: var(--text-dim, inherit); }
        :where(.blog-pagination) { display: flex; justify-content: space-between; margin-top: var(--space-l, 3rem); }
        :where(.blog-article) { max-width: 44rem; margin-inline: auto; }
        :where(.blog-cover) { margin: 0 0 var(--space-l, 3rem); }
        :where(.blog-body) { font-size: var(--step-0, 1rem); line-height: 1.7; }
        :where(.blog-body img) { max-width: 100%; height: auto; }
        :where(.blog-body table) { border-collapse: collapse; display: block; overflow-x: auto; }
        :where(.blog-body th, .blog-body td) { border: 1px solid var(--rule, currentColor); padding: 0.4em 0.6em; }
        :where(.blog-draft) { padding: var(--space-s, 0.75rem) var(--space-m, 1rem); border: 1px solid var(--highlight, currentColor); }
        :where(.blog-back) { display: inline-block; margin-top: var(--space-l, 3rem); }
    </style>
@endonce
