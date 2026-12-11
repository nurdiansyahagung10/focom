<x-layouts.store title="Fruit Categories — FreshMart">
    <section class="mx-auto max-w-7xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-8">
        {{-- Open Minimalist Header --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center rounded-full bg-lime-soft px-3.5 py-1 text-xs font-semibold text-brand-800">
                    FreshMart Aisles
                </span>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-5xl">
                    Browse by Category
                </h1>
                <p class="max-w-2xl text-sm leading-relaxed text-ink-muted">
                    Explore our curated fruit aisles—from fragrant Indonesian tropical harvests to crisp orchard apples and highland berries.
                </p>
            </div>

            <x-button :href="route('shop.index')" variant="outline" size="sm">
                View All Fruits &rarr;
            </x-button>
        </div>

        {{-- Categories Grid --}}
        @if ($categories->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                    <article class="group flex flex-col overflow-hidden rounded-[1.75rem] border border-white/90 bg-surface p-3.5 bento-shadow transition duration-200 hover:-translate-y-1">
                        <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="relative aspect-[16/10] overflow-hidden rounded-[1.3rem] bg-canvas-subtle">
                            @if ($category->imageUrl())
                                <img
                                    src="{{ $category->imageUrl() }}"
                                    alt="{{ $category->name }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @endif
                            <span class="glass-panel absolute top-3 right-3 rounded-full px-3 py-1 text-xs font-bold text-brand-800 tabular-nums">
                                {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('fruit', $category->products_count) }}
                            </span>
                        </a>

                        <div class="mt-4 flex flex-1 flex-col px-1.5 pb-1 space-y-3">
                            <div>
                                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="font-display text-2xl font-semibold text-ink transition group-hover:text-brand-600">
                                    {{ $category->name }}
                                </a>
                                @if ($category->description)
                                    <p class="mt-1 text-xs leading-relaxed text-ink-muted line-clamp-2">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>

                            @if ($category->products->isNotEmpty())
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach ($category->products as $preview)
                                        <a href="{{ route('products.show', $preview) }}" class="rounded-full bg-canvas-subtle px-2.5 py-1 text-[11px] font-medium text-ink transition hover:bg-brand-600 hover:text-white">
                                            {{ $preview->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-auto pt-3">
                                <x-button :href="route('shop.index', ['category' => $category->slug])" variant="secondary" size="sm" class="w-full">
                                    Explore {{ $category->name }} &rarr;
                                </x-button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <x-empty-state
                title="No categories available yet"
                description="Fresh fruit categories will appear here once added."
            />
        @endif
    </section>
</x-layouts.store>
