<x-app-layout>
    <x-slot name="title">Schedule Follow-up</x-slot>

    <div class="max-w-2xl mx-auto px-6 py-8 flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <a href="{{ route('follow-ups.index') }}" class="inline-flex items-center gap-1.5 text-sm text-dim hover:text-ink transition-colors mb-4">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Follow-ups
            </a>
            <h1 class="text-2xl font-semibold tracking-tight">Schedule follow-up</h1>
        </div>

        <form method="POST" action="{{ route('follow-ups.store') }}" class="flex flex-col gap-6">
            @csrf

            @if ($selectedCustomerId)
                <input type="hidden" name="redirect_to" value="customer">
            @endif

            <div class="bg-surface border border-line rounded-md p-6 flex flex-col gap-5">

                <div class="flex flex-col gap-1.5">
                    <x-label for="customer_id" value="Customer *" />
                    <select id="customer_id" name="customer_id" required
                            class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                        <option value="">Select a customer</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                @selected(old('customer_id', $selectedCustomerId) == $customer->id)>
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
                            <option value="call"     @selected(old('type', 'call') === 'call')>Call</option>
                            <option value="email"    @selected(old('type') === 'email')>Email</option>
                            <option value="whatsapp" @selected(old('type') === 'whatsapp')>WhatsApp</option>
                            <option value="meeting"  @selected(old('type') === 'meeting')>Meeting</option>
                            <option value="other"    @selected(old('type') === 'other')>Other</option>
                        </select>
                        <x-input-error for="type" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <x-label for="due_at" value="Due date & time *" />
                        <x-input id="due_at" type="datetime-local" name="due_at"
                                 :value="old('due_at')" required />
                        <x-input-error for="due_at" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="user_id" value="Assign to" />
                    <select id="user_id" name="user_id"
                            class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink transition-colors">
                        <option value="">Unassigned</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error for="user_id" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <x-label for="notes" value="Notes" />
                    <textarea id="notes" name="notes" rows="3"
                              placeholder="What to discuss, context, reminders..."
                              class="w-full px-3 py-2 bg-input-bg border border-line rounded-sm text-sm text-ink placeholder-dim focus:outline-none focus:border-ink focus:ring-1 focus:ring-ink resize-none transition-colors"
                    >{{ old('notes') }}</textarea>
                    <x-input-error for="notes" />
                </div>
            </div>

            <div class="flex items-center gap-3">
                <x-button>Schedule follow-up</x-button>
                <a href="{{ route('follow-ups.index') }}" class="text-sm text-dim hover:text-ink transition-colors">Cancel</a>
            </div>
        </form>

    </div>
</x-app-layout>
