<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col gap-8">

        {{-- Page heading --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
                <p class="mt-1 text-sm text-dim">{{ Auth::user()->tenant->name }}</p>
            </div>
        </div>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('customers.index') }}" class="bg-surface border border-line rounded-md p-5 flex flex-col gap-3 hover:border-ink/30 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-dim uppercase tracking-wider">Customers</span>
                    <div class="w-7 h-7 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-3xl font-semibold">{{ number_format($totalCustomers) }}</p>
                    <p class="text-xs text-dim mt-0.5">Total contacts</p>
                </div>
            </a>

            <a href="{{ route('products.index') }}" class="bg-surface border border-line rounded-md p-5 flex flex-col gap-3 hover:border-ink/30 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-dim uppercase tracking-wider">Products</span>
                    <div class="w-7 h-7 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-3xl font-semibold">{{ number_format($totalProducts) }}</p>
                    <p class="text-xs text-dim mt-0.5">In catalogue</p>
                </div>
            </a>

            <a href="{{ route('purchases.index') }}" class="bg-surface border border-line rounded-md p-5 flex flex-col gap-3 hover:border-ink/30 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-dim uppercase tracking-wider">Revenue</span>
                    <div class="w-7 h-7 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-3xl font-semibold">{{ config('app.currency') }}{{ number_format($totalRevenue, 2) }}</p>
                    <p class="text-xs text-dim mt-0.5">All time</p>
                </div>
            </a>

            <a href="{{ route('follow-ups.index', ['due' => 'overdue']) }}"
               class="bg-surface border rounded-md p-5 flex flex-col gap-3 transition-colors
                      {{ $overdueFollowUpsCount > 0 ? 'border-red-200 dark:border-red-900/60 hover:border-red-300 dark:hover:border-red-800' : 'border-line hover:border-ink/30' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-dim uppercase tracking-wider">Follow-ups</span>
                    <div class="w-7 h-7 rounded-md flex items-center justify-center
                                {{ $overdueFollowUpsCount > 0 ? 'bg-red-50 dark:bg-red-950/30' : 'bg-subtle' }}">
                        <svg class="w-4 h-4 {{ $overdueFollowUpsCount > 0 ? 'text-red-500 dark:text-red-400' : 'text-dim' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <p class="text-3xl font-semibold {{ $overdueFollowUpsCount > 0 ? 'text-red-600 dark:text-red-400' : '' }}">
                        {{ number_format($followUpsDueToday) }} Today
                    </p>
                    @if ($overdueFollowUpsCount > 0)
                        <p class="text-xs text-red-500 dark:text-red-400 mt-0.5">{{ $overdueFollowUpsCount }} overdue</p>
                    @else
                        <p class="text-xs text-dim mt-0.5">Due today</p>
                    @endif
                </div>
            </a>
        </div>

        {{-- Getting started --}}
        @if ($totalCustomers === 0)
            <div class="bg-surface border border-line rounded-md p-8">
                <div class="max-w-sm mx-auto text-center flex flex-col items-center gap-4">
                    <div class="w-12 h-12 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-6 h-6 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-semibold text-base">Get started with ClientFlow</h2>
                        <p class="mt-1 text-sm text-dim">Add your first customer or set up your product catalogue to start tracking your business.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row items-center gap-3 w-full">
                        <a href="{{ route('customers.create') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add first customer
                        </a>
                        <a href="{{ route('products.create') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all">
                            Set up products
                        </a>
                    </div>
                </div>
            </div>

        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Follow-ups needing attention --}}
                <div class="bg-surface border border-line rounded-md flex flex-col">
                    <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                        <h2 class="font-semibold text-sm">Needs attention</h2>
                        <a href="{{ route('follow-ups.index') }}" class="text-xs text-dim hover:text-ink transition-colors">View all →</a>
                    </div>

                    @if ($attentionFollowUps->isEmpty())
                        <div class="flex-1 flex flex-col items-center justify-center px-5 py-10 text-center gap-2">
                            <div class="w-8 h-8 rounded-md bg-subtle flex items-center justify-center">
                                <svg class="w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <p class="text-sm text-dim">All caught up — no follow-ups due today.</p>
                            <a href="{{ route('follow-ups.create') }}" class="text-xs text-dim underline hover:text-ink transition-colors">Schedule one</a>
                        </div>
                    @else
                        <div class="divide-y divide-line">
                            @foreach ($attentionFollowUps as $followUp)
                                <div class="px-5 py-3 flex items-start justify-between gap-3">
                                    <div class="flex flex-col gap-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <a href="{{ route('customers.show', $followUp->customer) }}"
                                               class="text-sm font-medium hover:underline truncate">{{ $followUp->customer->name }}</a>
                                            @include('follow-ups._type-badge', ['type' => $followUp->type])
                                        </div>
                                        @if ($followUp->isOverdue())
                                            <span class="text-xs text-red-500 dark:text-red-400">Overdue · {{ $followUp->due_at->format('d M, H:i') }}</span>
                                        @else
                                            <span class="text-xs text-dim">Due today · {{ $followUp->due_at->format('H:i') }}</span>
                                        @endif
                                        @if ($followUp->notes)
                                            <p class="text-xs text-dim truncate">{{ $followUp->notes }}</p>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('follow-ups.complete', $followUp) }}" class="shrink-0">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="text-xs text-dim border border-line rounded-sm px-2 py-1 hover:text-green-600 hover:border-green-400 transition-all">
                                            Done
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Recent purchases --}}
                <div class="bg-surface border border-line rounded-md flex flex-col">
                    <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                        <h2 class="font-semibold text-sm">Recent purchases</h2>
                        <a href="{{ route('purchases.index') }}" class="text-xs text-dim hover:text-ink transition-colors">View all →</a>
                    </div>

                    @if ($recentPurchases->isEmpty())
                        <div class="flex-1 flex flex-col items-center justify-center px-5 py-10 text-center gap-2">
                            <div class="w-8 h-8 rounded-md bg-subtle flex items-center justify-center">
                                <svg class="w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <p class="text-sm text-dim">No purchases recorded yet.</p>
                            <a href="{{ route('purchases.create') }}" class="text-xs text-dim underline hover:text-ink transition-colors">Record first purchase</a>
                        </div>
                    @else
                        <div class="divide-y divide-line">
                            @foreach ($recentPurchases as $purchase)
                                <a href="{{ route('purchases.show', $purchase) }}"
                                   class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-canvas transition-colors">
                                    <div class="flex flex-col gap-0.5 min-w-0">
                                        <span class="text-sm font-medium truncate">{{ $purchase->customer->name }}</span>
                                        <span class="text-xs text-dim">{{ $purchase->purchased_at->format('d M Y') }}</span>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        @php
                                            $sc = match($purchase->status) {
                                                'completed' => 'bg-green-50 dark:bg-green-950/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-900',
                                                'refunded'  => 'bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 border-red-200 dark:border-red-900',
                                                default     => 'bg-subtle text-dim border-line',
                                            };
                                        @endphp
                                        <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $sc }}">
                                            {{ ucfirst($purchase->status) }}
                                        </span>
                                        <span class="text-sm font-semibold">{{ config('app.currency') }}{{ number_format((float) $purchase->total_amount, 2) }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>

            {{-- Recent customers --}}
            @if ($recentCustomers->isNotEmpty())
                <div class="bg-surface border border-line rounded-md">
                    <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                        <h2 class="font-semibold text-sm">Recently added customers</h2>
                        <a href="{{ route('customers.index') }}" class="text-xs text-dim hover:text-ink transition-colors">View all →</a>
                    </div>
                    <div class="flex flex-wrap gap-px">
                        @foreach ($recentCustomers as $customer)
                            <a href="{{ route('customers.show', $customer) }}"
                               class="flex-1 min-w-48 px-5 py-3 flex items-center gap-3 hover:bg-canvas transition-colors">
                                <div class="w-8 h-8 rounded-full bg-subtle flex items-center justify-center shrink-0 text-sm font-semibold text-dim">
                                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $customer->name }}</p>
                                    <p class="text-xs text-dim">Added {{ $customer->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        @endif

    </div>
</x-app-layout>
