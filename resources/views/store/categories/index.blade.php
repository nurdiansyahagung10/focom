<x-layouts.store title="Fruit Categories — FreshMart">
    <section class="mx-auto max-w-7xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-8">
        {{-- Open Minimalist Header --}}
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div class="space-y-1.5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">
                    FreshMart Aisles
                </p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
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
            <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                    <article class="group flex flex-col">
                        <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="relative block aspect-[16/10] overflow-hidden rounded-xl bg-canvas-subtle/65">
                            @if ($category->imageUrl())
                                <img
                                    src="{{ $category->imageUrl() }}"
                                    alt="{{ $category->name }}"
                                    class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-[1.03]"
                                    loading="lazy"
                                >
                            @endif
                        </a>

                        <div class="mt-4 flex flex-1 flex-col gap-2.5 px-0.5">
                            <div class="flex items-baseline justify-between gap-3">
                                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="font-display text-lg font-medium tracking-tight text-ink transition group-hover:text-brand-600">
                                    {{ $category->name }}
                                </a>
                                <span class="shrink-0 text-xs text-ink-muted tabular-nums">
                                    {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('fruit', $category->products_count) }}
                                </span>
                            </div>

                            @if ($category->description)
                                <p class="text-xs leading-relaxed text-ink-muted line-clamp-2">
                                    {{ $category->description }}
                                </p>
                            @endif

                            @if ($category->products->isNotEmpty())
                                <div class="flex flex-wrap gap-1.5 pt-0.5">
                                    @foreach ($category->products as $preview)
                                        <a href="{{ route('products.show', $preview) }}" class="rounded-full border border-line px-2.5 py-0.5 text-[11px] text-ink-muted transition hover:border-obsidian hover:text-ink">
                                            {{ $preview->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-auto border-t border-line/75 pt-3">
                                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-ink transition group-hover:text-brand-600">
                                    <span>Explore {{ $category->name }}</span>
                                    <span class="transition group-hover:translate-x-0.5">&rarr;</span>
                                </a>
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
