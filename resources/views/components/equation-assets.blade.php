{{-- KaTeX and the <prism-equation> element, from `vendor:publish --tag=prism-blog-assets`. --}}
<link rel="stylesheet" href="{{ asset('vendor/prism-blog/katex/katex.min.css') }}">
<style>
    .prism-equation { overflow-x: auto; overflow-y: hidden; margin-block: 1.25em; text-align: center; }
    prism-equation code { font-family: ui-monospace, monospace; }
</style>
<script src="{{ asset('vendor/prism-blog/katex/katex.min.js') }}" defer></script>
<script src="{{ asset('vendor/prism-blog/prism-equation.js') }}" defer></script>
