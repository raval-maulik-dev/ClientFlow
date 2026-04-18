@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center gap-1.5 px-1 pt-1 border-b-2 border-ink text-sm font-medium text-ink focus:outline-none transition-colors'
    : 'inline-flex items-center gap-1.5 px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-dim hover:text-ink hover:border-line focus:outline-none transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
