<x-app-layout>
    <x-slot name="title">Edit {{ $customer->name }}</x-slot>

    <div class="max-w-2xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('customers.show', $customer) }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                {{ $customer->name }}
            </a>
            <h1 class="text-2xl font-semibold tracking-tight">Edit customer</h1>
        </div>

        {{-- Form --}}
        <div class="bg-surface border border-line rounded-md p-6">
            <form method="POST" action="{{ route('customers.update', $customer) }}" class="flex flex-col gap-5"
                  x-data="{ loading: false }" @submit="loading = true">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-1.5">
                    <x-label for="name" value="Full name *" />
                    <x-input id="name" type="text" name="name" :value="old('name', $customer->name)" required autofocus />
                    <x-input-error for="name" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <x-label for="phone" value="Phone (WhatsApp)" />
                        <x-input id="phone" type="tel" name="phone" :value="old('phone', $customer->phone)" />
                        <x-input-error for="phone" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="email" value="Email address" />
                        <x-input id="email" type="email" name="email" :value="old('email', $customer->email)" />
                        <x-input-error for="email" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="notes" value="Notes" />
                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        placeholder="Any notes about this customer..."
                        class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink resize-none transition-colors"
                    >{{ old('notes', $customer->notes) }}</textarea>
                    <x-input-error for="notes" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-button :disabled="false" x-bind:disabled="loading" x-text="loading ? 'Saving…' : 'Save changes'">Save changes</x-button>
                    <a href="{{ route('customers.show', $customer) }}"
                       class="text-sm text-dim hover:text-ink transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
