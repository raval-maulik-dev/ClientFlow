@php
    $config = match($status) {
        'completed' => ['label' => 'Completed', 'classes' => 'bg-green-50 dark:bg-green-950/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-900'],
        'skipped'   => ['label' => 'Skipped',   'classes' => 'bg-subtle text-dim border-line'],
        default     => ['label' => 'Pending',   'classes' => 'bg-yellow-50 dark:bg-yellow-950/30 text-yellow-700 dark:text-yellow-400 border-yellow-200 dark:border-yellow-900'],
    };
@endphp
<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $config['classes'] }}">
    {{ $config['label'] }}
</span>
