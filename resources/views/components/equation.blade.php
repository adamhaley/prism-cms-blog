@props(['latex', 'inline' => false])
@if ($inline)
<prism-equation latex="{{ $latex }}" inline><code>{{ $latex }}</code></prism-equation>
@else
<div class="prism-equation"><prism-equation latex="{{ $latex }}"><code>{{ $latex }}</code></prism-equation></div>
@endif
