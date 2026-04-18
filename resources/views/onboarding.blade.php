<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-canvas px-4">

        {{-- Logo --}}
        <a href="/" class="flex flex-col items-center gap-2 mb-8">
            <div class="w-10 h-10 rounded-md bg-ink flex items-center justify-center">
                <svg class="w-6 h-6 text-ink-fg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <span class="font-semibold text-lg tracking-tight text-ink">ClientFlow</span>
        </a>

        {{-- Card --}}
        <div class="w-full max-w-lg bg-surface border border-line rounded-md px-8 py-8">

            <div class="mb-6">
                <h1 class="text-xl font-semibold tracking-tight">Tell us about your business</h1>
                <p class="mt-1 text-sm text-dim">This helps personalise ClientFlow for you. Takes less than a minute.</p>
            </div>

            <x-validation-errors class="mb-4 p-3 rounded-sm bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900" />

            <form method="POST" action="{{ route('onboarding.store') }}" class="flex flex-col gap-5"
                  x-data="{ loading: false }" @submit="loading = true">
                @csrf

                {{-- Business name --}}
                <div class="flex flex-col gap-1.5">
                    <x-label for="business_name" value="Business name" />
                    <x-input
                        id="business_name"
                        type="text"
                        name="business_name"
                        :value="old('business_name')"
                        required
                        autofocus
                        placeholder="e.g. Jane's Boutique"
                    />
                </div>

                {{-- Business type --}}
                <div class="flex flex-col gap-1.5">
                    <x-label for="business_type" value="Business type" />
                    <select
                        id="business_type"
                        name="business_type"
                        required
                        class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors"
                    >
                        <option value="" disabled {{ old('business_type') ? '' : 'selected' }}>Select your business type</option>
                        @foreach ([
                            'Retail' => 'Retail',
                            'Services' => 'Services',
                            'Food & Beverage' => 'Food & Beverage',
                            'Health & Beauty' => 'Health & Beauty',
                            'Freelance' => 'Freelance',
                            'Other' => 'Other',
                        ] as $value => $label)
                            <option value="{{ $value }}" {{ old('business_type') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Business phone --}}
                <div class="flex flex-col gap-1.5">
                    <x-label for="business_phone" value="Business phone (WhatsApp)" />
                    <x-input
                        id="business_phone"
                        type="tel"
                        name="business_phone"
                        :value="old('business_phone')"
                        required
                        placeholder="e.g. +1 234 567 8900"
                    />
                    <p class="text-xs text-dim">Used to send WhatsApp follow-ups to your customers.</p>
                </div>

                {{-- Business address --}}
                <div class="flex flex-col gap-1.5">
                    <x-label for="business_address" value="Business address" />
                    <textarea
                        id="business_address"
                        name="business_address"
                        required
                        rows="3"
                        placeholder="e.g. 123 Main St, New York, NY 10001"
                        class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink resize-none transition-colors"
                    >{{ old('business_address') }}</textarea>
                </div>

                <x-button class="w-full mt-1" x-bind:disabled="loading" x-text="loading ? 'Setting up…' : 'Set up my account →'">
                    Set up my account →
                </x-button>
            </form>
        </div>

        <p class="mt-4 text-xs text-dim">
            You can update these details anytime from your profile settings.
        </p>
    </div>
</x-guest-layout>
