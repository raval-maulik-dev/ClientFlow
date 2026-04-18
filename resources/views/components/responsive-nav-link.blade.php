@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block w-full ps-4 pe-4 py-2.5 border-l-2 border-ink text-sm font-medium text-ink bg-subtle focus:outline-none transition-colors'
    : 'block w-full ps-4 pe-4 py-2.5 border-l-2 border-transparent text-sm font-medium text-dim hover:text-ink hover:border-line hover:bg-subtle focus:outline-none transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
