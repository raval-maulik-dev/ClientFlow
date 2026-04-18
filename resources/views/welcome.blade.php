<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>ClientFlow — CRM for Small Business</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] antialiased">

        {{-- Navigation --}}
        <header class="sticky top-0 z-50 border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC]/90 dark:bg-[#0a0a0a]/90 backdrop-blur-sm">
            <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-md bg-[#1b1b18] dark:bg-[#EDEDEC] flex items-center justify-center">
                        <svg class="w-5 h-5 text-white dark:text-[#1b1b18]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="font-semibold text-lg tracking-tight">ClientFlow</span>
                </div>

                <nav class="hidden md:flex items-center gap-6 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    <a href="#features" class="hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">Features</a>
                    <a href="#how-it-works" class="hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">How it works</a>
                    {{-- <a href="#pricing" class="hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">Pricing</a> --}}
                    {{-- <a href="#faq" class="hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">FAQ</a> --}}
                </nav>

                @if (Route::has('login'))
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="inline-block px-5 py-1.5 bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] rounded-sm text-sm font-medium leading-normal hover:opacity-90 transition-opacity">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-block px-5 py-1.5 text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] text-sm leading-normal transition-colors">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="inline-block px-5 py-1.5 bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] rounded-sm text-sm font-medium leading-normal hover:opacity-90 transition-opacity">
                                    Get started free
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </header>

        {{-- Hero --}}
        <section class="max-w-6xl mx-auto px-6 pt-20 pb-24 text-center">
            <span class="inline-block mb-6 px-3 py-1 text-xs font-medium uppercase tracking-wider border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-full text-[#706f6c] dark:text-[#A1A09A]">
                Built for small business owners
            </span>

            <h1 class="text-5xl lg:text-6xl font-semibold tracking-tight leading-tight mb-6 max-w-3xl mx-auto">
                Know your customers.<br />Grow your business.
            </h1>

            <p class="text-lg text-[#706f6c] dark:text-[#A1A09A] max-w-xl mx-auto mb-4 leading-relaxed">
                ClientFlow helps you manage customer details, track every purchase, and follow up via WhatsApp in one click — all in one simple place.
            </p>

            <div class="flex items-center justify-center gap-2 mb-10">
                <svg class="w-4 h-4 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                <span class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Follow up with customers directly on WhatsApp — no extra tools needed</span>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="w-full sm:w-auto inline-block px-8 py-3 bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                        Start for free — no card required
                    </a>
                @endif
                <a href="#how-it-works"
                   class="w-full sm:w-auto inline-block px-8 py-3 border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#706f6c] dark:text-[#A1A09A] rounded-sm text-sm font-medium hover:border-[#1b1b18] dark:hover:border-[#EDEDEC] hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-all">
                    See how it works →
                </a>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="bg-white dark:bg-[#161615] border-y border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div class="max-w-6xl mx-auto px-6 py-20">
                <div class="text-center mb-14">
                    <h2 class="text-3xl font-semibold tracking-tight mb-3">Everything you need in one place</h2>
                    <p class="text-[#706f6c] dark:text-[#A1A09A]">No complicated setup. Just log in and start managing your business.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    {{-- Customer Management --}}
                    <div class="flex flex-col gap-4 p-6 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a]">
                        <div class="w-10 h-10 rounded-md bg-[#f4f4f2] dark:bg-[#1b1b18] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#1b1b18] dark:text-[#EDEDEC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">Customer Profiles</h3>
                            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                                Keep all your customer details — name, contact, notes, and history — in one organised profile. Find anyone in seconds.
                            </p>
                        </div>
                    </div>

                    {{-- Product Catalogue --}}
                    <div class="flex flex-col gap-4 p-6 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a]">
                        <div class="w-10 h-10 rounded-md bg-[#f4f4f2] dark:bg-[#1b1b18] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#1b1b18] dark:text-[#EDEDEC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">Product Catalogue</h3>
                            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                                List your products with names, prices, and descriptions. Pick from your catalogue when logging a sale — no typing the same thing twice.
                            </p>
                        </div>
                    </div>

                    {{-- Purchase Tracking --}}
                    <div class="flex flex-col gap-4 p-6 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a]">
                        <div class="w-10 h-10 rounded-md bg-[#f4f4f2] dark:bg-[#1b1b18] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#1b1b18] dark:text-[#EDEDEC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">Purchase Tracking</h3>
                            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                                Log and track what every customer has bought. See purchase history at a glance and understand your best buyers.
                            </p>
                        </div>
                    </div>

                    {{-- WhatsApp Follow-ups --}}
                    <div class="flex flex-col gap-4 p-6 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a]">
                        <div class="w-10 h-10 rounded-md bg-[#f0fdf4] dark:bg-[#0d2818] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-1">WhatsApp Follow-ups</h3>
                            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                                Schedule follow-up reminders and reach out to customers directly on WhatsApp with a pre-written message — one tap, done.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- How it works --}}
        <section id="how-it-works" class="max-w-6xl mx-auto px-6 py-20">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-semibold tracking-tight mb-3">Simple to use from day one</h2>
                <p class="text-[#706f6c] dark:text-[#A1A09A]">Three steps to a better-organised business.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <span class="text-4xl font-semibold text-[#e3e3e0] dark:text-[#3E3E3A]">01</span>
                    </div>
                    <h3 class="font-semibold">Add your customers</h3>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Import existing contacts or add them one by one. Store names, phone numbers, emails, and any notes that matter to you.
                    </p>
                </div>

                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <span class="text-4xl font-semibold text-[#e3e3e0] dark:text-[#3E3E3A]">02</span>
                    </div>
                    <h3 class="font-semibold">Log purchases & interactions</h3>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Record every sale or interaction. See a full timeline on each customer so you always know where the relationship stands.
                    </p>
                </div>

                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-3">
                        <span class="text-4xl font-semibold text-[#e3e3e0] dark:text-[#3E3E3A]">03</span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#f0fdf4] dark:bg-[#0d2818] text-[#25D366] text-xs font-medium">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            via WhatsApp
                        </span>
                    </div>
                    <h3 class="font-semibold">Follow up at the right time</h3>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Schedule follow-ups and get reminded when it's time to reach out. One tap opens WhatsApp with a pre-written message ready to send.
                    </p>
                </div>
            </div>
        </section>

        {{-- Why section --}}
        <section class="bg-white dark:bg-[#161615] border-y border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div class="max-w-6xl mx-auto px-6 py-20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="flex flex-col gap-5">
                        <h2 class="text-3xl font-semibold tracking-tight">Built for the business owner, not the enterprise</h2>
                        <p class="text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                            Most CRMs are built for large sales teams with complex pipelines. ClientFlow is designed for the small business owner who just wants to keep customers happy and coming back.
                        </p>
                        <ul class="flex flex-col gap-3">
                            @foreach ([
                                'No learning curve — start using it the same day',
                                'See all your customers and their history at a glance',
                                'Follow up on WhatsApp with one tap — no copy-pasting',
                                'Understand which customers drive the most revenue',
                            ] as $point)
                                <li class="flex items-start gap-3 text-sm text-[#1b1b18] dark:text-[#EDEDEC]">
                                    <svg class="w-4 h-4 mt-0.5 shrink-0 text-[#1b1b18] dark:text-[#EDEDEC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ $point }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        @foreach ([
                            ['label' => 'Customers tracked', 'value' => '∞'],
                            ['label' => 'Follow-ups on time', 'value' => '100%'],
                            ['label' => 'Mins to get started', 'value' => '< 5'],
                            ['label' => 'Price to get started', 'value' => 'Free'],
                        ] as $stat)
                            <div class="p-6 rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#FDFDFC] dark:bg-[#0a0a0a] text-center">
                                <div class="text-3xl font-semibold mb-1">{{ $stat['value'] }}</div>
                                <div class="text-xs text-[#706f6c] dark:text-[#A1A09A]">{{ $stat['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        @if (false)
        {{-- Pricing (hidden) --}}
        <section id="pricing" class="max-w-6xl mx-auto px-6 py-20" x-data="{ yearly: false }">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-semibold tracking-tight mb-3">Simple, honest pricing</h2>
                <p class="text-[#706f6c] dark:text-[#A1A09A] mb-8">Start free, forever. No credit card required.</p>

                {{-- Billing toggle --}}
                <div class="inline-flex items-center gap-3 bg-[#f4f4f2] dark:bg-[#1b1b18] rounded-full p-1 text-sm">
                    <button @click="yearly = false"
                            :class="!yearly ? 'bg-white dark:bg-[#0a0a0a] shadow-sm text-[#1b1b18] dark:text-[#EDEDEC]' : 'text-[#706f6c] dark:text-[#A1A09A]'"
                            class="px-4 py-1.5 rounded-full font-medium transition-all">
                        Monthly
                    </button>
                    <button @click="yearly = true"
                            :class="yearly ? 'bg-white dark:bg-[#0a0a0a] shadow-sm text-[#1b1b18] dark:text-[#EDEDEC]' : 'text-[#706f6c] dark:text-[#A1A09A]'"
                            class="px-4 py-1.5 rounded-full font-medium transition-all flex items-center gap-2">
                        Yearly
                        <span class="text-xs px-1.5 py-0.5 rounded-full bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400 font-medium">2 months free</span>
                    </button>
                </div>
            </div>

            @if ($plans->isEmpty())
                <p class="text-center text-[#706f6c] dark:text-[#A1A09A]">Plans coming soon.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    @foreach ($plans as $plan)
                        @php
                            $isPro       = $plan->slug === 'growth';
                            $features    = $plan->features ?? [];
                            $maxCustomers = $features['max_customers'] ?? null;
                            $maxUsers     = $features['max_users'] ?? null;
                            $hasReports  = $features['reports'] ?? false;
                            $hasExport   = $features['export'] ?? false;

                            $featureList = [
                                [
                                    'label'   => $maxCustomers === null ? 'Unlimited customers' : 'Up to '.number_format($maxCustomers).' customers',
                                    'included' => true,
                                ],
                                [
                                    'label'   => $maxUsers === null ? 'Unlimited team members' : 'Up to '.$maxUsers.' team '.Str::plural('member', $maxUsers),
                                    'included' => true,
                                ],
                                ['label' => 'Customer profiles & history',    'included' => true],
                                ['label' => 'Purchase tracking',              'included' => true],
                                ['label' => 'WhatsApp follow-up reminders',   'included' => true],
                                ['label' => 'Dashboard & activity overview',  'included' => true],
                                ['label' => 'Reports & analytics',            'included' => $hasReports],
                                ['label' => 'CSV export',                     'included' => $hasExport],
                            ];
                        @endphp

                        <div class="flex flex-col gap-6 p-7 rounded-md border-2 {{ $isPro ? 'border-[#1b1b18] dark:border-[#EDEDEC]' : 'border-[#e3e3e0] dark:border-[#3E3E3A]' }} bg-[#FDFDFC] dark:bg-[#0a0a0a] relative">

                            @if ($isPro)
                                <span class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-0.5 rounded-full bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] text-xs font-semibold whitespace-nowrap">
                                    Most popular
                                </span>
                            @endif

                            {{-- Plan name & price --}}
                            <div>
                                <h3 class="font-semibold text-lg mb-1">{{ $plan->name }}</h3>
                                <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-4 leading-relaxed">{{ $plan->description }}</p>

                                @if ($plan->monthly_price == 0)
                                    <div>
                                        <span class="text-4xl font-semibold">Free</span>
                                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">Forever free · No credit card needed</p>
                                    </div>
                                @else
                                <div x-show="!yearly">
                                    <div class="flex items-end gap-1">
                                        <span class="text-4xl font-semibold">{{ config('app.currency') }}{{ number_format((float) $plan->monthly_price, 0) }}</span>
                                        <span class="text-[#706f6c] dark:text-[#A1A09A] mb-1 text-sm">/month</span>
                                    </div>
                                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">Billed monthly · 14-day free trial</p>
                                </div>
                                <div x-show="yearly" x-cloak>
                                    <div class="flex items-end gap-1">
                                        <span class="text-4xl font-semibold">{{ config('app.currency') }}{{ number_format((float) $plan->yearly_price, 0) }}</span>
                                        <span class="text-[#706f6c] dark:text-[#A1A09A] mb-1 text-sm">/year</span>
                                    </div>
                                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">
                                        {{ config('app.currency') }}{{ number_format((float) $plan->yearly_price / 12, 0) }}/mo · 14-day free trial
                                    </p>
                                </div>
                                @endif
                            </div>

                            {{-- CTA --}}
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="block text-center px-5 py-2.5 rounded-sm text-sm font-medium transition-opacity hover:opacity-90
                                          {{ $isPro ? 'bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18]' : 'border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] hover:border-[#1b1b18] dark:hover:border-[#EDEDEC]' }}">
                                    {{ $plan->monthly_price == 0 ? 'Get started free' : 'Start free trial' }}
                                </a>
                            @endif

                            {{-- Feature list --}}
                            <ul class="flex flex-col gap-2.5">
                                @foreach ($featureList as $item)
                                    <li class="flex items-center gap-3 text-sm {{ $item['included'] ? 'text-[#1b1b18] dark:text-[#EDEDEC]' : 'text-[#a8a8a4] dark:text-[#5a5a58] line-through' }}">
                                        @if ($item['included'])
                                            <svg class="w-4 h-4 shrink-0 text-[#1b1b18] dark:text-[#EDEDEC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 shrink-0 text-[#d0d0cc] dark:text-[#3E3E3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        @endif
                                        {{ $item['label'] }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                <p class="text-center text-xs text-[#706f6c] dark:text-[#A1A09A] mt-8">
                    Starter is free forever. Paid plans include a 14-day free trial. No credit card required.
                </p>
            @endif
        </section>

        {{-- FAQ (hidden) --}}
        <section id="faq" class="bg-white dark:bg-[#161615] border-y border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div class="max-w-3xl mx-auto px-6 py-20">
                <div class="text-center mb-14">
                    <h2 class="text-3xl font-semibold tracking-tight mb-3">Frequently asked questions</h2>
                    <p class="text-[#706f6c] dark:text-[#A1A09A]">Everything you need to know before getting started.</p>
                </div>

                <div class="flex flex-col divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                    @foreach ([
                        [
                            'q' => 'Is ClientFlow really free?',
                            'a' => 'Yes, completely free. No credit card required, no hidden fees, no trial period. Create your account and start managing customers right away.',
                        ],
                        [
                            'q' => 'How does the WhatsApp follow-up work?',
                            'a' => 'When a follow-up is due, ClientFlow shows it on your dashboard. You tap "Send on WhatsApp" and it opens WhatsApp with the customer\'s number and a pre-written message already filled in. You just review and hit send — no copy-pasting required.',
                        ],
                        [
                            'q' => 'Do I need to install anything?',
                            'a' => 'No. ClientFlow is fully web-based. Open it in any browser on your phone or computer. WhatsApp must be installed on your device for the follow-up feature to work.',
                        ],
                        [
                            'q' => 'Can I import my existing customers?',
                            'a' => 'Yes. You can import contacts from a CSV file or add them manually one by one. Either way takes just a few minutes.',
                        ],
                        [
                            'q' => 'Is my customer data safe?',
                            'a' => 'Your data is stored securely and is only accessible by you. We do not share or sell your data to anyone.',
                        ],
                        [
                            'q' => 'Can multiple people use the same account?',
                            'a' => 'Yes. Pro and Enterprise plans support multiple team members. The account owner can invite teammates by email directly from the Team settings page.',
                        ],
                    ] as $item)
                        <div class="py-5 flex flex-col gap-2">
                            <h3 class="font-semibold text-sm">{{ $item['q'] }}</h3>
                            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">{{ $item['a'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- CTA --}}
        <section class="max-w-6xl mx-auto px-6 py-24 text-center">
            <h2 class="text-4xl font-semibold tracking-tight mb-4">Ready to manage your customers better?</h2>
            <p class="text-[#706f6c] dark:text-[#A1A09A] mb-10 max-w-md mx-auto leading-relaxed">
                Join small business owners who use ClientFlow to stay organised, track every sale, and follow up on WhatsApp in one tap.
            </p>

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="inline-block px-10 py-3 bg-[#1b1b18] dark:bg-[#EDEDEC] text-white dark:text-[#1b1b18] rounded-sm text-sm font-medium hover:opacity-90 transition-opacity">
                    Create your free account
                </a>
            @endif
        </section>

        {{-- Footer --}}
        <footer class="border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
            <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 rounded bg-[#1b1b18] dark:bg-[#EDEDEC] flex items-center justify-center">
                        <svg class="w-3 h-3 text-white dark:text-[#1b1b18]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span>ClientFlow</span>
                </div>

                @if (Route::has('terms.show') || Route::has('policy.show'))
                    <nav class="flex items-center gap-5">
                        @if (Route::has('terms.show'))
                            <a href="{{ route('terms.show') }}" class="hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">Terms</a>
                        @endif
                        @if (Route::has('policy.show'))
                            <a href="{{ route('policy.show') }}" class="hover:text-[#1b1b18] dark:hover:text-[#EDEDEC] transition-colors">Privacy</a>
                        @endif
                    </nav>
                @endif

                <span>&copy; {{ date('Y') }} ClientFlow. All rights reserved.</span>
            </div>
        </footer>

    </body>
</html>
