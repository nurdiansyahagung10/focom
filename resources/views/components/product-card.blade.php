@props(['product'])

<article class="group flex flex-col overflow-hidden rounded-[1.35rem] sm:rounded-[1.75rem] border border-white/90 bg-surface p-2 sm:p-3 bento-shadow transition duration-200 hover:-translate-y-1">
    <a href="{{ route('products.show', $product) }}" class="relative aspect-square sm:aspect-[4/3.6] overflow-hidden rounded-[1rem] sm:rounded-[1.35rem] bg-canvas-subtle">
        <img
            src="{{ $product->primaryImageUrl() }}"
            alt="{{ $product->name }}"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105 {{ ! $product->isInStock() ? 'opacity-65 grayscale-[30%]' : '' }}"
            loading="lazy"
        >

        {{-- Top-Left Status Pill --}}
        <div class="absolute top-2 left-2 sm:top-2.5 sm:left-2.5 flex flex-wrap gap-1">
            @if (! $product->isInStock())
                <span class="rounded-full bg-danger/95 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-semibold text-white backdrop-blur-xs">
                    Out of Stock
                </span>
            @elseif ($product->isLowStock())
                <span class="rounded-full bg-amber-400 px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-bold text-obsidian shadow-xs">
                    {{ $product->stock }} left
                </span>
            @elseif ($product->is_featured)
                <span class="glass-panel rounded-full px-2 py-0.5 sm:px-2.5 sm:py-1 text-[9px] sm:text-[10px] font-semibold text-brand-800">
                    Top Pick
                </span>
            @endif
        </div>

        {{-- Top-Right Rating Pill --}}
        @if (($product->visible_reviews_count ?? 0) > 0)
            <span class="glass-panel absolute top-2 right-2 sm:top-2.5 sm:right-2.5 inline-flex items-center gap-0.5 sm:gap-1 rounded-full px-2 py-0.5 sm:px-2.5 sm:py-1 text-[10px] sm:text-[11px] font-bold text-ink">
                <span class="text-amber-500">&#9733;</span>
                <span class="tabular-nums">{{ number_format((float) $product->visible_reviews_avg_rating, 1) }}</span>
            </span>
        @endif
    </a>

    <div class="mt-2.5 sm:mt-3.5 flex flex-1 flex-col px-1 sm:px-1.5 pb-1">
        @if ($product->category)
            <p class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-widest text-brand-600 truncate">
                {{ $product->category->name }}
            </p>
        @endif

        <a href="{{ route('products.show', $product) }}" class="mt-0.5 text-sm sm:text-base font-semibold text-ink transition group-hover:text-brand-600 line-clamp-1">
            {{ $product->name }}
        </a>

        @if ($product->short_description)
            <p class="mt-1 hidden sm:line-clamp-2 text-xs leading-relaxed text-ink-muted">
                {{ $product->short_description }}
            </p>
        @endif

        <div class="mt-auto pt-2.5 sm:pt-3.5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm sm:text-base font-bold text-ink tabular-nums">
                    {{ \App\Support\Currency::formatIdr($product->price) }}
                </p>
                <p class="text-[10px] sm:text-[11px] text-ink-muted">
                    / {{ $product->unit->label() }} &middot; {{ $product->sold_count }} sold
                </p>
            </div>

            @if ($product->isInStock())
                <form method="POST" action="{{ route('cart.store') }}" class="w-full sm:w-auto">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button
                        type="submit"
                        class="inline-flex h-8 sm:h-10 w-full sm:w-auto items-center justify-center gap-1 rounded-full bg-brand-50 px-3 sm:px-4 text-[11px] sm:text-xs font-semibold text-brand-800 transition hover:bg-brand-600 hover:text-white cursor-pointer"
                        aria-label="Add {{ $product->name }} to cart"
                    >
                        <span>+ Add</span>
                    </button>
                </form>
            @else
                <span class="inline-flex justify-center rounded-full bg-line/70 px-3 py-1.5 text-[10px] sm:text-[11px] font-medium text-ink-muted">
                    Sold Out
                </span>
            @endif
        </div>
    </div>
</article>
