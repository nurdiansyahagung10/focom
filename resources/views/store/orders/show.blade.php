<x-layouts.store :title="'Order '.$order->order_number.' — FreshMart'">
    @php
        $steps = [
            1 => 'Pending',
            2 => 'Confirmed',
            3 => 'Processing',
            4 => 'Shipped',
            5 => 'Delivered',
        ];
        $currentStep = $order->status->progressStep();
    @endphp

    <section class="mx-auto max-w-5xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to My Orders</a>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <h1 class="font-display text-3xl font-semibold text-ink">{{ $order->order_number }}</h1>
                    <x-status-badge :status="$order->status" />
                </div>
                <p class="mt-1 text-sm text-ink-muted">
                    Placed on {{ $order->placed_at->format('d M Y, H:i') }}
                </p>
            </div>

            @can('cancel', $order)
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order? Product stock will be restored.')">
                    @csrf
                    <x-button type="submit" variant="outline" size="sm" class="border-red-200 text-danger hover:border-danger hover:bg-red-50 hover:text-danger">
                        Cancel Order
                    </x-button>
                </form>
            @endcan
        </div>

        {{-- Visual Order Progress Tracker --}}
        @if ($order->status !== \App\Enums\OrderStatus::Cancelled)
            <x-card padding="p-6">
                <div class="relative grid grid-cols-5 gap-2 text-center">
                    @foreach ($steps as $stepNum => $label)
                        @php($done = $currentStep >= $stepNum)
                        <div class="flex flex-col items-center gap-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full text-xs font-bold transition {{ $done ? 'bg-brand-600 text-white shadow-xs' : 'bg-canvas-subtle text-ink-muted' }}">
                                @if ($done)
                                    &#10003;
                                @else
                                    {{ $stepNum }}
                                @endif
                            </div>
                            <span class="text-xs font-semibold {{ $done ? 'text-ink' : 'text-ink-muted' }}">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </x-card>
        @else
            <x-alert type="error" message="This order was cancelled on {{ $order->cancelled_at?->format('d M Y, H:i') ?? 'record' }}." />
        @endif

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Items --}}
            <div class="lg:col-span-8 space-y-6">
                <x-card>
                    <h2 class="text-base font-semibold text-ink">Ordered Items</h2>
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($order->items as $item)
                            <li class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    @if ($item->product)
                                        <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product_name_snapshot }}" class="h-14 w-14 shrink-0 rounded-xl object-cover border border-line/60">
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-ink">{{ $item->product_name_snapshot }}</p>
                                        <p class="text-xs text-ink-muted tabular-nums">
                                            {{ $item->quantity }} {{ $item->unit_snapshot }} &times; {{ \App\Support\Currency::formatIdr($item->unit_price) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right space-y-1.5">
                                    <p class="shrink-0 text-sm font-bold text-ink tabular-nums">
                                        {{ \App\Support\Currency::formatIdr($item->line_total) }}
                                    </p>
                                    @if ($order->status === \App\Enums\OrderStatus::Delivered && $item->product)
                                        @if ($order->reviews->contains('product_id', $item->product_id))
                                            <x-badge variant="success">Reviewed &#10003;</x-badge>
                                        @else
                                            <a href="{{ route('products.show', $item->product) }}#write-review" class="inline-block text-xs font-semibold text-brand-600 hover:text-brand-800">
                                                Write Review &rarr;
                                            </a>
                                        @endif
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </x-card>

                @if ($order->notes)
                    <x-card padding="p-5">
                        <h2 class="text-sm font-semibold text-ink">Delivery Notes</h2>
                        <p class="mt-1 text-sm text-ink-muted">{{ $order->notes }}</p>
                    </x-card>
                @endif
            </div>

            {{-- Shipping & Payment Summary --}}
            <div class="lg:col-span-4 space-y-6">
                <x-card class="space-y-4">
                    <h2 class="text-base font-semibold text-ink">Payment Summary</h2>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-ink-muted">Subtotal</dt>
                            <dd class="font-medium text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($order->subtotal) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-ink-muted">{{ $order->shipping_method->label() }}</dt>
                            <dd class="font-medium text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($order->shipping_cost) }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-line pt-3 text-base">
                            <dt class="font-semibold text-ink">Total</dt>
                            <dd class="font-bold text-brand-700 tabular-nums">{{ \App\Support\Currency::formatIdr($order->total) }}</dd>
                        </div>
                    </dl>

                    @if ($order->payment)
                        <div class="border-t border-line pt-4 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-ink-muted">Payment Method</span>
                                <span class="font-semibold text-ink">{{ $order->payment->method->label() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-ink-muted">Payment Status</span>
                                <x-status-badge :status="$order->payment->status" />
                            </div>
                            @if ($order->payment->gateway_reference)
                                <div class="flex items-center justify-between">
                                    <span class="text-ink-muted">Reference</span>
                                    <span class="font-mono text-ink">{{ $order->payment->gateway_reference }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </x-card>

                <x-card class="space-y-2 text-sm">
                    <h2 class="text-base font-semibold text-ink">Shipping Address</h2>
                    <p class="font-medium text-ink">{{ $order->shipping_recipient }}</p>
                    <p class="text-ink-muted">{{ $order->shipping_phone }}</p>
                    <p class="text-ink-muted">{{ $order->formattedShippingAddress() }}</p>
                </x-card>
            </div>
        </div>
    </section>
</x-layouts.store>
