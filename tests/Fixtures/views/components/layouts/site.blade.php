@props(['page'])
<!DOCTYPE html>
<html>
<head><title>{{ $page->meta_title ?: $page->title }} | Site</title>@if ($page->meta_description)<meta name="description" content="{{ $page->meta_description }}">@endif</head>
<body data-template="{{ $page->template->value }}" data-page-id="{{ $page->getKey() }}">{{ $slot }}</body>
</html>
