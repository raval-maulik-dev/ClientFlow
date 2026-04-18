<x-app-layout>
    <x-slot name="title">Purchase #{{ $purchase->id }}</x-slot>

    <div class="max-w-4xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Purchases
            </a>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight">Purchase #{{ $purchase->id }}</h1>
                    <p class="mt-1 text-sm text-dim">{{ $purchase->purchased_at->format('d M Y') }}</p>
                </div>
                <a href="{{ route('purchases.edit', $purchase) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all">
                    Edit
                </a>
            </div>
        </div>

        {{-- Flash --}}
        @if (session('success'))
            <div class="px-4 py-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Sidebar --}}
            <div class="lg:col-span-1 flex flex-col gap-4">
                <div class="bg-surface border border-line rounded-md p-5 flex flex-col gap-4">
                    <h2 class="font-semibold text-sm">Details</h2>
                    <dl class="flex flex-col gap-3">
                        <div>
                            <dt class="text-xs text-dim mb-0.5">Customer</dt>
                            <dd class="text-sm">
                                <a href="{{ route('customers.show', $purchase->customer) }}"
                                   class="font-medium hover:underline">{{ $purchase->customer->name }}</a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-dim mb-0.5">Status</dt>
                            <dd>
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
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-dim mb-0.5">Total</dt>
                            <dd class="text-lg font-semibold">{{ config('app.currency') }}{{ number_format((float) $purchase->total_amount, 2) }}</dd>
                        </div>
                        @if ($purchase->notes)
                            <div>
                                <dt class="text-xs text-dim mb-0.5">Notes</dt>
                                <dd class="text-sm leading-relaxed">{{ $purchase->notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Danger zone --}}
                <div x-data="{ confirmDelete: false }" class="bg-surface border border-red-200 dark:border-red-900/50 rounded-md p-5">
                    <h2 class="font-semibold text-sm text-red-600 dark:text-red-400 mb-3">Danger zone</h2>
                    <button type="button" @click="confirmDelete = true"
                            class="text-sm text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 underline transition-colors">
                        Delete purchase
                    </button>

                    <div x-show="confirmDelete" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div class="absolute inset-0 bg-black/50" @click="confirmDelete = false"></div>
                        <div class="relative bg-surface border border-line rounded-md p-6 max-w-sm w-full shadow-xl"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95">
                            <div class="flex items-start gap-3 mb-4">
                                <div class="w-9 h-9 rounded-md bg-red-50 dark:bg-red-950/30 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-sm">Delete purchase #{{ $purchase->id }}?</h3>
                                    <p class="mt-1 text-sm text-dim">This will permanently remove the purchase and all its line items. This cannot be undone.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 justify-end">
                                <button type="button" @click="confirmDelete = false"
                                        class="px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all">
                                    Cancel
                                </button>
                                <form method="POST" action="{{ route('purchases.destroy', $purchase) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-4 py-2 bg-red-600 text-white rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                                        Delete purchase
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Line items --}}
            <div class="lg:col-span-2">
                <div class="bg-surface border border-line rounded-md overflow-hidden">
                    <div class="px-5 py-4 border-b border-line">
                        <h2 class="font-semibold text-sm">Items ({{ $purchase->items->count() }})</h2>
                    </div>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-line">
                                <th class="px-5 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider">Product</th>
                                <th class="px-5 py-3 text-right text-xs font-medium text-dim uppercase tracking-wider">Qty</th>
                                <th class="px-5 py-3 text-right text-xs font-medium text-dim uppercase tracking-wider">Unit price</th>
                                <th class="px-5 py-3 text-right text-xs font-medium text-dim uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($purchase->items as $item)
                                <tr>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('products.show', $item->product) }}"
                                           class="font-medium hover:underline">{{ $item->product->name }}</a>
                                    </td>
                                    <td class="px-5 py-4 text-right text-dim">{{ $item->quantity }}</td>
                                    <td class="px-5 py-4 text-right text-dim">{{ config('app.currency') }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="px-5 py-4 text-right font-medium">{{ config('app.currency') }}{{ number_format((float) $item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-line bg-subtle">
                                <td colspan="3" class="px-5 py-4 text-right text-sm font-medium">Total</td>
                                <td class="px-5 py-4 text-right text-base font-semibold">{{ config('app.currency') }}{{ number_format((float) $purchase->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
