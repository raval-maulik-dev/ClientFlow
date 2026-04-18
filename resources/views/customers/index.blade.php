<x-app-layout>
    <x-slot name="title">Customers</x-slot>

    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Customers</h1>
                <p class="mt-1 text-sm text-dim">{{ $customers->total() }} total</p>
            </div>
            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add customer
            </a>
        </div>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="px-4 py-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        @if (session('plan_limit'))
            <div class="px-4 py-3 rounded-sm bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-sm text-amber-700 dark:text-amber-400 flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                You've reached your plan's customer limit. Upgrade your plan to add more customers.
            </div>
        @endif

        {{-- Search --}}
        <form method="GET" action="{{ route('customers.index') }}" class="flex gap-2">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name, phone or email..."
                    class="w-full pl-9 pr-4 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors"
                />
            </div>
            <button type="submit"
                    class="px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity shrink-0">
                Search
            </button>
            @if (request('search'))
                <a href="{{ route('customers.index') }}"
                   class="px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all shrink-0">
                    Clear
                </a>
            @endif
        </form>

        {{-- Table --}}
        <div class="bg-surface border border-line rounded-md overflow-hidden">
            @if ($customers->isEmpty())
                <div class="px-6 py-16 text-center flex flex-col items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-5 h-5 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    @if (request('search'))
                        <p class="text-sm text-dim">No customers found for <span class="font-medium text-ink">"{{ request('search') }}"</span></p>
                        <a href="{{ route('customers.index') }}" class="text-sm text-dim underline">Clear search</a>
                    @else
                        <p class="text-sm text-dim">No customers yet. Add your first one.</p>
                        <a href="{{ route('customers.create') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink underline">Add customer</a>
                    @endif
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden sm:table-cell">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Added</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($customers as $customer)
                            <tr class="hover:bg-canvas cursor-pointer transition-colors"
                                onclick="window.location='{{ route('customers.show', $customer) }}'">
                                <td class="px-6 py-4">
                                    <span class="font-medium">{{ $customer->name }}</span>
                                </td>
                                <td class="px-6 py-4 text-dim hidden sm:table-cell">
                                    {{ $customer->phone ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-dim hidden md:table-cell">
                                    {{ $customer->email ?? '—' }}
                                </td>
                                <td class="px-6 py-4 text-dim hidden md:table-cell">
                                    {{ $customer->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-dim">View →</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($customers->hasPages())
                    <div class="px-6 py-4 border-t border-line">
                        {{ $customers->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @endif
        </div>

    </div>
</x-app-layout>
