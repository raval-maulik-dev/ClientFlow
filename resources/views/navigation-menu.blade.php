@php
    $navLinks = [
        ['label' => 'Dashboard',   'route' => 'dashboard',         'match' => 'dashboard'],
        ['label' => 'Customers',   'route' => 'customers.index',   'match' => 'customers.*'],
        ['label' => 'Products',    'route' => 'products.index',    'match' => 'products.*'],
        ['label' => 'Purchases',   'route' => 'purchases.index',   'match' => 'purchases.*'],
        ['label' => 'Follow-ups',  'route' => 'follow-ups.index',  'match' => 'follow-ups.*'],
        ['label' => 'Reports',     'route' => 'reports.index',     'match' => 'reports.*'],
    ];

    $userMenuLinks = [
        ['label' => 'Profile & Settings', 'route' => 'profile.show',         'match' => 'profile.show'],
        ['label' => 'Business Settings',  'route' => 'settings.show',        'match' => 'settings.show'],
        ['label' => 'Team',               'route' => 'settings.users.index', 'match' => 'settings.users.*'],
    ];
@endphp

<div x-data="{ open: false }">

    {{-- Full-width fixed header --}}
    <header class="fixed top-0 left-0 right-0 z-40 h-14 bg-surface border-b border-line flex items-center">

        {{-- Logo — same width as sidebar, shares its right border on desktop --}}
        <div class="flex items-center px-4 h-full shrink-0 lg:w-56 lg:border-r lg:border-line">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <x-application-mark />
                <span class="font-semibold text-base tracking-tight text-ink">ClientFlow</span>
            </a>
        </div>

        {{-- Right side: user dropdown + mobile hamburger --}}
        <div class="flex flex-1 items-center justify-end px-4 gap-2">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button type="button"
                            class="flex items-center gap-2 px-3 py-1.5 rounded-sm text-sm font-medium text-dim hover:text-ink hover:bg-subtle transition-colors">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="px-4 py-2 border-b border-line">
                        <p class="text-xs font-medium text-ink truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-dim truncate">{{ Auth::user()->email }}</p>
                    </div>

                    @foreach ($userMenuLinks as $link)
                        <x-dropdown-link href="{{ route($link['route']) }}">
                            {{ $link['label'] }}
                        </x-dropdown-link>
                    @endforeach

                    <div class="border-t border-line my-1"></div>

                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf
                        <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300">
                            Sign out
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>

            <button @click="open = true"
                    class="lg:hidden p-2 rounded-sm text-dim hover:text-ink hover:bg-subtle transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </header>

    {{-- Desktop sidebar (fixed, starts below header) --}}
    <aside class="hidden lg:flex lg:flex-col fixed top-14 left-0 bottom-0 w-56 bg-surface border-r border-line z-30">
        <nav class="flex-1 py-3 overflow-y-auto">
            @foreach ($navLinks as $link)
                <x-responsive-nav-link href="{{ route($link['route']) }}" :active="request()->routeIs($link['match'])">
                    {{ $link['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </nav>
    </aside>

    {{-- Mobile drawer --}}
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-effect="document.body.classList.toggle('overflow-hidden', open)"
         @keydown.escape.window="open = false"
         class="lg:hidden fixed inset-0 z-50 flex">

        <div @click="open = false" class="fixed inset-0 bg-black/30"></div>

        <div class="relative w-64 bg-surface flex flex-col shadow-xl">
            <div class="h-14 flex items-center justify-between px-4 border-b border-line shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <x-application-mark />
                    <span class="font-semibold text-base tracking-tight text-ink">ClientFlow</span>
                </a>
                <button @click="open = false" class="p-1.5 rounded-sm text-dim hover:text-ink hover:bg-subtle transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 py-3 overflow-y-auto">
                @foreach ($navLinks as $link)
                    <x-responsive-nav-link href="{{ route($link['route']) }}" :active="request()->routeIs($link['match'])">
                        {{ $link['label'] }}
                    </x-responsive-nav-link>
                @endforeach
            </nav>
        </div>
    </div>

</div>
