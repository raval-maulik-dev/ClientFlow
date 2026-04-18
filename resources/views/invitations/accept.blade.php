<x-guest-layout>
    <div class="flex flex-col gap-6">

        <div class="text-center">
            <h1 class="text-xl font-semibold tracking-tight">Accept your invitation</h1>
            <p class="mt-1 text-sm text-dim">
                You've been invited to join <strong>{{ $invitation->tenant->name }}</strong>.
                Set up your account below.
            </p>
        </div>

        <form method="POST" action="{{ route('invitations.store', $invitation->token) }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <x-label for="name" value="Full name *" />
                <x-input id="name" type="text" name="name" :value="old('name')" required autofocus />
                <x-input-error for="name" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="email" value="Email address" />
                <x-input id="email" type="email" :value="$invitation->email" disabled class="opacity-60" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="password" value="Password *" />
                <x-input id="password" type="password" name="password" required />
                <x-input-error for="password" />
            </div>

            <div class="flex flex-col gap-1.5">
                <x-label for="password_confirmation" value="Confirm password *" />
                <x-input id="password_confirmation" type="password" name="password_confirmation" required />
                <x-input-error for="password_confirmation" />
            </div>

            <x-button class="w-full justify-center">Create account & join team</x-button>
        </form>

    </div>
</x-guest-layout>
