<x-app-layout>
    <x-slot name="title">Follow-ups</x-slot>

    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Follow-ups</h1>
                <p class="mt-1 text-sm text-dim">{{ $followUps->total() }} total</p>
            </div>
            <a href="{{ route('follow-ups.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Schedule follow-up
            </a>
        </div>

        {{-- Flash --}}
        @if (session('success'))
            <div class="px-4 py-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" action="{{ route('follow-ups.index') }}" class="flex flex-wrap gap-2">
            <select name="status"
                    class="px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                <option value="">All statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                <option value="skipped" @selected(request('status') === 'skipped')>Skipped</option>
            </select>
            <select name="due"
                    class="px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                <option value="">Any date</option>
                <option value="overdue" @selected(request('due') === 'overdue')>Overdue</option>
                <option value="today" @selected(request('due') === 'today')>Due today</option>
                <option value="upcoming" @selected(request('due') === 'upcoming')>Upcoming</option>
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity shrink-0">
                Filter
            </button>
            @if (request('status') || request('due') || request('customer_id'))
                <a href="{{ route('follow-ups.index') }}"
                   class="px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all shrink-0">
                    Clear
                </a>
            @endif
        </form>

        {{-- Table --}}
        <div class="bg-surface border border-line rounded-md overflow-hidden">
            @if ($followUps->isEmpty())
                <div class="px-6 py-16 text-center flex flex-col items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-5 h-5 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="text-sm text-dim">No follow-ups found.</p>
                    <a href="{{ route('follow-ups.create') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-medium text-ink underline">
                        Schedule first follow-up
                    </a>
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden sm:table-cell">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider">Due</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Assigned to</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($followUps as $followUp)
                            <tr class="hover:bg-canvas transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('customers.show', $followUp->customer) }}"
                                       class="font-medium hover:underline">{{ $followUp->customer->name }}</a>
                                    @if ($followUp->notes)
                                        <p class="text-xs text-dim mt-0.5 truncate max-w-xs">{{ $followUp->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 hidden sm:table-cell">
                                    @include('follow-ups._type-badge', ['type' => $followUp->type])
                                </td>
                                <td class="px-6 py-4">
                                    @if ($followUp->isPending() && $followUp->isOverdue())
                                        <span class="text-red-600 dark:text-red-400 font-medium">{{ $followUp->due_at->format('d M Y, H:i') }}</span>
                                        <span class="block text-xs text-red-500 dark:text-red-400">Overdue</span>
                                    @else
                                        <span class="{{ $followUp->isPending() ? 'text-ink' : 'text-dim' }}">{{ $followUp->due_at->format('d M Y, H:i') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-dim hidden md:table-cell">
                                    {{ $followUp->user?->name ?? '—' }}
                                </td>
                                <td class="px-6 py-4 hidden md:table-cell">
                                    @include('follow-ups._status-badge', ['status' => $followUp->status])
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($followUp->isPending())
                                            <form method="POST" action="{{ route('follow-ups.complete', $followUp) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit"
                                                        class="text-xs text-dim border border-line rounded-sm px-2 py-1 hover:text-green-600 hover:border-green-400 transition-all">
                                                    Done
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('follow-ups.skip', $followUp) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit"
                                                        class="text-xs text-dim border border-line rounded-sm px-2 py-1 hover:text-ink hover:border-ink transition-all">
                                                    Skip
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('follow-ups.edit', $followUp) }}"
                                           class="text-xs text-dim hover:text-ink transition-colors">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($followUps->hasPages())
                    <div class="px-6 py-4 border-t border-line">
                        {{ $followUps->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @endif
        </div>

    </div>
</x-app-layout>
