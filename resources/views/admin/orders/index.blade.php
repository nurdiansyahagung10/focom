<x-layouts.admin title="Order Management">
    <div class="space-y-6">
        <div>
            <h2 class="font-display text-2xl font-semibold text-ink">Customer Orders</h2>
            <p class="text-sm text-ink-muted">Search, inspect, and update order fulfillment statuses.</p>
        </div>

        {{-- Filters --}}
        <x-card padding="p-4">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-5">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Order number, customer name, or email..." class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                </div>
                <div class="sm:col-span-3">
                    <select name="status" class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All Order Statuses</option>
                        @foreach ($orderStatuses as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="payment_status" class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All Payments</option>
                        @foreach ($paymentStatuses as $pStatus)
                            <option value="{{ $pStatus->value }}" @selected(request('payment_status') === $pStatus->value)>{{ $pStatus->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <x-button type="submit" size="sm" class="w-full">Filter</x-button>
                    @if (request()->hasAny(['search', 'status', 'payment_status']))
                        <x-button :href="route('admin.orders.index')" variant="outline" size="sm">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-brand-50/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5">Order #</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Items</th>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Total</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($orders as $order)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-6 py-4 font-mono text-xs font-bold text-brand-700">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="hover:underline">{{ $order->order_number }}</a>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-ink">{{ $order->user?->name ?? $order->shipping_recipient }}</p>
                                    <p class="text-xs text-ink-muted">{{ $order->user?->email }}</p>
                                </td>
                                <td class="px-6 py-4 text-xs text-ink-muted">{{ $order->placed_at->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4 tabular-nums">{{ $order->items_count }}</td>
                                <td class="px-6 py-4">
                                    @if ($order->payment)
                                        <x-status-badge :status="$order->payment->status" />
                                    @endif
                                </td>
                                <td class="px-6 py-4"><x-status-badge :status="$order->status" /></td>
                                <td class="px-6 py-4 text-right font-semibold text-ink tabular-nums">
                                    {{ \App\Support\Currency::formatIdr($order->total) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <x-button :href="route('admin.orders.show', $order)" variant="outline" size="sm">Manage</x-button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-ink-muted">No orders match your filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <div>{{ $orders->links() }}</div>
    </div>
</x-layouts.admin>
