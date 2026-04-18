<x-app-layout>
    <x-slot name="title">Business Settings</x-slot>

    <div class="max-w-2xl mx-auto px-6 py-8 flex flex-col gap-6" x-data="{ copied: false }">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Business Settings</h1>
            <p class="mt-1 text-sm text-dim">Update your business profile information.</p>
        </div>

        {{-- Success flash --}}
        @if (session('success'))
            <div class="flex items-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 rounded-md text-sm text-green-700 dark:text-green-400">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Product Catalog --}}
        <div class="bg-surface border border-line rounded-md p-6 flex flex-col gap-5">
            <div>
                <h2 class="text-sm font-semibold">Product catalog</h2>
                <p class="mt-1 text-sm text-dim">Share this link with your customers so they can browse your active products.</p>
            </div>

            {{-- Catalog URL --}}
            <div class="flex flex-col gap-1.5">
                <x-label value="Catalog link" />
                <div class="flex items-center gap-2">
                    <input
                        type="text"
                        readonly
                        value="{{ $catalogUrl }}"
                        class="flex-1 px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none select-all"
                        onclick="this.select()"
                    />
                    <button
                        type="button"
                        x-on:click="navigator.clipboard.writeText('{{ $catalogUrl }}'); copied = true; setTimeout(() => copied = false, 2000)"
                        class="shrink-0 px-3 py-2 text-sm border border-line rounded-sm bg-surface hover:bg-[#f5f5f3] dark:hover:bg-[#1a1a18] transition-colors"
                        x-text="copied ? 'Copied!' : 'Copy'"
                    >Copy</button>
                    <a href="{{ $catalogUrl }}" target="_blank"
                       class="shrink-0 px-3 py-2 text-sm border border-line rounded-sm bg-surface hover:bg-[#f5f5f3] dark:hover:bg-[#1a1a18] transition-colors">
                        Open
                    </a>
                </div>
            </div>

            {{-- QR Code --}}
            <div class="flex flex-col gap-2">
                <x-label value="QR code" />
                <div class="flex items-center gap-4">
                    <div class="w-24 h-24 shrink-0 bg-white rounded-md p-1.5 border border-line">
                        {!! $catalogQrCode !!}
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <p class="text-sm text-dim">Scan or download to share your catalog.</p>
                        <a
                            href="data:image/svg+xml;charset=utf-8,{{ rawurlencode($catalogQrCode) }}"
                            download="catalog-qr-{{ $tenant->slug }}.svg"
                            class="inline-flex items-center gap-1.5 text-sm underline hover:text-ink transition-colors text-dim"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Download SVG
                        </a>
                    </div>
                </div>
            </div>

            {{-- Price visibility toggle --}}
            <form method="POST" action="{{ route('settings.catalog.update') }}" class="flex items-center justify-between gap-4 pt-5 border-t border-line">
                @csrf
                @method('PATCH')

                <div>
                    <p class="text-sm font-medium">Show prices to logged-in visitors</p>
                    <p class="text-xs text-dim mt-0.5">Guests will see a "Log in to see price" prompt.</p>
                </div>

                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="hidden" name="catalog_show_prices" value="0">
                    <input
                        type="checkbox"
                        name="catalog_show_prices"
                        value="1"
                        class="sr-only peer"
                        {{ $tenant->catalog_show_prices ? 'checked' : '' }}
                        onchange="this.closest('form').submit()"
                    >
                    <div class="w-10 h-6 bg-[#e3e3e0] dark:bg-[#3E3E3A] peer-checked:bg-ink rounded-full transition-colors"></div>
                    <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-4"></div>
                </label>
            </form>
        </div>

        {{-- Form --}}
        <div class="bg-surface border border-line rounded-md p-6">
            <form method="POST" action="{{ route('settings.update') }}" class="flex flex-col gap-5"
                  x-data="{ loading: false }" @submit="loading = true">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-5">
                    <h2 class="text-sm font-semibold">Business profile</h2>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="name" value="Business name *" />
                        <x-input id="name" type="text" name="name" :value="old('name', $tenant->name)" required autofocus />
                        <x-input-error for="name" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="email" value="Business email *" />
                        <x-input id="email" type="email" name="email" :value="old('email', $tenant->email)" required />
                        <x-input-error for="email" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-1.5">
                            <x-label for="business_type" value="Business type" />
                            <x-input id="business_type" type="text" name="business_type"
                                     :value="old('business_type', $tenant->business_type)"
                                     placeholder="e.g. Retail, Services…" />
                            <x-input-error for="business_type" />
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <x-label for="business_phone" value="Business phone" />
                            <x-input id="business_phone" type="tel" name="business_phone"
                                     :value="old('business_phone', $tenant->business_phone)" />
                            <x-input-error for="business_phone" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="business_address" value="Business address" />
                        <textarea
                            id="business_address"
                            name="business_address"
                            rows="3"
                            placeholder="Street, city, postcode…"
                            class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink resize-none transition-colors"
                        >{{ old('business_address', $tenant->business_address) }}</textarea>
                        <x-input-error for="business_address" />
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2 border-t border-line">
                    <x-button :disabled="false" x-bind:disabled="loading" x-text="loading ? 'Saving…' : 'Save changes'">Save changes</x-button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
