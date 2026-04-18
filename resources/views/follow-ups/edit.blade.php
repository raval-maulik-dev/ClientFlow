<x-app-layout>
    <x-slot name="title">Edit Follow-up</x-slot>

    <div class="max-w-2xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('follow-ups.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Follow-ups
            </a>
            <h1 class="text-2xl font-semibold tracking-tight">Edit follow-up</h1>
        </div>

        <form method="POST" action="{{ route('follow-ups.update', $followUp) }}" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            <div class="bg-surface border border-line rounded-md p-6 flex flex-col gap-5">

                <div class="flex flex-col gap-1.5">
                    <x-label for="customer_id" value="Customer *" />
                    <select id="customer_id" name="customer_id" required
                            class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                @selected(old('customer_id', $followUp->customer_id) == $customer->id)>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error for="customer_id" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="flex flex-col gap-1.5">
                        <x-label for="type" value="Type *" />
                        <select id="type" name="type"
                                class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                            <option value="call"     @selected(old('type', $followUp->type) === 'call')>Call</option>
                            <option value="email"    @selected(old('type', $followUp->type) === 'email')>Email</option>
                            <option value="whatsapp" @selected(old('type', $followUp->type) === 'whatsapp')>WhatsApp</option>
                            <option value="meeting"  @selected(old('type', $followUp->type) === 'meeting')>Meeting</option>
                            <option value="other"    @selected(old('type', $followUp->type) === 'other')>Other</option>
                        </select>
                        <x-input-error for="type" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="due_at" value="Due date & time *" />
                        <x-input id="due_at" type="datetime-local" name="due_at"
                                 :value="old('due_at', $followUp->due_at->format('Y-m-d\TH:i'))" required />
                        <x-input-error for="due_at" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="user_id" value="Assign to" />
                    <select id="user_id" name="user_id"
                            class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                        <option value="">Unassigned</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $followUp->user_id) == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error for="user_id" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="notes" value="Notes" />
                    <textarea id="notes" name="notes" rows="3"
                              class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink resize-none transition-colors"
                    >{{ old('notes', $followUp->notes) }}</textarea>
                    <x-input-error for="notes" />
                </div>
            </div>

            {{-- Danger zone --}}
            <div x-data="{ confirmDelete: false }" class="bg-surface border border-red-200 dark:border-red-900/50 rounded-md p-5">
                <h2 class="font-semibold text-sm text-red-600 dark:text-red-400 mb-3">Danger zone</h2>
                <button type="button" @click="confirmDelete = true"
                        class="text-sm text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 underline transition-colors">
                    Delete follow-up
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
                                <h3 class="font-semibold text-sm">Delete this follow-up?</h3>
                                <p class="mt-1 text-sm text-dim">This cannot be undone.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 justify-end">
                            <button type="button" @click="confirmDelete = false"
                                    class="px-4 py-2 border border-line text-dim rounded-sm text-sm font-medium hover:text-ink hover:border-ink transition-all">
                                Cancel
                            </button>
                            <form method="POST" action="{{ route('follow-ups.destroy', $followUp) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2 bg-red-600 text-white rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <x-button>Save changes</x-button>
                <a href="{{ route('follow-ups.index') }}" class="text-sm text-dim hover:text-ink transition-colors">Cancel</a>
            </div>
        </form>

    </div>
</x-app-layout>
