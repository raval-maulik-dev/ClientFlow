<x-app-layout>
    <x-slot name="title">Purchases</x-slot>

    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Purchases</h1>
                <p class="mt-1 text-sm text-dim">{{ $purchases->total() }} total</p>
            </div>
            <a href="{{ route('purchases.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Record purchase
            </a>
        </div>

        {{-- Flash --}}
        @if (session('success'))
            <div class="px-4 py-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" action="{{ route('purchases.index') }}" class="flex flex-wrap gap-2">
            <select name="status"
                    class="px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                <option value="">All statuses</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="refunded" @selected(request('status') === 'refunded')>Refunded</option>
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity shrink-0">
                Filter
            </button>
            @if (request('status') || request('customer_id'))
                <a href="{{ route('purchases.index') }}"
                   class="px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all shrink-0">
                    Clear
                </a>
            @endif
        </form>

        {{-- Table --}}
        <div class="bg-surface border border-line rounded-md overflow-hidden">
            @if ($purchases->isEmpty())
                <div class="px-6 py-16 text-center flex flex-col items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-5 h-5 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    @if (request('status'))
                        <p class="text-sm text-dim">No purchases found for this filter.</p>
                        <a href="{{ route('purchases.index') }}" class="text-sm text-dim underline">Clear filter</a>
                    @else
                        <p class="text-sm text-dim">No purchases recorded yet.</p>
                        <a href="{{ route('purchases.create') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink underline">Record first purchase</a>
                    @endif
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden sm:table-cell">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Items</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($purchases as $purchase)
                            <tr class="hover:bg-canvas cursor-pointer transition-colors"
                                onclick="window.location='{{ route('purchases.show', $purchase) }}'">
                                <td class="px-6 py-4 font-medium">{{ $purchase->customer->name }}</td>
                                <td class="px-6 py-4 text-dim hidden sm:table-cell">{{ $purchase->purchased_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-dim hidden md:table-cell">{{ $purchase->items->count() }}</td>
                                <td class="px-6 py-4 font-medium">{{ config('app.currency') }}{{ number_format((float) $purchase->total_amount, 2) }}</td>
                                <td class="px-6 py-4 hidden md:table-cell">
                                    @php
                                        $statusClasses = match($purchase->status) {
                                            'completed' => 'bg-green-50 dark:bg-green-950/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-900',
                                            'refunded'  => 'bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 border-red-200 dark:border-red-900',
                                            default     => 'bg-subtle text-dim border-line',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $statusClasses }}">
                                        {{ ucfirst($purchase->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right"><span class="text-xs text-dim">View →</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($purchases->hasPages())
                    <div class="px-6 py-4 border-t border-line">
                        {{ $purchases->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @endif
        </div>

    </div>
</x-app-layout>
