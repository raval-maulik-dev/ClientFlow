<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-surface border border-line text-dim rounded-sm font-medium text-sm hover:text-ink hover:border-ink disabled:opacity-50 transition-all']) }}>
    {{ $slot }}
</button>
