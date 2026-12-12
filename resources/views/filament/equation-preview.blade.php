@php($latex = trim((string) $get('latex')))
<div>
    <div class="fi-fo-field-label-content" style="font-size: .875rem; font-weight: 500; margin-bottom: .5rem">{{ __('prism-blog::blog.equation.preview') }}</div>
    <div style="min-height: 3.5rem; padding: .75rem 1rem; border-radius: .5rem; background: rgb(0 0 0 / .03); border: 1px solid rgb(0 0 0 / .08)">
        @if ($latex === '')
            <span style="opacity: .6; font-size: .875rem">{{ __('prism-blog::blog.equation.empty') }}</span>
        @else
            <x-prism-blog::equation :latex="$latex"/>
        @endif
    </div>
</div>
