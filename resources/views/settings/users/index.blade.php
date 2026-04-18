<x-app-layout>
    <x-slot name="title">Team</x-slot>

    <div class="max-w-2xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Team</h1>
                <p class="mt-1 text-sm text-dim">Manage who has access to your account.</p>
            </div>
            @can('invite', App\Models\User::class)
                <a href="{{ route('settings.users.invite') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Invite member
                </a>
            @endcan
        </div>

        {{-- Flash --}}
        @if (session('plan_limit'))
            <div class="px-4 py-3 rounded-sm bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-sm text-amber-700 dark:text-amber-400 flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                You've reached your plan's user limit. Upgrade your plan to invite more members.
            </div>
        @endif

        @if (session('success'))
            <div class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 rounded-md text-sm text-green-700 dark:text-green-400">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Members --}}
        <div class="bg-surface border border-line rounded-md">
            <div class="px-5 py-4 border-b border-line">
                <h2 class="font-semibold text-sm">Members</h2>
            </div>
            <div class="divide-y divide-line">
                @foreach ($users as $member)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-full bg-subtle flex items-center justify-center shrink-0 text-sm font-semibold text-dim">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium truncate">
                                    {{ $member->name }}
                                    @if ($member->id === auth()->id())
                                        <span class="text-xs text-dim">(you)</span>
                                    @endif
                                </p>
                                <p class="text-xs text-dim truncate">{{ $member->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span class="text-xs font-medium px-2 py-0.5 rounded border
                                {{ $member->isOwner() ? 'bg-subtle text-ink border-line' : 'text-dim border-line' }}">
                                {{ ucfirst($member->role->value) }}
                            </span>
                            @can('delete', $member)
                                <form method="POST" action="{{ route('settings.users.destroy', $member) }}"
                                      x-data
                                      @submit.prevent="if (confirm('Remove {{ addslashes($member->name) }} from your team?')) $el.submit()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs text-dim hover:text-red-600 dark:hover:text-red-400 transition-colors">
                                        Remove
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Pending invitations --}}
        @if ($pendingInvitations->isNotEmpty())
            <div class="bg-surface border border-line rounded-md">
                <div class="px-5 py-4 border-b border-line">
                    <h2 class="font-semibold text-sm">Pending invitations</h2>
                </div>
                <div class="divide-y divide-line">
                    @foreach ($pendingInvitations as $invitation)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-medium truncate">{{ $invitation->email }}</p>
                                <p class="text-xs text-dim">Expires {{ $invitation->expires_at->diffForHumans() }}</p>
                            </div>
                            <span class="text-xs text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800 px-2 py-0.5 rounded">
                                Pending
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
