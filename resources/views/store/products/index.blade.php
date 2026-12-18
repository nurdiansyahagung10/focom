<x-layouts.store :title="($activeCategory ? $activeCategory->name.' — ' : '').'Shop Fresh Fruits — FreshMart'">
    <section
        class="mx-auto max-w-7xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-5 sm:space-y-7"
        x-data="{ filtersOpen: {{ $filters['min_price'] !== null || $filters['max_price'] !== null ? 'true' : 'false' }} }"
    >
        {{-- Open Minimalist Header --}}
        <div class="flex flex-wrap items-end justify-between gap-3 border-b border-line pb-6">
            <div class="space-y-1.5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">
                    FreshMart Marketplace
                </p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                    {{ $activeCategory ? $activeCategory->name : 'All Fresh Fruits' }}
                </h1>
                <p class="hidden sm:block max-w-2xl text-sm leading-relaxed text-ink-muted">
                    {{ $activeCategory?->description ?? 'Browse hand-selected local and seasonal fruits graded daily for sweetness, crunch, and freshness.' }}
                </p>
            </div>

            <span class="hidden sm:inline-flex rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink tabular-nums">
                {{ $products->total() }} {{ \Illuminate\Support\Str::plural('fruit', $products->total()) }} available
            </span>
        </div>

        {{-- Compact Mobile Search + Filter Toggle Bar (< lg) --}}
        <div class="lg:hidden space-y-3">
            <div class="flex items-center gap-2">
                <form method="GET" action="{{ route('shop.index') }}" class="relative flex-1">
                    @if ($filters['category'] !== '')
                        <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    @endif
                    @if ($filters['sort'] !== 'popular')
                        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                    @endif
                    @if ($filters['min_price'] !== null)
                        <input type="hidden" name="min_price" value="{{ $filters['min_price'] }}">
                    @endif
                    @if ($filters['max_price'] !== null)
                        <input type="hidden" name="max_price" value="{{ $filters['max_price'] }}">
                    @endif
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ $filters['search'] }}"
                        placeholder="Search mango, berries, apples..."
                        class="w-full rounded-full border border-white/90 bg-surface py-2.5 pl-10 pr-4 text-sm text-ink bento-shadow focus:border-brand-600 focus:outline-none"
                    >
                </form>

                <button
                    type="button"
                    @click="filtersOpen = !filtersOpen"
                    :class="filtersOpen ? 'bg-brand-600 text-white border-brand-600' : 'bg-surface text-ink border-white/90'"
                    class="inline-flex h-10.5 shrink-0 items-center gap-1.5 rounded-full border px-4 text-xs font-semibold bento-shadow transition cursor-pointer"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="6" y2="6"/><line x1="8" x2="16" y1="12" y2="12"/><line x1="11" x2="13" y1="18" y2="18"/></svg>
                    <span>Filter</span>
                </button>
            </div>

            {{-- Collapsible Mobile Price Filter Panel --}}
            <div x-cloak x-show="filtersOpen" x-transition class="rounded-3xl border border-white/90 bg-surface p-4 bento-shadow">
                <form method="GET" action="{{ route('shop.index') }}" class="space-y-3">
                    @if ($filters['category'] !== '')
                        <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    @endif
                    @if ($filters['search'] !== '')
                        <input type="hidden" name="search" value="{{ $filters['search'] }}">
                    @endif
                    @if ($filters['sort'] !== 'popular')
                        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                    @endif

                    <p class="text-[11px] font-semibold uppercase tracking-widest text-ink-muted">Price Range (IDR)</p>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="min_price" min="0" step="5000" value="{{ $filters['min_price'] }}" placeholder="Min" class="w-full rounded-full border border-line bg-canvas px-3.5 py-2 text-xs text-ink focus:border-brand-600 focus:outline-none">
                        <input type="number" name="max_price" min="0" step="5000" value="{{ $filters['max_price'] }}" placeholder="Max" class="w-full rounded-full border border-line bg-canvas px-3.5 py-2 text-xs text-ink focus:border-brand-600 focus:outline-none">
                    </div>
                    <div class="flex gap-2">
                        <x-button type="submit" variant="dark" size="sm" class="w-full">Apply Price</x-button>
                        @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['min_price'] !== null || $filters['max_price'] !== null)
                            <x-button :href="route('shop.index')" variant="outline" size="sm">Reset</x-button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Quick Horizontal Category Pill Strip (Scrollbar Hidden) --}}
        <div class="-mx-4 px-4 sm:mx-0 sm:px-0 flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
            <a
                href="{{ route('shop.index', array_filter(['search' => $filters['search'], 'sort' => $filters['sort']])) }}"
                class="shrink-0 rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeCategory === null ? 'bg-obsidian text-[#F5EFE5]' : 'bg-surface text-ink-muted border border-line hover:border-obsidian hover:text-ink' }}"
            >
                All Fruits
            </a>
            @foreach ($categories as $category)
                <a
                    href="{{ route('shop.index', array_filter(['category' => $category->slug, 'search' => $filters['search'], 'sort' => $filters['sort']])) }}"
                    class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold transition {{ $activeCategory?->id === $category->id ? 'bg-obsidian text-[#F5EFE5]' : 'bg-surface text-ink-muted border border-line hover:border-obsidian hover:text-ink' }}"
                >
                    <span>{{ $category->name }}</span>
                    <span class="{{ $activeCategory?->id === $category->id ? 'text-[#EAE0D0]/80' : 'text-ink-muted/70' }} tabular-nums">{{ $category->products_count }}</span>
                </a>
            @endforeach
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Desktop Filter Sidebar --}}
            <aside class="hidden lg:block lg:col-span-3 space-y-5">
                <x-card padding="p-5" class="space-y-5 sticky top-24">
                    <form method="GET" action="{{ route('shop.index') }}" class="space-y-5">
                        @if ($filters['category'] !== '')
                            <input type="hidden" name="category" value="{{ $filters['category'] }}">
                        @endif
                        @if ($filters['sort'] !== 'popular')
                            <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                        @endif

                        <div class="space-y-2">
                            <label for="catalog-search" class="text-[11px] font-semibold uppercase tracking-widest text-ink-muted">Search</label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                                <input
                                    id="catalog-search"
                                    type="text"
                                    name="search"
                                    value="{{ $filters['search'] }}"
                                    placeholder="Mango, apple, berry..."
                                    class="w-full rounded-full border border-line bg-canvas py-2.5 pl-10 pr-4 text-sm text-ink focus:border-brand-600 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="space-y-2">
                            <p class="text-[11px] font-semibold uppercase tracking-widest text-ink-muted">Price Range (IDR)</p>
                            <div class="grid grid-cols-2 gap-2">
                                <input
                                    type="number"
                                    name="min_price"
                                    min="0"
                                    step="5000"
                                    value="{{ $filters['min_price'] }}"
                                    placeholder="Min"
                                    class="w-full rounded-full border border-line bg-canvas px-3.5 py-2 text-xs text-ink focus:border-brand-600 focus:outline-none"
                                >
                                <input
                                    type="number"
                                    name="max_price"
                                    min="0"
                                    step="5000"
                                    value="{{ $filters['max_price'] }}"
                                    placeholder="Max"
                                    class="w-full rounded-full border border-line bg-canvas px-3.5 py-2 text-xs text-ink focus:border-brand-600 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <x-button type="submit" variant="dark" size="sm" class="w-full">Apply</x-button>
                            @if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['min_price'] !== null || $filters['max_price'] !== null)
                                <x-button :href="route('shop.index')" variant="outline" size="sm">Reset</x-button>
                            @endif
                        </div>
                    </form>
                </x-card>
            </aside>

            {{-- Product Grid --}}
            <div class="lg:col-span-9 space-y-5">
                {{-- Clean Single-Row Result Count & Sort Bar --}}
                <div class="flex items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5 text-xs text-ink-muted">
                        <span class="font-medium text-ink tabular-nums">{{ $products->total() }} fruits</span>
                        @if ($filters['search'] !== '')
                            <x-badge variant="brand">"{{ $filters['search'] }}"</x-badge>
                        @endif
                        @if ($filters['min_price'] !== null || $filters['max_price'] !== null)
                            <x-badge variant="neutral">
                                {{ $filters['min_price'] ? \App\Support\Currency::formatIdr($filters['min_price']) : 'Rp 0' }}&ndash;{{ $filters['max_price'] ? \App\Support\Currency::formatIdr($filters['max_price']) : 'Any' }}
                            </x-badge>
                        @endif
                    </div>

                    <form method="GET" action="{{ route('shop.index') }}" class="flex shrink-0 items-center gap-2">
                        @foreach (['search', 'category', 'min_price', 'max_price'] as $param)
                            @if (request()->filled($param))
                                <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                            @endif
                        @endforeach
                        <label for="sort-select" class="hidden sm:inline text-xs font-medium text-ink-muted">Sort:</label>
                        <select
                            id="sort-select"
                            name="sort"
                            onchange="this.form.submit()"
                            class="rounded-full border border-line bg-surface px-3.5 py-2 text-xs font-semibold text-ink focus:border-obsidian focus:outline-none cursor-pointer"
                        >
                            <option value="popular" @selected($filters['sort'] === 'popular')>Most Popular</option>
                            <option value="newest" @selected($filters['sort'] === 'newest')>Newest Harvest</option>
                            <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Price: High to Low</option>
                        </select>
                    </form>
                </div>

                @if ($products->isNotEmpty())
                    <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-6 sm:gap-y-10 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="pt-4">
                        {{ $products->links() }}
                    </div>
                @else
                    <x-empty-state
                        title="No fruits matched your search"
                        description="Try clearing a filter or exploring another category to see today's freshest picks."
                    >
                        <x-button :href="route('shop.index')" variant="dark" size="sm">Browse All Fruits</x-button>
                    </x-empty-state>
                @endif
            </div>
        </div>
    </section>
</x-layouts.store>
