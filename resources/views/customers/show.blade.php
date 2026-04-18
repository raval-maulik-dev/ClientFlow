<x-app-layout>
    <x-slot name="title">{{ $customer->name }}</x-slot>

    <div class="max-w-4xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('customers.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Customers
            </a>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight">{{ $customer->name }}</h1>
                    <p class="mt-1 text-sm text-dim">Added {{ $customer->created_at->format('d M Y') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @if ($customer->phone)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $customer->phone) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-[#25D366] text-white rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('customers.edit', $customer) }}"
                       class="inline-flex items-center gap-2 px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all">
                        Edit
                    </a>
                </div>
            </div>
        </div>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="px-4 py-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Contact details --}}
            <div class="lg:col-span-1 flex flex-col gap-4">
                <div class="bg-surface border border-line rounded-md p-5 flex flex-col gap-4">
                    <h2 class="font-semibold text-sm">Contact details</h2>

                    <dl class="flex flex-col gap-3">
                        <div>
                            <dt class="text-xs text-dim mb-0.5">Phone</dt>
                            <dd class="text-sm">{{ $customer->phone ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-dim mb-0.5">Email</dt>
                            <dd class="text-sm">{{ $customer->email ?? '—' }}</dd>
                        </div>
                        @if ($customer->notes)
                            <div>
                                <dt class="text-xs text-dim mb-0.5">Notes</dt>
                                <dd class="text-sm leading-relaxed">{{ $customer->notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Danger zone --}}
                <div x-data="{ confirmDelete: false }" class="bg-surface border border-red-200 dark:border-red-900/50 rounded-md p-5">
                    <h2 class="font-semibold text-sm text-red-600 dark:text-red-400 mb-3">Danger zone</h2>
                    <button type="button"
                            @click="confirmDelete = true"
                            class="text-sm text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 underline transition-colors">
                        Delete customer
                    </button>

                    {{-- Delete confirmation modal --}}
                    <div x-show="confirmDelete"
                         x-cloak
                         class="fixed inset-0 z-50 flex items-center justify-center p-4">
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
                                    <h3 class="font-semibold text-sm">Delete {{ $customer->name }}?</h3>
                                    <p class="mt-1 text-sm text-dim">This will permanently remove the customer and all associated data. This cannot be undone.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 justify-end">
                                <button type="button"
                                        @click="confirmDelete = false"
                                        class="px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all">
                                    Cancel
                                </button>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-4 py-2 bg-red-600 text-white rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                                        Delete customer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Activity panels --}}
            <div class="lg:col-span-2 flex flex-col gap-4">
                <div class="bg-surface border border-line rounded-md">
                    <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                        <h2 class="font-semibold text-sm">Purchase history</h2>
                        <a href="{{ route('purchases.create', ['customer_id' => $customer->id]) }}"
                           class="inline-flex items-center gap-1.5 text-xs text-dim border border-line rounded-sm px-2.5 py-1 hover:text-ink hover:border-ink transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Record purchase
                        </a>
                    </div>
                    @if ($purchases->isEmpty())
                        <div class="px-5 py-10 text-center text-sm text-dim">
                            No purchases recorded yet.
                        </div>
                    @else
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-line">
                                @foreach ($purchases as $purchase)
                                    <tr class="hover:bg-canvas cursor-pointer transition-colors"
                                        onclick="window.location='{{ route('purchases.show', $purchase) }}'">
                                        <td class="px-5 py-3">
                                            <span class="font-medium">{{ $purchase->purchased_at->format('d M Y') }}</span>
                                        </td>
                                        <td class="px-5 py-3 text-dim">{{ $purchase->items->count() }} item{{ $purchase->items->count() !== 1 ? 's' : '' }}</td>
                                        <td class="px-5 py-3 text-right font-medium">{{ config('app.currency') }}{{ number_format((float) $purchase->total_amount, 2) }}</td>
                                        <td class="px-5 py-3 text-right">
                                            @php
                                                $sc = match($purchase->status) {
                                                    'completed' => 'bg-green-50 dark:bg-green-950/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-900',
                                                    'refunded'  => 'bg-red-50 dark:bg-red-950/30 text-red-700 dark:text-red-400 border-red-200 dark:border-red-900',
                                                    default     => 'bg-subtle text-dim border-line',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium border {{ $sc }}">
                                                {{ ucfirst($purchase->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-5 py-3 border-t border-line flex justify-between items-center">
                            <span class="text-xs text-dim">{{ $purchases->count() }} purchase{{ $purchases->count() !== 1 ? 's' : '' }}</span>
                            <span class="text-sm font-semibold">{{ config('app.currency') }}{{ number_format($purchases->sum('total_amount'), 2) }} total</span>
                        </div>
                    @endif
                </div>

                <div class="bg-surface border border-line rounded-md">
                    <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                        <h2 class="font-semibold text-sm">Follow-ups</h2>
                        <a href="{{ route('follow-ups.create', ['customer_id' => $customer->id]) }}"
                           class="inline-flex items-center gap-1.5 text-xs text-dim border border-line rounded-sm px-2.5 py-1 hover:text-ink hover:border-ink transition-all">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Schedule follow-up
                        </a>
                    </div>
                    @php $pendingFollowUps = $followUps->where('status', 'pending'); @endphp
                    @if ($followUps->isEmpty())
                        <div class="px-5 py-10 text-center text-sm text-dim">
                            No follow-ups scheduled yet.
                        </div>
                    @else
                        <div class="divide-y divide-line">
                            @foreach ($pendingFollowUps as $followUp)
                                <div class="px-5 py-3 flex items-start justify-between gap-3">
                                    <div class="flex flex-col gap-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            @include('follow-ups._type-badge', ['type' => $followUp->type])
                                            @if ($followUp->isOverdue())
                                                <span class="text-xs text-red-500 dark:text-red-400 font-medium">Overdue</span>
                                            @endif
                                        </div>
                                        <span class="text-xs text-dim">{{ $followUp->due_at->format('d M Y, H:i') }}</span>
                                        @if ($followUp->notes)
                                            <p class="text-xs text-dim truncate">{{ $followUp->notes }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <form method="POST" action="{{ route('follow-ups.complete', $followUp) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="text-xs text-dim border border-line rounded-sm px-2 py-1 hover:text-green-600 hover:border-green-400 transition-all">
                                                Done
                                            </button>
                                        </form>
                                        <a href="{{ route('follow-ups.edit', $followUp) }}"
                                           class="text-xs text-dim hover:text-ink transition-colors">Edit</a>
                                    </div>
                                </div>
                            @endforeach
                            @if ($followUps->where('status', '!=', 'pending')->isNotEmpty())
                                <div x-data="{ showHistory: false }">
                                    <button type="button" @click="showHistory = !showHistory"
                                            class="w-full px-5 py-2.5 text-left text-xs text-dim hover:text-ink transition-colors flex items-center gap-1">
                                        <svg class="w-3 h-3 transition-transform" :class="showHistory ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                        History ({{ $followUps->where('status', '!=', 'pending')->count() }})
                                    </button>
                                    <div x-show="showHistory" x-cloak class="divide-y divide-line border-t border-line">
                                        @foreach ($followUps->where('status', '!=', 'pending') as $followUp)
                                            <div class="px-5 py-3 flex items-center justify-between gap-3 opacity-60">
                                                <div class="flex items-center gap-2">
                                                    @include('follow-ups._type-badge', ['type' => $followUp->type])
                                                    @include('follow-ups._status-badge', ['status' => $followUp->status])
                                                    <span class="text-xs text-dim">{{ $followUp->due_at->format('d M Y') }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
