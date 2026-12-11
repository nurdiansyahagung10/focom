<x-layouts.store title="My Orders — FreshMart">
    <section class="mx-auto max-w-5xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-600">Purchase History</p>
                <h1 class="mt-1 font-display text-3xl font-semibold text-ink">My Orders</h1>
                <p class="mt-1 text-sm text-ink-muted">Track delivery progress and inspect itemized receipts.</p>
            </div>
            <x-button :href="route('shop.index')" variant="outline" size="sm">Shop Fresh Fruits</x-button>
        </div>

        @if ($orders->isEmpty())
            <x-empty-state
                title="You haven't placed any orders yet"
                description="Once you order fresh fruits from FreshMart, your deliveries and receipts will appear here."
            >
                <x-button :href="route('shop.index')" size="md">Start Shopping</x-button>
            </x-empty-state>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <x-card padding="p-5" class="transition hover:border-brand-200">
                        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-line pb-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <a href="{{ route('orders.show', $order) }}" class="font-mono text-sm font-bold text-brand-700 hover:underline">
                                        {{ $order->order_number }}
                                    </a>
                                    <x-status-badge :status="$order->status" />
                                    @if ($order->payment)
                                        <x-status-badge :status="$order->payment->status" />
                                    @endif
                                </div>
                                <p class="mt-1 text-xs text-ink-muted">
                                    Placed on {{ $order->placed_at->format('d M Y, H:i') }} &middot; {{ $order->items->sum('quantity') }} item(s)
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-xs text-ink-muted">Total</p>
                                <p class="text-base font-bold text-ink tabular-nums">
                                    {{ \App\Support\Currency::formatIdr($order->total) }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                                @foreach ($order->items->take(3) as $item)
                                    <span class="rounded-full bg-canvas px-3 py-1 border border-line/70 text-ink">
                                        {{ $item->quantity }}&times; {{ $item->product_name_snapshot }}
                                    </span>
                                @endforeach
                                @if ($order->items->count() > 3)
                                    <span>+{{ $order->items->count() - 3 }} more</span>
                                @endif
                            </div>

                            <x-button :href="route('orders.show', $order)" variant="outline" size="sm">
                                View Details &rarr;
                            </x-button>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <div>{{ $orders->links() }}</div>
        @endif
    </section>
</x-layouts.store>
