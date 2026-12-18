<x-layouts.store title="Shopping Cart — FreshMart">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:py-12 sm:px-6 lg:px-8 space-y-8">
        {{-- Editorial Header --}}
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div class="space-y-1.5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">
                    Your Basket
                </p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                    Shopping Cart
                    @if ($items->isNotEmpty())
                        <span class="ml-1.5 text-lg font-medium text-ink-muted tabular-nums">({{ $items->sum('quantity') }})</span>
                    @endif
                </h1>
            </div>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink transition hover:border-obsidian hover:bg-obsidian hover:text-[#F5EFE5]">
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
            <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                {{-- Unified Clean Cart Sheet --}}
                <div class="lg:col-span-8 overflow-hidden rounded-3xl border border-line bg-surface">
                    <div class="hidden sm:grid sm:grid-cols-12 gap-4 border-b border-line bg-canvas-subtle/45 px-6 py-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-muted">
                        <div class="col-span-6">Product</div>
                        <div class="col-span-3 text-center">Quantity</div>
                        <div class="col-span-3 text-right">Subtotal</div>
                    </div>

                    <div class="divide-y divide-line">
                        @foreach ($items as $line)
                            @php($product = $line['product'])
                            <div class="p-4 sm:p-6">
                                <div class="grid gap-4 sm:grid-cols-12 sm:items-center">
                                    {{-- Product Info --}}
                                    <div class="sm:col-span-6 flex items-center gap-4 min-w-0">
                                        <a href="{{ route('products.show', $product) }}" class="h-20 w-20 sm:h-22 sm:w-22 shrink-0 overflow-hidden rounded-2xl border border-line/70 bg-white">
                                            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-300 hover:scale-105">
                                        </a>
                                        <div class="min-w-0 space-y-1">
                                            @if ($product->category)
                                                <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-ink-muted truncate">
                                                    {{ $product->category->name }}
                                                </p>
                                            @endif
                                            <a href="{{ route('products.show', $product) }}" class="block truncate text-sm sm:text-base font-semibold text-ink transition hover:text-brand-600">
                                                {{ $product->name }}
                                            </a>
                                            <p class="text-xs sm:text-sm text-ink-muted tabular-nums">
                                                {{ \App\Support\Currency::formatIdr($product->price) }}
                                                <span class="text-xs">/ {{ $product->unit->label() }}</span>
                                            </p>
                                            <p class="text-[11px] text-ink-muted/80">{{ $product->stock }} in stock</p>
                                        </div>
                                    </div>

                                    {{-- Quantity Stepper --}}
                                    <div class="sm:col-span-3 flex items-center justify-between sm:justify-center">
                                        <span class="text-xs font-medium text-ink-muted sm:hidden">Quantity</span>
                                        <form method="POST" action="{{ route('cart.update', $product) }}">
                                            @csrf
                                            @method('PATCH')
                                            <div class="inline-flex items-center rounded-full border border-line bg-canvas p-1">
                                                <button
                                                    type="submit"
                                                    name="quantity"
                                                    value="{{ max(0, $line['quantity'] - 1) }}"
                                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-surface text-sm font-medium text-ink transition hover:bg-obsidian hover:text-[#F5EFE5] cursor-pointer"
                                                    aria-label="Decrease quantity"
                                                >&minus;</button>
                                                <span class="w-9 text-center text-xs sm:text-sm font-semibold text-ink tabular-nums">{{ $line['quantity'] }}</span>
                                                <button
                                                    type="submit"
                                                    name="quantity"
                                                    value="{{ min($product->stock, $line['quantity'] + 1) }}"
                                                    @disabled($line['quantity'] >= $product->stock)
                                                    class="flex h-7 w-7 items-center justify-center rounded-full bg-surface text-sm font-medium text-ink transition hover:bg-obsidian hover:text-[#F5EFE5] disabled:opacity-35 disabled:hover:bg-surface disabled:hover:text-ink cursor-pointer"
                                                    aria-label="Increase quantity"
                                                >+</button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Line Total & Remove --}}
                                    <div class="sm:col-span-3 flex items-center justify-between border-t border-line/60 pt-3 sm:border-0 sm:pt-0 sm:flex-col sm:items-end sm:gap-1.5">
                                        <p class="text-sm sm:text-base font-semibold text-ink tabular-nums">
                                            {{ \App\Support\Currency::formatIdr($line['line_total']) }}
                                        </p>
                                        <form method="POST" action="{{ route('cart.destroy', $product) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium text-ink-muted transition hover:bg-red-50 hover:text-danger cursor-pointer"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                                                <span>Remove</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Matte Charcoal Order Summary --}}
                <div class="lg:col-span-4">
                    <div class="sticky top-24 rounded-3xl bg-obsidian p-6 sm:p-7 text-[#F5EFE5] border border-obsidian-line space-y-6">
                        <div class="space-y-1">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-lime-fresh">Summary</p>
                            <h2 class="font-display text-2xl font-semibold tracking-tight">Order Summary</h2>
                        </div>

                        <dl class="space-y-3.5 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="text-[#EAE0D0]/70">Subtotal ({{ $items->sum('quantity') }} items)</dt>
                                <dd class="font-semibold text-[#F5EFE5] tabular-nums">{{ \App\Support\Currency::formatIdr($subtotal) }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-[#EAE0D0]/70">Estimated Shipping</dt>
                                <dd class="font-semibold text-[#F5EFE5] tabular-nums">{{ \App\Support\Currency::formatIdr($estimatedShipping) }}</dd>
                            </div>
                            <div class="flex items-center justify-between border-t border-obsidian-line pt-4">
                                <dt class="text-sm font-medium text-[#EAE0D0]/85">Estimated Total</dt>
                                <dd class="font-display text-2xl font-semibold tracking-tight text-[#F5EFE5] tabular-nums">{{ \App\Support\Currency::formatIdr($grandTotal) }}</dd>
                            </div>
                        </dl>

                        <div class="space-y-3 pt-1">
                            @auth
                                <a
                                    href="{{ route('checkout.create') }}"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#F5EFE5] px-6 py-3.5 text-sm font-semibold text-obsidian transition hover:bg-white"
                                >
                                    <span>Proceed to Checkout</span>
                                    <span>&rarr;</span>
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#F5EFE5] px-6 py-3.5 text-sm font-semibold text-obsidian transition hover:bg-white"
                                >
                                    <span>Sign In to Checkout</span>
                                    <span>&rarr;</span>
                                </a>
                                <p class="text-center text-xs text-[#EAE0D0]/60">
                                    Your cart items will be saved automatically after signing in.
                                </p>
                            @endauth
                        </div>

                        <div class="border-t border-obsidian-line pt-4 space-y-2 text-[11px] text-[#EAE0D0]/65">
                            <p class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 shrink-0 text-lime-fresh" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                                Packed chilled in eco-conscious breathable boxes
                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="h-3.5 w-3.5 shrink-0 text-lime-fresh" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                                24-hour freshness replacement guarantee
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>
</x-layouts.store>
