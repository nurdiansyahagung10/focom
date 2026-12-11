<x-layouts.store title="Shopping Cart — FreshMart">
    <section class="mx-auto max-w-7xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center rounded-full bg-lime-soft px-3.5 py-1 text-xs font-semibold text-brand-800">
                    Your Basket
                </span>
                <h1 class="font-display text-4xl font-semibold text-ink">Shopping Cart</h1>
            </div>
            <a href="{{ route('shop.index') }}" class="rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink transition hover:border-obsidian">
                &larr; Continue Shopping
            </a>
        </div>

        @if ($errors->any())
            <x-alert type="error" :message="$errors->first()" />
        @endif

        @if ($items->isEmpty())
            <x-empty-state
                title="Your fruit basket is empty"
                description="Explore our freshly harvested mangoes, crisp apples, citrus, and highland berries."
            >
                <x-button :href="route('shop.index')" variant="dark" size="lg">Browse Fresh Fruits</x-button>
            </x-empty-state>
        @else
            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Cart Items --}}
                <div class="lg:col-span-8 space-y-4">
                    @foreach ($items as $line)
                        @php($product = $line['product'])
                        <x-card padding="p-4 sm:p-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-center gap-4">
                                    <a href="{{ route('products.show', $product) }}" class="h-22 w-22 shrink-0 overflow-hidden rounded-2xl bg-canvas-subtle">
                                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                    </a>
                                    <div class="space-y-1">
                                        @if ($product->category)
                                            <p class="text-[10px] font-semibold uppercase tracking-widest text-brand-600">{{ $product->category->name }}</p>
                                        @endif
                                        <a href="{{ route('products.show', $product) }}" class="text-base font-semibold text-ink hover:text-brand-600">
                                            {{ $product->name }}
                                        </a>
                                        <p class="text-sm text-ink-muted tabular-nums">
                                            {{ \App\Support\Currency::formatIdr($product->price) }} / {{ $product->unit->label() }}
                                        </p>
                                        <p class="text-xs text-ink-muted">{{ $product->stock }} available</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-4 sm:justify-end">
                                    <form method="POST" action="{{ route('cart.update', $product) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <div class="inline-flex items-center rounded-full bg-canvas-subtle p-1">
                                            <button
                                                type="submit"
                                                name="quantity"
                                                value="{{ max(0, $line['quantity'] - 1) }}"
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-surface text-ink shadow-xs transition hover:bg-brand-600 hover:text-white cursor-pointer"
                                                aria-label="Decrease quantity"
                                            >&minus;</button>
                                            <span class="w-9 text-center text-sm font-bold text-ink tabular-nums">{{ $line['quantity'] }}</span>
                                            <button
                                                type="submit"
                                                name="quantity"
                                                value="{{ min($product->stock, $line['quantity'] + 1) }}"
                                                @disabled($line['quantity'] >= $product->stock)
                                                class="flex h-7 w-7 items-center justify-center rounded-full bg-surface text-ink shadow-xs transition hover:bg-brand-600 hover:text-white disabled:opacity-40 cursor-pointer"
                                                aria-label="Increase quantity"
                                            >+</button>
                                        </div>
                                    </form>

                                    <div class="text-right min-w-28">
                                        <p class="text-base font-bold text-ink tabular-nums">
                                            {{ \App\Support\Currency::formatIdr($line['line_total']) }}
                                        </p>
                                        <form method="POST" action="{{ route('cart.destroy', $product) }}" class="mt-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-danger hover:underline cursor-pointer">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </x-card>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-4">
                    <x-card class="sticky top-24 space-y-5">
                        <h2 class="font-display text-2xl font-semibold text-ink">Order Summary</h2>

                        <dl class="space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="text-ink-muted">Subtotal ({{ $items->sum('quantity') }} items)</dt>
                                <dd class="font-semibold text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($subtotal) }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-ink-muted">Estimated Shipping</dt>
                                <dd class="font-semibold text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($estimatedShipping) }}</dd>
                            </div>
                            <div class="flex items-center justify-between border-t border-line pt-3 text-base">
                                <dt class="font-semibold text-ink">Estimated Total</dt>
                                <dd class="font-display text-xl font-bold text-ink tabular-nums">{{ \App\Support\Currency::formatIdr($grandTotal) }}</dd>
                            </div>
                        </dl>

                        @auth
                            <x-button :href="route('checkout.create')" variant="dark" size="lg" class="w-full">
                                Proceed to Checkout
                            </x-button>
                        @else
                            <x-button :href="route('login')" variant="dark" size="lg" class="w-full">
                                Sign In to Checkout
                            </x-button>
                            <p class="text-center text-xs text-ink-muted">
                                Your cart items will be saved automatically after signing in.
                            </p>
                        @endauth
                    </x-card>
                </div>
            </div>
        @endif
    </section>
</x-layouts.store>
