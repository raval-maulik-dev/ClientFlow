@props(['feature' => 'this feature', 'message' => null])

<div class="flex flex-col items-center justify-center py-16 px-6 text-center gap-4">
    <div class="w-12 h-12 rounded-md bg-amber-50 dark:bg-amber-950/30 flex items-center justify-center">
        <svg class="w-6 h-6 text-amber-500 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
    </div>
    <div class="max-w-sm">
        <h3 class="font-semibold text-base">Upgrade to access {{ $feature }}</h3>
        <p class="mt-1 text-sm text-dim">
            {{ $message ?? 'Your current plan does not include ' . $feature . '. Upgrade your plan to unlock this feature.' }}
        </p>
    </div>
    <p class="text-sm text-dim">
        Contact your account owner to upgrade, or reach out to
        <a href="mailto:{{ config('app.support_email', 'support@' . parse_url(config('app.url'), PHP_URL_HOST)) }}"
           class="underline hover:text-ink transition-colors">support</a>.
    </p>
</div>
