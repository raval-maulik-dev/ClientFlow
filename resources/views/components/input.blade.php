@props(['disabled' => false])

<input
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge(['class' => 'w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink disabled:opacity-50 transition-colors']) !!}
>
