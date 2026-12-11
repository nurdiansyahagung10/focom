<x-layouts.admin :title="'Order '.$order->order_number">
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to Orders</a>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <h2 class="font-display text-2xl font-semibold text-ink">{{ $order->order_number }}</h2>
                    <x-status-badge :status="$order->status" />
                    @if ($order->payment)
                        <x-status-badge :status="$order->payment->status" />
                    @endif
                </div>
                <p class="mt-1 text-xs text-ink-muted">Placed on {{ $order->placed_at->format('d M Y, H:i') }}</p>
            </div>

            {{-- Status Update Form --}}
            <form method="POST" action="{{ route('admin.orders.status.update', $order) }}" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status" class="rounded-full border border-line bg-surface px-4 py-2 text-sm font-medium text-ink focus:border-brand-600 focus:outline-none">
                    @foreach ($orderStatuses as $status)
                        <option value="{{ $status->value }}" @selected($order->status === $status)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <x-button type="submit" size="sm">Update Status</x-button>
            </form>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-8 space-y-6">
                <x-card>
                    <h3 class="text-base font-semibold text-ink">Order Items</h3>
                    <ul class="mt-4 divide-y divide-line text-sm">
                        @foreach ($order->items as $item)
                            <li class="flex items-center justify-between gap-4 py-3.5 first:pt-0 last:pb-0">
                                <div>
                                    <p class="font-semibold text-ink">{{ $item->product_name_snapshot }}</p>
                                    <p class="text-xs text-ink-muted tabular-nums">
                                        {{ $item->quantity }} {{ $item->unit_snapshot }} &times; {{ \App\Support\Currency::formatIdr($item->unit_price) }}
                                    </p>
                                </div>
                                <p class="font-bold text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($item->line_total) }}</p>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-5 space-y-2 border-t border-line pt-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-ink-muted">Subtotal</dt>
                            <dd class="font-medium tabular-nums">{{ \App\Support\Currency::formatIdr($order->subtotal) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-ink-muted">Shipping ({{ $order->shipping_method->label() }})</dt>
                            <dd class="font-medium tabular-nums">{{ \App\Support\Currency::formatIdr($order->shipping_cost) }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-line pt-2 text-base">
                            <dt class="font-semibold text-ink">Grand Total</dt>
                            <dd class="font-bold text-brand-700 tabular-nums">{{ \App\Support\Currency::formatIdr($order->total) }}</dd>
                        </div>
                    </dl>
                </x-card>

                @if ($order->notes)
                    <x-card padding="p-5">
                        <h3 class="text-sm font-semibold text-ink">Customer Notes</h3>
                        <p class="mt-1 text-sm text-ink-muted">{{ $order->notes }}</p>
                    </x-card>
                @endif
            </div>

            <div class="lg:col-span-4 space-y-6">
                <x-card class="space-y-2 text-sm">
                    <h3 class="text-base font-semibold text-ink">Customer</h3>
                    <p class="font-semibold text-ink">{{ $order->user?->name }}</p>
                    <p class="text-ink-muted">{{ $order->user?->email }}</p>
                    @if ($order->user?->isCustomer())
                        <a href="{{ route('admin.customers.show', $order->user) }}" class="inline-block pt-1 text-xs font-semibold text-brand-600 hover:text-brand-800">
                            View Customer Profile &rarr;
                        </a>
                    @endif
                </x-card>

                <x-card class="space-y-2 text-sm">
                    <h3 class="text-base font-semibold text-ink">Shipping Address Snapshot</h3>
                    <p class="font-medium text-ink">{{ $order->shipping_recipient }}</p>
                    <p class="text-ink-muted">{{ $order->shipping_phone }}</p>
                    <p class="text-ink-muted">{{ $order->formattedShippingAddress() }}</p>
                </x-card>

                @if ($order->payment)
                    <x-card class="space-y-2 text-sm">
                        <h3 class="text-base font-semibold text-ink">Payment Transaction</h3>
                        <p class="text-ink-muted">Method: <span class="font-medium text-ink">{{ $order->payment->method->label() }}</span></p>
                        <p class="text-ink-muted">Status: <x-status-badge :status="$order->payment->status" /></p>
                        @if ($order->payment->gateway_reference)
                            <p class="text-xs font-mono text-ink-muted">Ref: {{ $order->payment->gateway_reference }}</p>
                        @endif
                        @if ($order->payment->paid_at)
                            <p class="text-xs text-ink-muted">Paid at: {{ $order->payment->paid_at->format('d M Y, H:i') }}</p>
                        @endif
                    </x-card>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
