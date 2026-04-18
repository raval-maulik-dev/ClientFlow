<x-app-layout>
    <x-slot name="title">Reports</x-slot>

    <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col gap-8">

        {{-- Page heading --}}
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Reports</h1>
            <p class="mt-1 text-sm text-dim">Analytics for the last 12 months</p>
        </div>

        @if (!empty($reportsLocked))
            <div class="bg-surface border border-line rounded-md">
                <x-upgrade-prompt feature="Reports" message="Your current plan does not include analytics and reporting. Upgrade your plan to unlock revenue insights, top customers, and more." />
            </div>
        @else

        {{-- Revenue over time --}}
        <div class="bg-surface border border-line rounded-md">
            <div class="px-5 py-4 border-b border-line">
                <h2 class="font-semibold text-sm">Revenue over time</h2>
                <p class="text-xs text-dim mt-0.5">Monthly completed purchases — last 12 months</p>
            </div>
            <div class="p-5">
                @if ($monthlyRevenue->isEmpty())
                    <div class="flex flex-col items-center justify-center py-10 text-center gap-2">
                        <div class="w-8 h-8 rounded-md bg-subtle flex items-center justify-center">
                            <svg class="w-4 h-4 text-dim" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <p class="text-sm text-dim">No completed purchases in the last 12 months.</p>
                    </div>
                @else
                    <div class="relative h-64">
                        <canvas id="revenueChart"></canvas>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Top customers --}}
            <div class="bg-surface border border-line rounded-md flex flex-col">
                <div class="px-5 py-4 border-b border-line">
                    <h2 class="font-semibold text-sm">Top customers</h2>
                    <p class="text-xs text-dim mt-0.5">Ranked by total spend</p>
                </div>

                @if ($topCustomers->isEmpty())
                    <div class="flex-1 flex flex-col items-center justify-center px-5 py-10 text-center gap-2">
                        <p class="text-sm text-dim">No customer data yet.</p>
                    </div>
                @else
                    <div class="divide-y divide-line">
                        @foreach ($topCustomers as $i => $customer)
                            <a href="{{ route('customers.show', $customer) }}"
                               class="px-5 py-3 flex items-center gap-3 hover:bg-canvas transition-colors">
                                <span class="w-5 text-xs font-medium text-dim shrink-0 text-right">{{ $i + 1 }}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $customer->name }}</p>
                                    <p class="text-xs text-dim">{{ $customer->purchases_count }} {{ Str::plural('purchase', $customer->purchases_count) }}</p>
                                </div>
                                <span class="text-sm font-semibold shrink-0">
                                    {{ config('app.currency') }}{{ number_format((float) $customer->total_spent, 2) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Top products --}}
            <div class="bg-surface border border-line rounded-md flex flex-col">
                <div class="px-5 py-4 border-b border-line">
                    <h2 class="font-semibold text-sm">Top products</h2>
                    <p class="text-xs text-dim mt-0.5">Ranked by revenue generated</p>
                </div>

                @if ($topProducts->isEmpty())
                    <div class="flex-1 flex flex-col items-center justify-center px-5 py-10 text-center gap-2">
                        <p class="text-sm text-dim">No product sales data yet.</p>
                    </div>
                @else
                    <div class="divide-y divide-line">
                        @foreach ($topProducts as $i => $item)
                            <div class="px-5 py-3 flex items-center gap-3">
                                <span class="w-5 text-xs font-medium text-dim shrink-0 text-right">{{ $i + 1 }}</span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium truncate">{{ $item->product?->name ?? 'Deleted product' }}</p>
                                    <p class="text-xs text-dim">{{ number_format($item->units_sold) }} {{ Str::plural('unit', $item->units_sold) }} sold</p>
                                </div>
                                <span class="text-sm font-semibold shrink-0">
                                    {{ config('app.currency') }}{{ number_format((float) $item->revenue, 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

        {{-- Purchase status breakdown --}}
        <div class="bg-surface border border-line rounded-md">
            <div class="px-5 py-4 border-b border-line">
                <h2 class="font-semibold text-sm">Purchase status breakdown</h2>
                <p class="text-xs text-dim mt-0.5">All-time counts across statuses</p>
            </div>

            @if ($totalPurchases === 0)
                <div class="flex flex-col items-center justify-center px-5 py-10 text-center gap-2">
                    <p class="text-sm text-dim">No purchases recorded yet.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-line">
                    @php
                        $statuses = [
                            'completed' => ['label' => 'Completed', 'color' => 'text-green-600 dark:text-green-400'],
                            'pending'   => ['label' => 'Pending',   'color' => 'text-amber-600 dark:text-amber-400'],
                            'refunded'  => ['label' => 'Refunded',  'color' => 'text-red-600 dark:text-red-400'],
                        ];
                    @endphp
                    @foreach ($statuses as $status => $meta)
                        @php $count = $statusBreakdown->get($status, 0); @endphp
                        <div class="px-5 py-5 flex flex-col gap-1">
                            <p class="text-xs font-medium text-dim uppercase tracking-wider">{{ $meta['label'] }}</p>
                            <p class="text-3xl font-semibold {{ $meta['color'] }}">{{ number_format($count) }}</p>
                            <p class="text-xs text-dim">
                                {{ $totalPurchases > 0 ? number_format(($count / $totalPurchases) * 100, 1) : '0.0' }}% of all purchases
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

        @endif {{-- end !reportsLocked --}}

    @if ($monthlyRevenue->isNotEmpty())
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
            <script>
                (function () {
                    const labels = @json($monthlyRevenue->pluck('month'));
                    const data   = @json($monthlyRevenue->pluck('revenue')->map(fn ($v) => (float) $v));

                    const isDark = document.documentElement.classList.contains('dark');
                    const gridColor  = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
                    const labelColor = isDark ? 'rgba(255,255,255,0.45)' : 'rgba(0,0,0,0.45)';
                    const barColor   = isDark ? 'rgba(255,255,255,0.15)' : 'rgba(0,0,0,0.08)';
                    const barHover   = isDark ? 'rgba(255,255,255,0.25)' : 'rgba(0,0,0,0.15)';

                    new Chart(document.getElementById('revenueChart'), {
                        type: 'bar',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Revenue',
                                data,
                                backgroundColor: barColor,
                                hoverBackgroundColor: barHover,
                                borderRadius: 4,
                                borderSkipped: false,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label: ctx => ' {{ config('app.currency') }}' + ctx.parsed.y.toLocaleString(undefined, { minimumFractionDigits: 2 }),
                                    },
                                },
                            },
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: { color: labelColor, font: { size: 11 } },
                                },
                                y: {
                                    grid: { color: gridColor },
                                    ticks: {
                                        color: labelColor,
                                        font: { size: 11 },
                                        callback: v => '{{ config('app.currency') }}' + v.toLocaleString(),
                                    },
                                },
                            },
                        },
                    });
                })();
            </script>
        @endpush
    @endif

</x-app-layout>
