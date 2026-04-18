@use('Illuminate\Support\Facades\Storage')
<x-app-layout>
    <x-slot name="title">Products</x-slot>

    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Products</h1>
                <div class="mt-1 flex items-center gap-3">
                    <p class="text-sm text-dim">{{ $products->total() }} total</p>
                    @if ($activeProductCount > 0)
                        <a href="{{ $catalogUrl }}" target="_blank"
                           class="inline-flex items-center gap-1 text-xs text-green-600 dark:text-green-400 hover:underline">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            {{ $activeProductCount }} live in catalog
                        </a>
                    @endif
                </div>
            </div>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add product
            </a>
        </div>

        {{-- Flash message --}}
        @if (session('success'))
            <div class="px-4 py-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap gap-2">
            <div class="relative flex-1 min-w-48">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name or SKU..."
                    class="w-full pl-9 pr-4 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors"
                />
            </div>
            <select name="status"
                    class="px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button type="submit"
                    class="px-4 py-2 bg-ink text-ink-fg rounded-sm text-sm font-medium hover:opacity-90 transition-opacity shrink-0">
                Search
            </button>
            @if (request('search') || request('status'))
                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all shrink-0">
                    Clear
                </a>
            @endif
        </form>

        {{-- Table --}}
        <div class="bg-surface border border-line rounded-md overflow-hidden">
            @if ($products->isEmpty())
                <div class="px-6 py-16 text-center flex flex-col items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-subtle flex items-center justify-center">
                        <svg class="w-5 h-5 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    @if (request('search') || request('status'))
                        <p class="text-sm text-dim">No products found matching your filters.</p>
                        <a href="{{ route('products.index') }}" class="text-sm text-dim underline">Clear filters</a>
                    @else
                        <p class="text-sm text-dim">No products yet. Add your first one.</p>
                        <a href="{{ route('products.create') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink underline">Add product</a>
                    @endif
                </div>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-6 py-3 w-12"></th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden sm:table-cell">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-dim uppercase tracking-wider hidden md:table-cell">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($products as $product)
                            <tr class="hover:bg-canvas cursor-pointer transition-colors"
                                onclick="window.location='{{ route('products.show', $product) }}'">
                                <td class="pl-6 py-4 pr-0">
                                    <div class="w-10 h-10 rounded-sm border border-line overflow-hidden bg-subtle shrink-0 flex items-center justify-center">
                                        @if ($product->image_path)
                                            <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                                        @else
                                            <svg class="w-5 h-5 text-dim/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-medium">{{ $product->name }}</span>
                                </td>
                                <td class="px-6 py-4 text-dim hidden sm:table-cell">
                                    {{ $product->sku ?? '—' }}
                                </td>
                                <td class="px-6 py-4 hidden md:table-cell">
                                    {{ config('app.currency') }}{{ number_format((float) $product->price, 2) }}
                                </td>
                                <td class="px-6 py-4 hidden md:table-cell">
                                    <x-product-status-badge :status="$product->status" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-xs text-dim">View →</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($products->hasPages())
                    <div class="px-6 py-4 border-t border-line">
                        {{ $products->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @endif
        </div>

    </div>
</x-app-layout>
