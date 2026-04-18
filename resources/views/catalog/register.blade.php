<x-guest-layout>
    <x-slot name="title">Create account — {{ $tenant->name }}</x-slot>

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

                <div class="mb-8 text-center">
                    <h1 class="text-2xl font-semibold tracking-tight">Create an account</h1>
                    <p class="mt-2 text-sm text-[#706f6c] dark:text-[#A1A09A]">Register to enquire and interact with products.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 px-4 py-3 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900 rounded-md text-sm text-red-700 dark:text-red-400">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('catalog.register.store', $tenant->slug) }}" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Full name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            class="w-full px-3 py-2 bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC] focus:ring-1 focus:ring-[#1b1b18] dark:focus:ring-[#EDEDEC] transition-colors"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            class="w-full px-3 py-2 bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC] focus:ring-1 focus:ring-[#1b1b18] dark:focus:ring-[#EDEDEC] transition-colors"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            class="w-full px-3 py-2 bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC] focus:ring-1 focus:ring-[#1b1b18] dark:focus:ring-[#EDEDEC] transition-colors"
                        />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password_confirmation" class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Confirm password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="w-full px-3 py-2 bg-white dark:bg-[#161615] border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm text-[#1b1b18] dark:text-[#EDEDEC] placeholder-[#706f6c] focus:outline-none focus:border-[#1b1b18] dark:focus:border-[#EDEDEC] focus:ring-1 focus:ring-[#1b1b18] dark:focus:ring-[#EDEDEC] transition-colors"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-1 px-4 py-2.5 bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] text-sm font-medium rounded-sm hover:bg-[#3a3a36] dark:hover:bg-[#d4d4cf] transition-colors"
                    >
                        Create account
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    Already have an account?
                    <a href="{{ route('catalog.login', $tenant->slug) }}" class="underline text-[#1b1b18] dark:text-[#EDEDEC] hover:opacity-80 transition-opacity">
                        Sign in
                    </a>
                </p>

            </div>
        </main>

    </div>
</x-guest-layout>
