@props(['active'])

@php
$classes = ($active ?? false) ? 'nav-resp nav-resp-active' : 'nav-resp';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>