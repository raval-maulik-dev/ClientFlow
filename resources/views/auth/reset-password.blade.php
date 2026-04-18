<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-6">
            <h1 class="text-xl font-semibold tracking-tight">Choose a new password</h1>
            <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">Make it strong and memorable.</p>
        </div>

        <x-validation-errors class="mb-4 p-3 rounded-sm bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-4">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="flex flex-col gap-1.5">
                <x-label for="email" value="{{ __('Email address') }}" />
                <x-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" placeholder="you@example.com" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="password" value="{{ __('New password') }}" />
                <x-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="password_confirmation" value="{{ __('Confirm new password') }}" />
                <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            </div>

            <x-button class="w-full mt-2">
                {{ __('Reset password') }}
            </x-button>
        </form>
    </x-authentication-card>
</x-guest-layout>
