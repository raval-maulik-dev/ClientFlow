<x-guest-layout>
    <x-slot name="title">{{ $tenant->name }} — Products</x-slot>

    @push('meta')
        <meta name="description" content="Browse products from {{ $tenant->name }}{{ $tenant->business_type ? ', '.$tenant->business_type : '' }}.">
        <meta property="og:title" content="{{ $tenant->name }} — Products">
        <meta property="og:description" content="Browse products from {{ $tenant->name }}.">
        <meta name="robots" content="noindex, nofollow">
    @endpush

    <div class="min-h-screen flex flex-col bg-[#FDFDFC] dark:bg-[#0a0a0a]">

        {{-- Header --}}
        <header class="sticky top-0 z-50 border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC]/90 dark:bg-[#0a0a0a]/90 backdrop-blur-sm">
            <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-base font-semibold">{{ $tenant->name }}</h1>
                    @if ($tenant->business_type)
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">{{ $tenant->business_type }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                            Back to app
                        </a>
                    @elseif ($catalogCustomer)
                        <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $catalogCustomer->name }}</span>
                        <form method="POST" action="{{ route('catalog.logout', $tenant->slug) }}">
                            @csrf
                            <button type="submit" class="text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('catalog.login', $tenant->slug) }}"
                           class="text-sm px-4 py-1.5 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] hover:bg-[#f5f5f3] dark:hover:bg-[#1a1a18] transition-colors">
                            Log in
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-5xl mx-auto w-full px-6 py-10">

            {{-- Page heading --}}
            <div class="mb-8">
                <h2 class="text-2xl font-semibold tracking-tight">Products</h2>
                @if (! $showPrices && $tenant->catalog_show_prices)
                    <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                        <a href="{{ route('catalog.login', $tenant->slug) }}" class="underline hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">Log in</a>
                        to see pricing.
                    </p>
                @endif
            </div>

            @if ($products->isEmpty())
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <p class="text-[#706f6c] dark:text-[#A1A09A] text-sm">No products available at the moment.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($products as $product)
                        <a href="{{ route('catalog.product', [$tenant->slug, $product->slug]) }}"
                           class="flex flex-col rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#161615] overflow-hidden hover:shadow-md hover:border-[#c8c8c5] dark:hover:border-[#5a5a58] transition-all">

                            {{-- Product image --}}
                            @if ($product->image_path)
                                <div class="aspect-video bg-[#f5f5f3] dark:bg-[#1a1a18] overflow-hidden">
                                    <img src="{{ asset('storage/'.$product->image_path) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="aspect-video bg-[#f5f5f3] dark:bg-[#1a1a18] flex items-center justify-center">
                                    <svg class="w-10 h-10 text-[#ccc] dark:text-[#444]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                            @endif

                            {{-- Product info --}}
                            <div class="flex flex-col flex-1 p-4 gap-2">
                                <div class="flex-1">
                                    <h3 class="font-medium text-sm">{{ $product->name }}</h3>
                                    @if ($product->sku)
                                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-0.5">SKU: {{ $product->sku }}</p>
                                    @endif
                                    @if ($product->description)
                                        <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mt-2 line-clamp-3">{{ $product->description }}</p>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-[#e3e3e0] dark:border-[#3E3E3A] mt-auto">
                                    @if ($showPrices)
                                        <span class="text-base font-semibold">
                                            {{ config('app.currency') }}{{ number_format($product->price, 2) }}
                                        </span>
                                    @elseif ($tenant->catalog_show_prices)
                                        <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Log in to see price</span>
                                    @endif
                                </div>
                            </div>

                        </a>
                    @endforeach
                </div>

                @if ($products->hasPages())
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            @endif

        </main>

        <footer class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] py-6 text-center">
            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Powered by {{ config('app.name') }}</p>
        </footer>

    </div>
</x-guest-layout>
