@use('App\Enums\ProductStatus')
@props(['status'])

@php
    /** @var ProductStatus $status */
    $classes = $status->badgeClasses();
@endphp

<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $classes['bg'] }} {{ $classes['text'] }} {{ $classes['border'] }}">
    {{ $status->label() }}
</span>
