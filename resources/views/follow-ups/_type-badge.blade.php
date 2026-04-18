@php
    $config = match($type) {
        'call'      => ['label' => 'Call',      'classes' => 'bg-blue-50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-900'],
        'email'     => ['label' => 'Email',     'classes' => 'bg-purple-50 dark:bg-purple-950/30 text-purple-700 dark:text-purple-400 border-purple-200 dark:border-purple-900'],
        'whatsapp'  => ['label' => 'WhatsApp',  'classes' => 'bg-green-50 dark:bg-green-950/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-900'],
        'meeting'   => ['label' => 'Meeting',   'classes' => 'bg-orange-50 dark:bg-orange-950/30 text-orange-700 dark:text-orange-400 border-orange-200 dark:border-orange-900'],
        default     => ['label' => 'Other',     'classes' => 'bg-subtle text-dim border-line'],
    };
@endphp
<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $config['classes'] }}">
    {{ $config['label'] }}
</span>
