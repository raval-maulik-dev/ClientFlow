<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-6">
            <h1 class="text-xl font-semibold tracking-tight">Reset your password</h1>
            <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">Enter your email and we'll send you a reset link.</p>
        </div>

        @session('status')
            <div class="mb-4 p-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ $value }}
            </div>
        @endsession

        <x-validation-errors class="mb-4 p-3 rounded-sm bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <x-label for="email" value="{{ __('Email address') }}" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            </div>

            <x-button class="w-full">
                {{ __('Send reset link') }}
            </x-button>

            <p class="text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
                <a href="{{ route('login') }}" class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:underline">
                    Back to sign in
                </a>
            </p>
        </form>
    </x-authentication-card>
</x-guest-layout>
