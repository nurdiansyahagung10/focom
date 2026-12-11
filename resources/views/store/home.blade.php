<x-layouts.store title="FreshMart — Fresh Fruits, Delivered to Your Door">
    @php
        $heroSlides = $bestSellers->take(3)->values();
    @endphp

    {{-- Clean Minimalist Editorial Hero with Interactive Harvest Slider --}}
    <section class="mx-auto max-w-7xl px-4 pt-6 pb-8 sm:px-6 sm:pt-10 sm:pb-12 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Left: Clear Value Proposition & 2 Distinct CTAs --}}
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full bg-lime-soft px-3.5 py-1.5 text-xs font-semibold text-brand-800">
                    <span class="h-2 w-2 rounded-full bg-brand-600"></span>
                    Fresh Local Harvest &middot; Daily Cold Delivery
                </span>

                <h1 class="font-display text-4xl font-semibold tracking-tight text-ink sm:text-5xl lg:text-[54px] lg:leading-[1.06]">
                    Fresh Fruits, Delivered to Your Door.
                </h1>

                <p class="max-w-lg text-base leading-relaxed text-ink-muted">
                    Hand-selected mangoes, crisp apples, juicy citrus, and highland berries sourced directly from local orchards. Graded for peak ripeness and backed by verified buyer reviews.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <x-button :href="route('shop.index')" variant="dark" size="lg">
                        Shop Fresh Fruits
                    </x-button>
                    <x-button :href="route('categories.index')" variant="outline" size="lg">
                        Browse Categories
                    </x-button>
                </div>

                {{-- Non-clickable Trust Metrics --}}
                <div class="grid grid-cols-3 gap-4 border-t border-line pt-6 max-w-md">
                    <div>
                        <p class="text-lg font-bold text-brand-800">24+ Fruits</p>
                        <p class="text-xs text-ink-muted">Curated daily stock</p>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-brand-800">2–4 Hours</p>
                        <p class="text-xs text-ink-muted">Instant cold pack</p>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-brand-800">Verified</p>
                        <p class="text-xs text-ink-muted">Honest buyer reviews</p>
                    </div>
                </div>
            </div>

            {{-- Right: Interactive Top-3 Harvest Showcase (Each slide links to its own product & real Add to Cart) --}}
            <div class="lg:col-span-6">
                @if ($heroSlides->isNotEmpty())
                    <div
                        x-data="{ active: 0, total: {{ $heroSlides->count() }} }"
                        class="relative overflow-hidden rounded-[1.85rem] bg-canvas-subtle p-4 sm:p-5"
                    >
                        @foreach ($heroSlides as $index => $slide)
                            <div
                                x-show="active === {{ $index }}"
                                x-transition:enter="transition ease-out duration-250"
                                x-transition:enter-start="opacity-0 scale-[0.98]"
                                x-transition:enter-end="opacity-100 scale-100"
                                @if ($index > 0) x-cloak @endif
                                class="space-y-4"
                            >
                                <a href="{{ route('products.show', $slide) }}" class="group relative block aspect-[4/3] overflow-hidden rounded-[1.4rem] bg-surface">
                                    <img
                                        src="{{ $slide->primaryImageUrl() }}"
                                        alt="{{ $slide->name }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                    <span class="glass-panel absolute top-3 left-3 rounded-full px-3 py-1 text-[11px] font-semibold text-brand-800">
                                        Today's Pick #{{ $index + 1 }}
                                    </span>
                                    @if (($slide->visible_reviews_count ?? 0) > 0)
                                        <span class="glass-panel absolute top-3 right-3 inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold text-ink">
                                            <span class="text-amber-500">&#9733;</span>
                                            {{ number_format((float) $slide->visible_reviews_avg_rating, 1) }}
                                        </span>
                                    @endif
                                </a>

                                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-surface px-5 py-4 border border-line/60">
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-600">
                                            {{ $slide->category?->name ?? 'Fresh Harvest' }}
                                        </p>
                                        <a href="{{ route('products.show', $slide) }}" class="block truncate font-display text-xl font-semibold text-ink hover:text-brand-600">
                                            {{ $slide->name }}
                                        </a>
                                        <p class="mt-0.5 text-sm font-bold text-brand-700 tabular-nums">
                                            {{ \App\Support\Currency::formatIdr($slide->price) }}
                                            <span class="text-xs font-normal text-ink-muted">/ {{ $slide->unit->label() }}</span>
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('products.show', $slide) }}" class="rounded-full border border-line bg-canvas px-4 py-2 text-xs font-semibold text-ink transition hover:border-brand-600 hover:text-brand-600">
                                            Details
                                        </a>
                                        @if ($slide->isInStock())
                                            <form method="POST" action="{{ route('cart.store') }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $slide->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="rounded-full bg-brand-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-800 cursor-pointer">
                                                    + Add to Cart
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Slider Controls & Minimalist Dots --}}
                        @if ($heroSlides->count() > 1)
                            <div class="mt-4 flex items-center justify-between px-1">
                                <div class="flex items-center gap-1.5">
                                    @foreach ($heroSlides as $index => $slide)
                                        <button
                                            type="button"
                                            @click="active = {{ $index }}"
                                            :class="active === {{ $index }} ? 'w-6 bg-brand-600' : 'w-2 bg-ink-muted/30 hover:bg-ink-muted/60'"
                                            class="h-2 rounded-full transition-all duration-200 cursor-pointer"
                                            aria-label="Show pick {{ $index + 1 }}"
                                        ></button>
                                    @endforeach
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="active = (active - 1 + total) % total"
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-surface text-ink shadow-xs transition hover:bg-brand-600 hover:text-white cursor-pointer"
                                        aria-label="Previous fruit"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m15 18-6-6 6-6"/></svg>
                                    </button>
                                    <button
                                        type="button"
                                        @click="active = (active + 1) % total"
                                        class="flex h-8 w-8 items-center justify-center rounded-full bg-surface text-ink shadow-xs transition hover:bg-brand-600 hover:text-white cursor-pointer"
                                        aria-label="Next fruit"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 18 6-6-6-6"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Featured Categories --}}
    <section id="categories" class="mx-auto max-w-7xl px-4 py-7 sm:py-11 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">Browse by Aisle</p>
                <h2 class="mt-1 font-display text-3xl font-semibold text-ink">Featured Categories</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink transition hover:border-brand-600 hover:text-brand-600">
                View all &rsaquo;
            </a>
        </div>

        <div class="mt-7 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-5">
            @foreach ($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="group rounded-[1.75rem] border border-white/90 bg-surface p-3.5 bento-shadow transition duration-200 hover:-translate-y-1">
                    @if ($category->imageUrl())
                        <div class="aspect-[4/3] overflow-hidden rounded-[1.25rem] bg-canvas-subtle">
                            <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                        </div>
                    @endif
                    <div class="mt-3.5 px-1 flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-semibold text-ink group-hover:text-brand-600">{{ $category->name }}</h3>
                            <p class="text-xs text-ink-muted tabular-nums">{{ $category->products_count }} items</p>
                        </div>
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-canvas-subtle text-xs text-ink-muted transition group-hover:bg-brand-600 group-hover:text-white">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Best-Selling Products --}}
    <section id="featured-products" class="mx-auto max-w-7xl px-4 py-7 sm:py-11 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">Local Favorites</p>
                <h2 class="mt-1 font-display text-3xl font-semibold text-ink">Best-Selling Fruits</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink transition hover:border-brand-600 hover:text-brand-600">
                Shop all fruits &rsaquo;
            </a>
        </div>

        <div class="mt-7 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @forelse ($bestSellers as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="sm:col-span-2 lg:col-span-4">
                    <x-empty-state title="No products available yet" description="Fresh fruits will appear here once added to the catalog." />
                </div>
            @endforelse
        </div>
    </section>

    {{-- Why Choose FreshMart --}}
    <section class="mx-auto max-w-7xl px-4 py-7 sm:py-11 sm:px-6 lg:px-8">
        <div class="rounded-[1.75rem] sm:rounded-[2.25rem] border border-white/80 bg-canvas-subtle/75 p-5 sm:p-9">
            <div class="max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">Our Promise</p>
                <h2 class="mt-1 font-display text-2xl sm:text-3xl font-semibold text-ink">Why Choose FreshMart</h2>
            </div>

            <div class="mt-5 sm:mt-7 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ([
                    ['num' => '01', 'title' => 'Fresh Quality', 'desc' => 'Every batch is inspected for firmness, aroma, and natural sweetness before packing.'],
                    ['num' => '02', 'title' => 'Fast Delivery', 'desc' => 'Temperature-conscious couriers bring your order straight to your doorstep.'],
                    ['num' => '03', 'title' => 'Trusted Products', 'desc' => 'Sourced directly from verified local growers with transparent origin specs.'],
                    ['num' => '04', 'title' => 'Easy Shopping', 'desc' => 'Streamlined checkout, live order tracking, and honest verified reviews.'],
                ] as $feature)
                    <div class="rounded-[1.35rem] sm:rounded-[1.5rem] bg-surface p-4 sm:p-5 border border-line/60 shadow-xs space-y-2.5">
                        <span class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-full bg-lime-soft text-[11px] sm:text-xs font-bold text-brand-800">{{ $feature['num'] }}</span>
                        <h3 class="text-sm sm:text-base font-semibold text-ink">{{ $feature['title'] }}</h3>
                        <p class="text-[11px] sm:text-xs leading-relaxed text-ink-muted">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Customer Testimonials --}}
    <section class="mx-auto max-w-7xl px-4 pt-7 pb-2 sm:py-10 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">Honest Feedback</p>
            <h2 class="mt-1 font-display text-2xl sm:text-3xl font-semibold text-ink">Loved by Fruit Lovers</h2>
        </div>

        <div class="mt-6 sm:mt-8 grid gap-4 sm:gap-5 md:grid-cols-3">
            @foreach ([
                ['name' => 'Ayu Pratama', 'city' => 'Jakarta Selatan', 'quote' => 'Mangga Harumanisnya manis banget dan sampai masih segar. Packaging-nya rapi tanpa ada buah yang memar.'],
                ['name' => 'Budi Santoso', 'city' => 'Bandung', 'quote' => 'Pengiriman cepat dan apel Fujinya renyah semua. Jadi langganan belanja buah mingguan untuk keluarga.'],
                ['name' => 'Nadia Kusuma', 'city' => 'Surabaya', 'quote' => 'Suka sekali karena stok jelas, checkout gampang, dan ulasan pembeli lain benar-benar membantu memilih buah.'],
            ] as $testimonial)
                <div class="flex flex-col justify-between gap-4 rounded-[1.5rem] sm:rounded-[1.75rem] border border-white/90 bg-surface p-5 sm:p-6 bento-shadow">
                    <p class="text-sm leading-relaxed text-ink">"{{ $testimonial['quote'] }}"</p>
                    <div class="flex items-center justify-between border-t border-line pt-4">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ $testimonial['name'] }}</p>
                            <p class="text-xs text-ink-muted">{{ $testimonial['city'] }}</p>
                        </div>
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-500">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.store>
