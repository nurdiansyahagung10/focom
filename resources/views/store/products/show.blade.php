<x-layouts.store :title="$product->name.' — FreshMart'">
    @php
        $gallery = $product->images->isNotEmpty()
            ? $product->images->map(fn ($img): array => ['url' => $img->imageUrl(), 'alt' => $img->alt_text ?? $product->name])->values()->all()
            : [['url' => $product->primaryImageUrl(), 'alt' => $product->name]];
    @endphp

    <section class="mx-auto max-w-7xl px-4 py-6 sm:py-8 sm:px-6 lg:px-8 space-y-10 sm:space-y-14">
        {{-- Pill Breadcrumb --}}
        <nav class="inline-flex flex-wrap items-center gap-2 rounded-full bg-canvas-subtle/80 px-4 py-2 text-xs text-ink-muted" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-brand-700">Shop</a>
            @if ($product->category)
                <span>/</span>
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-brand-700">
                    {{ $product->category->name }}
                </a>
            @endif
            <span>/</span>
            <span class="font-semibold text-ink">{{ $product->name }}</span>
        </nav>

        {{-- Main Product Showcase (Open Canvas + Soft Bento Gallery) --}}
        <div class="grid items-start gap-10 lg:grid-cols-12">
            {{-- Interactive Gallery --}}
            <div
                class="lg:col-span-6 space-y-4"
                x-data="{ activeImage: @js($gallery[0]['url']) }"
            >
                <div class="relative aspect-square overflow-hidden rounded-[2rem] bg-canvas-subtle p-3.5">
                    <img
                        :src="activeImage"
                        alt="{{ $product->name }}"
                        class="h-full w-full rounded-[1.5rem] object-cover"
                    >
                    @if ($ratingSummary['total'] > 0)
                        <span class="glass-panel absolute top-6 right-6 inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold text-ink">
                            <span class="text-amber-500">&#9733;</span>
                            <span>{{ number_format($ratingSummary['average'], 1) }}</span>
                            <span class="font-normal text-ink-muted">({{ $ratingSummary['total'] }})</span>
                        </span>
                    @endif
                </div>

                @if (count($gallery) > 1)
                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($gallery as $img)
                            <button
                                type="button"
                                @click="activeImage = @js($img['url'])"
                                :class="activeImage === @js($img['url']) ? 'ring-2 ring-obsidian opacity-100' : 'opacity-65 hover:opacity-100'"
                                class="aspect-square overflow-hidden rounded-2xl bg-canvas-subtle p-1 transition cursor-pointer"
                            >
                                <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}" class="h-full w-full rounded-xl object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details & Purchase Panel --}}
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($product->category)
                            <x-badge variant="lime">{{ $product->category->name }}</x-badge>
                        @endif
                        @if (! $product->isInStock())
                            <x-badge variant="danger">Out of Stock</x-badge>
                        @elseif ($product->isLowStock())
                            <x-badge variant="warning">{{ $product->stockStatusLabel() }}</x-badge>
                        @else
                            <x-badge variant="success">In Stock ({{ $product->stock }} available)</x-badge>
                        @endif
                    </div>

                    <h1 class="font-display text-4xl font-semibold tracking-tight text-ink sm:text-[42px] sm:leading-tight">
                        {{ $product->name }}
                    </h1>

                    <p class="text-xs text-ink-muted">
                        <span class="font-mono">{{ $product->sku }}</span> &middot; {{ $product->sold_count }} sold
                    </p>
                </div>

                <div class="flex items-baseline gap-2.5 border-y border-line py-5">
                    <span class="font-display text-3xl font-bold text-ink tabular-nums">
                        {{ \App\Support\Currency::formatIdr($product->price) }}
                    </span>
                    <span class="text-sm text-ink-muted">
                        / {{ $product->unit->label() }}
                        @if ($product->unit_weight_grams)
                            &middot; approx. {{ number_format($product->unit_weight_grams) }}g
                        @endif
                    </span>
                </div>

                <p class="text-sm leading-relaxed text-ink-muted">
                    {{ $product->description }}
                </p>

                {{-- Quantity Selector + Add to Cart --}}
                <form
                    method="POST"
                    action="{{ route('cart.store') }}"
                    data-cart-add
                    data-product-image="{{ $product->primaryImageUrl() }}"
                    x-data="{ qty: 1, max: {{ max(1, $product->stock) }} }"
                    class="rounded-3xl border border-line bg-surface p-5 space-y-4"
                >
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <span class="text-sm font-semibold text-ink">Quantity ({{ $product->unit->label() }})</span>
                        <div class="inline-flex items-center rounded-full bg-canvas-subtle p-1">
                            <button
                                type="button"
                                @click="qty = Math.max(1, qty - 1)"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-surface text-ink shadow-xs transition hover:bg-brand-600 hover:text-white cursor-pointer"
                                aria-label="Decrease quantity"
                            >&minus;</button>
                            <input
                                type="number"
                                name="quantity"
                                x-model.number="qty"
                                min="1"
                                :max="max"
                                class="w-12 border-0 bg-transparent text-center text-sm font-bold text-ink focus:outline-none tabular-nums"
                                aria-label="Quantity"
                            >
                            <button
                                type="button"
                                @click="qty = Math.min(max, qty + 1)"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-surface text-ink shadow-xs transition hover:bg-brand-600 hover:text-white cursor-pointer"
                                aria-label="Increase quantity"
                            >+</button>
                        </div>
                    </div>

                    <x-form.error name="quantity" />

                    @if ($product->isInStock())
                        <x-button type="submit" variant="dark" size="lg" class="w-full">
                            + Add to Cart
                        </x-button>
                    @else
                        <x-button type="button" variant="outline" size="lg" class="w-full" disabled>
                            Out of Stock
                        </x-button>
                    @endif
                </form>

                {{-- Specifications --}}
                @if (! empty($product->specifications))
                    <x-card padding="p-5">
                        <h2 class="text-[11px] font-semibold uppercase tracking-widest text-brand-700">Product Specifications</h2>
                        <dl class="mt-4 divide-y divide-line text-sm">
                            @foreach ($product->specifications as $specKey => $specValue)
                                <div class="grid grid-cols-3 gap-4 py-2.5 first:pt-0 last:pb-0">
                                    <dt class="font-medium text-ink-muted">{{ $specKey }}</dt>
                                    <dd class="col-span-2 font-medium text-ink">{{ $specValue }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </x-card>
                @endif
            </div>
        </div>

        {{-- Store Reviews Callout --}}
        <section id="write-review" class="border-t border-line pt-12">
            <div class="flex flex-col gap-6 rounded-3xl border border-line bg-surface p-6 sm:p-8 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-xl space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Ulasan Toko</p>
                    <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">
                        Puas berbelanja di FreshMart?
                    </h2>
                    <p class="text-sm leading-relaxed text-ink-muted">
                        Baca cerita jujur pelanggan lain atau bagikan pengalaman Anda tentang kesegaran buah, kemasan, dan pengiriman kami.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <x-button :href="route('store-reviews.index')" variant="outline" size="md">
                        Lihat Semua &amp; Analisis
                    </x-button>
                    <x-button :href="route('home').'#store-reviews'" variant="dark" size="md">
                        Tulis Ulasan Toko &rarr;
                    </x-button>
                </div>
            </div>
        </section>

        {{-- Related Fruits --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="border-t border-line pt-12 space-y-6">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">More in {{ $product->category?->name }}</p>
                        <h2 class="mt-1 font-display text-3xl font-semibold text-ink">You Might Also Like</h2>
                    </div>
                    @if ($product->category)
                        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink transition hover:border-obsidian">
                            View category &rsaquo;
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </section>
</x-layouts.store>
