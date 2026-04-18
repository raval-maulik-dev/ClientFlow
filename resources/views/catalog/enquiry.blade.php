<x-guest-layout>
    <x-slot name="title">Enquire about {{ $product->name }} — {{ $tenant->name }}</x-slot>

    <div class="min-h-screen flex flex-col bg-[#FDFDFC] dark:bg-[#0a0a0a]">

        {{-- Header --}}
        <header class="border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div class="max-w-md mx-auto px-6 py-4 flex items-center justify-between">
                <a href="{{ route('catalog.show', $tenant->slug) }}"
                   class="text-base font-semibold hover:opacity-80 transition-opacity">
                    {{ $tenant->name }}
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-sm">

                <div class="mb-6">
                    <a href="{{ route('catalog.product', [$tenant->slug, $product->slug]) }}"
                       class="inline-flex items-center gap-1.5 text-sm text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors mb-4">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back
                    </a>
                    <h1 class="text-2xl font-semibold tracking-tight">Send enquiry</h1>
                    <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">About: <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">{{ $product->name }}</span></p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 px-4 py-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900 rounded-md text-sm text-red-700 dark:text-red-400">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('catalog.enquiry.store', [$tenant->slug, $product->slug]) }}" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="message" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Your message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            required
                            autofocus
                            placeholder="Tell us what you'd like to know…"
                            class="w-full px-3 py-2 bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC] focus:ring-1 focus:ring-[#1b1b18] dark:focus:ring-[#EDEDEC] resize-none transition-colors"
                        >{{ old('message') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full px-4 py-2.5 bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] text-sm font-medium rounded-sm hover:bg-[#3a3a36] dark:hover:bg-[#d4d4cf] transition-colors"
                    >
                        Send enquiry
                    </button>
                </form>

            </div>
        </main>

    </div>
</x-guest-layout>
