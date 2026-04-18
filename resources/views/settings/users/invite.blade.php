<x-app-layout>
    <x-slot name="title">Invite Member</x-slot>

    <div class="max-w-2xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('settings.users.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Team
            </a>
            <h1 class="text-2xl font-semibold tracking-tight">Invite a team member</h1>
            <p class="mt-1 text-sm text-dim">They'll receive an email with a link to set up their account.</p>
        </div>

        {{-- Form --}}
        <div class="bg-surface border border-line rounded-md p-6">
            <form method="POST" action="{{ route('settings.users.send-invite') }}" class="flex flex-col gap-5"
                  x-data="{ loading: false }" @submit="loading = true">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <x-label for="email" value="Email address *" />
                    <x-input id="email" type="email" name="email" :value="old('email')" required autofocus />
                    <x-input-error for="email" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button :disabled="false" x-bind:disabled="loading" x-text="loading ? 'Sending…' : 'Send invitation'">Send invitation</x-button>
                    <a href="{{ route('settings.users.index') }}" class="text-sm text-dim hover:text-ink transition-colors">Cancel</a>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
