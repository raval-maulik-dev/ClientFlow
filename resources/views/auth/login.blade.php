<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-6">
            <h1 class="text-xl font-semibold tracking-tight">Welcome back</h1>
            <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">Sign in to your ClientFlow account</p>
        </div>

        <x-validation-errors class="mb-4 p-3 rounded-sm bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900" />

        @session('status')
            <div class="mb-4 p-3 rounded-sm bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-900 text-sm text-green-700 dark:text-green-400">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <x-label for="email" value="{{ __('Email address') }}" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            </div>

            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                    <x-label for="password" value="{{ __('Password') }}" />
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-xs text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>
                <x-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            </div>

            <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                <x-checkbox id="remember_me" name="remember" />
                <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ __('Remember me') }}</span>
            </label>

            <x-button class="w-full mt-2">
                {{ __('Sign in') }}
            </x-button>

            @if (Route::has('register'))
                <p class="text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:underline">
                        Create one free
                    </a>
                </p>
            @endif
        </form>
    </x-authentication-card>
</x-guest-layout>
