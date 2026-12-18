<x-layouts.admin title="Dashboard Overview">
    <div class="space-y-8">
        {{-- KPI Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-kpi-card
                label="Total Revenue"
                :value="\App\Support\Currency::formatIdr($kpis['revenue'])"
                helper="Paid transactions"
            />
            <x-kpi-card
                label="Total Orders"
                :value="number_format($kpis['orders'])"
                helper="All order statuses"
            />
            <x-kpi-card
                label="Total Customers"
                :value="number_format($kpis['customers'])"
                helper="Registered shoppers"
            />
            <x-kpi-card
                label="Active Products"
                :value="number_format($kpis['products'])"
                helper="Live in catalog"
            />
            <x-kpi-card
                label="Total Reviews"
                :value="number_format($kpis['reviews'])"
                helper="Verified feedback"
            />
        </div>

        {{-- Charts (Chart.js) --}}
        <div
            class="grid gap-6 lg:grid-cols-12"
            x-data="{
                init() {
                    const labels = @js($chartData['labels']);
                    const revenue = @js($chartData['revenue']);
                    const orders = @js($chartData['orders']);

                    if (window.Chart && this.$refs.salesChart) {
                        new window.Chart(this.$refs.salesChart, {
                            type: 'bar',
                            data: {
                                labels,
                                datasets: [{
                                    label: 'Monthly Revenue (IDR)',
                                    data: revenue,
                                    backgroundColor: '#181A18',
                                    hoverBackgroundColor: '#2F4536',
                                    borderRadius: 10,
                                    maxBarThickness: 36,
                                }],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: { legend: { display: false } },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: { color: '#DFD5C5' },
                                        ticks: {
                                            callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID'),
                                        },
                                    },
                                    x: { grid: { display: false } },
                                },
                            },
                        });
                    }

                    if (window.Chart && this.$refs.ordersChart) {
                        new window.Chart(this.$refs.ordersChart, {
                            type: 'line',
                            data: {
                                labels,
                                datasets: [{
                                    label: 'Orders',
                                    data: orders,
                                    borderColor: '#181A18',
                                    backgroundColor: 'rgba(222, 209, 188, 0.45)',
                                    fill: true,
                                    tension: 0.38,
                                    pointBackgroundColor: '#DED1BC',
                                    pointBorderColor: '#181A18',
                                    pointBorderWidth: 2,
                                    pointRadius: 5,
                                }],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: { legend: { display: false } },
                                scales: {
                                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#DFD5C5' } },
                                    x: { grid: { display: false } },
                                },
                            },
                        });
                    }
                }
            }"
        >
            <x-card class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-ink">Monthly Sales Revenue</h2>
                        <p class="text-xs text-ink-muted">Non-cancelled order volume across the last 6 months</p>
                    </div>
                    <x-badge variant="brand">IDR</x-badge>
                </div>
                <div class="h-64">
                    <canvas x-ref="salesChart"></canvas>
                </div>
            </x-card>

            <x-card class="lg:col-span-5 space-y-4">
                <div>
                    <h2 class="text-base font-semibold text-ink">Order Trends</h2>
                    <p class="text-xs text-ink-muted">Monthly order volume</p>
                </div>
                <div class="h-64">
                    <canvas x-ref="ordersChart"></canvas>
                </div>
            </x-card>
        </div>

        {{-- Best-Selling Products + Recent Transactions --}}
        <div class="grid gap-6 lg:grid-cols-12">
            <x-card class="lg:col-span-5 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-ink">Best-Selling Products</h2>
                    <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">Manage &rarr;</a>
                </div>
                <ul class="divide-y divide-line text-sm">
                    @forelse ($bestSellingProducts as $product)
                        <li class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-10 w-10 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-ink">{{ $product->name }}</p>
                                    <p class="text-xs text-ink-muted tabular-nums">{{ \App\Support\Currency::formatIdr($product->price) }} / {{ $product->unit->label() }}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold text-brand-700 tabular-nums">{{ $product->sold_count }} sold</p>
                                <p class="text-[11px] text-ink-muted">{{ $product->stock }} in stock</p>
                            </div>
                        </li>
                    @empty
                        <li class="py-6 text-center text-ink-muted">No products yet.</li>
                    @endforelse
                </ul>
            </x-card>

            <x-card class="lg:col-span-7 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-ink">Recent Transactions</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">All orders &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-line text-xs uppercase text-ink-muted">
                            <tr>
                                <th class="pb-2.5">Order</th>
                                <th class="pb-2.5">Customer</th>
                                <th class="pb-2.5">Status</th>
                                <th class="pb-2.5 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse ($recentTransactions as $order)
                                <tr class="hover:bg-canvas/60">
                                    <td class="py-3 font-mono text-xs font-semibold">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-brand-700 hover:underline">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="py-3 text-ink">{{ $order->user?->name ?? $order->shipping_recipient }}</td>
                                    <td class="py-3"><x-status-badge :status="$order->status" /></td>
                                    <td class="py-3 text-right font-semibold text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($order->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-ink-muted">No transactions recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>
</x-layouts.admin>
