<x-guest-layout>
    <x-slot name="title">{{ $product->name }} — {{ $tenant->name }}</x-slot>

    @push('meta')
        <meta name="description" content="{{ $product->description ? \Illuminate\Support\Str::limit($product->description, 160) : $product->name.' from '.$tenant->name }}">
        <meta property="og:title" content="{{ $product->name }} — {{ $tenant->name }}">
        <meta property="og:description" content="{{ $product->description ? \Illuminate\Support\Str::limit(strip_tags($product->description), 160) : $product->name.' from '.$tenant->name }}">
        <meta property="og:url" content="{{ route('catalog.product', [$tenant->slug, $product->slug]) }}">
        @if ($product->image_path)
            <meta property="og:image" content="{{ asset('storage/'.$product->image_path) }}">
        @endif
        <meta name="robots" content="noindex, nofollow">
    @endpush

    <div class="min-h-screen flex flex-col bg-[#FDFDFC] dark:bg-[#0a0a0a]">

        {{-- Header --}}
        <header class="sticky top-0 z-50 border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC]/90 dark:bg-[#0a0a0a]/90 backdrop-blur-sm">
            <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <a href="{{ route('catalog.show', $tenant->slug) }}"
                       class="text-base font-semibold hover:opacity-80 transition-opacity">
                        {{ $tenant->name }}
                    </a>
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

            @if (session('enquiry_sent'))
                <div class="mb-6 flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 rounded-md text-sm text-green-700 dark:text-green-400">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Your enquiry has been sent! We'll be in touch soon.
                </div>
            @endif

            {{-- Breadcrumb --}}
            <nav class="mb-6 flex items-center gap-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                <a href="{{ route('catalog.show', $tenant->slug) }}"
                   class="hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">Products</a>
                <span>/</span>
                <span class="text-[#1b1b18] dark:text-[#EDEDEC]">{{ $product->name }}</span>
            </nav>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                {{-- Image --}}
                <div class="rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] overflow-hidden bg-[#f5f5f3] dark:bg-[#1a1a18] aspect-square flex items-center justify-center">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/'.$product->image_path) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <svg class="w-16 h-16 text-[#ccc] dark:text-[#444]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    @endif
                </div>

                {{-- Details --}}
                <div class="flex flex-col gap-5">
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight">{{ $product->name }}</h1>
                        @if ($product->sku)
                            <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">SKU: {{ $product->sku }}</p>
                        @endif
                    </div>

                    {{-- Price --}}
                    <div class="py-4 border-y border-[#e3e3e0] dark:border-[#3E3E3A]">
                        @if ($showPrices)
                            <span class="text-2xl font-bold">{{ config('app.currency') }}{{ number_format($product->price, 2) }}</span>
                        @elseif ($tenant->catalog_show_prices)
                            <div class="flex items-center gap-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>
                                    <a href="{{ route('catalog.login', $tenant->slug) }}" class="underline hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">Log in</a>
                                    to see pricing
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Description --}}
                    @if ($product->description)
                        <div class="prose prose-sm dark:prose-invert max-w-none text-[#706f6c] dark:text-[#A1A09A]">
                            <p>{{ $product->description }}</p>
                        </div>
                    @endif

                    {{-- Actions --}}
                    @if ($catalogCustomer)
                        <div class="flex flex-col gap-3 pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">

                            {{-- Enquire --}}
                            <a href="{{ route('catalog.enquiry.create', [$tenant->slug, $product->slug]) }}"
                               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] text-sm font-medium rounded-sm hover:bg-[#3a3a36] dark:hover:bg-[#d4d4cf] transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                Send enquiry
                            </a>

                            <div class="grid grid-cols-2 gap-3">
                                {{-- Contact business --}}
                                @if ($tenant->business_phone)
                                    <a href="tel:{{ $tenant->business_phone }}"
                                       class="flex items-center justify-center gap-2 px-4 py-2.5 border border-[#e3e3e0] dark:border-[#3E3E3A] text-sm font-medium rounded-sm hover:bg-[#f5f5f3] dark:hover:bg-[#1a1a18] transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        Call
                                    </a>
                                @endif

                                {{-- WhatsApp --}}
                                @if ($tenant->business_phone)
                                    @php
                                        $waNumber = preg_replace('/\D/', '', $tenant->business_phone);
                                        $productUrl = route('catalog.product', [$tenant->slug, $product->slug]);
                                        $description = $product->description ? "\n" . \Illuminate\Support\Str::limit(strip_tags($product->description), 100) : '';
                                        $waMessage = urlencode("Hi, I'm {$catalogCustomer->name}. I'm interested in: {$product->name}{$description}\n\nView product: {$productUrl}");
                                    @endphp
                                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="flex items-center justify-center gap-2 px-4 py-2.5 border border-[#e3e3e0] dark:border-[#3E3E3A] text-sm font-medium rounded-sm hover:bg-[#f5f5f3] dark:hover:bg-[#1a1a18] transition-colors">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                        WhatsApp
                                    </a>
                                @endif
                            </div>

                            {{-- Share --}}
                            <button
                                type="button"
                                onclick="if(navigator.share){navigator.share({title:'{{ addslashes($product->name) }}',url:window.location.href})}else{navigator.clipboard.writeText(window.location.href);this.textContent='Link copied!';setTimeout(()=>this.textContent='Share link',2000)}"
                                class="flex items-center justify-center gap-2 w-full px-4 py-2 text-sm text-[#706f6c] dark:text-[#A1A09A] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm hover:bg-[#f5f5f3] dark:hover:bg-[#1a1a18] transition-colors"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                                Share link
                            </button>

                        </div>
                    @else
                        {{-- CTA for guests --}}
                        <div class="pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-3">
                                <a href="{{ route('catalog.login', $tenant->slug) }}" class="underline text-[#1b1b18] dark:text-[#EDEDEC] hover:opacity-80 transition-opacity">Log in</a>
                                or
                                <a href="{{ route('catalog.register', $tenant->slug) }}" class="underline text-[#1b1b18] dark:text-[#EDEDEC] hover:opacity-80 transition-opacity">register</a>
                                to enquire, call, or WhatsApp about this product.
                            </p>
                        </div>
                    @endif

                    {{-- Back link --}}
                    <div class="mt-auto pt-4">
                        <a href="{{ route('catalog.show', $tenant->slug) }}"
                           class="inline-flex items-center gap-1.5 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            All products
                        </a>
                    </div>
                </div>

            </div>

        </main>

        <footer class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] py-6 text-center">
            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Powered by {{ config('app.name') }}</p>
        </footer>

    </div>
</x-guest-layout>
