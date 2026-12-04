@props(['name'])

@php
    $path = public_path("icons/{$name}.svg");
    $svg = is_file($path) ? file_get_contents($path) : '';
    $attrString = trim($attributes->toHtml());

    if ($svg !== '' && $attrString !== '') {
        $svg = preg_replace('/<svg\b/', '<svg ' . $attrString, $svg, 1);
    }
@endphp

{!! $svg !!}
