<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-6">
            <h1 class="text-xl font-semibold tracking-tight">Create your free account</h1>
            <p class="mt-1 text-sm text-[#706f6c] dark:text-[#A1A09A]">No credit card required. Start managing customers today.</p>
        </div>

        <x-validation-errors class="mb-4 p-3 rounded-sm bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900" />

        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <x-label for="name" value="{{ __('Full name') }}" />
                <x-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Jane Smith" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="email" value="{{ __('Email address') }}" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 characters" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="password_confirmation" value="{{ __('Confirm password') }}" />
                <x-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <label for="terms" class="flex items-start gap-2 cursor-pointer">
                    <x-checkbox name="terms" id="terms" required class="mt-0.5" />
                    <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                        {!! __('I agree to the :terms_of_service and :privacy_policy', [
                            'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:underline">'.__('Terms of Service').'</a>',
                            'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:underline">'.__('Privacy Policy').'</a>',
                        ]) !!}
                    </span>
                </label>
            @endif

            <x-button class="w-full mt-2">
                {{ __('Create account') }}
            </x-button>

            <p class="text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-[#1b1b18] dark:text-[#EDEDEC] hover:underline">
                    Sign in
                </a>
            </p>
        </form>
    </x-authentication-card>
</x-guest-layout>
