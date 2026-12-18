@props(['product'])

<article class="group flex flex-col">
    {{-- Clean Photo with Quiet Editorial Label (Distinct from Pill Buttons) --}}
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/3.6] overflow-hidden rounded-xl bg-canvas-subtle/60">
        <img
            src="{{ $product->primaryImageUrl() }}"
            alt="{{ $product->name }}"
            class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-[1.03] {{ ! $product->isInStock() ? 'opacity-50 grayscale-[45%]' : '' }}"
            loading="lazy"
        >

        @if (! $product->isInStock())
            <span class="absolute top-2.5 left-2.5 rounded-md bg-obsidian/85 px-2 py-0.5 text-[10px] font-medium tracking-wide text-[#F5EFE5]">
                Habis
            </span>
        @elseif ($product->isLowStock())
            <span class="absolute top-2.5 left-2.5 rounded-md bg-[#F5EFE5]/92 px-2 py-0.5 text-[10px] font-medium tracking-wide text-amber-800 backdrop-blur-xs tabular-nums">
                Sisa {{ $product->stock }}
            </span>
        @elseif ($product->is_featured)
            <span class="absolute top-2.5 left-2.5 rounded-md bg-[#F5EFE5]/92 px-2 py-0.5 text-[10px] font-medium tracking-wide text-ink backdrop-blur-xs">
                Pilihan
            </span>
        @endif
    </a>

    {{-- Uniform, Calm 3-Line Info for Effortless List Scanning --}}
    <div class="mt-3 flex flex-1 flex-col px-0.5">
        <a href="{{ route('products.show', $product) }}" class="text-sm sm:text-[15px] font-medium tracking-tight text-ink transition group-hover:text-brand-600 line-clamp-1">
            {{ $product->name }}
        </a>

        <div class="mt-1 flex items-center gap-1.5 text-[11px] text-ink-muted">
            @if ($product->category)
                <span class="truncate">{{ $product->category->name }}</span>
            @endif
            @if ($product->category && ($product->visible_reviews_count ?? 0) > 0)
                <span class="text-ink-muted/40">&middot;</span>
            @endif
            @if (($product->visible_reviews_count ?? 0) > 0)
                <span class="shrink-0 tabular-nums">&#9733; {{ number_format((float) $product->visible_reviews_avg_rating, 1) }}</span>
            @endif
        </div>

        <div class="mt-auto flex items-center justify-between gap-2 pt-3">
            <p class="text-xs sm:text-sm font-semibold text-ink tabular-nums">
                {{ \App\Support\Currency::formatIdr($product->price) }}
                <span class="text-[11px] font-normal text-ink-muted">/ {{ $product->unit->label() }}</span>
            </p>

            @if ($product->isInStock())
                <form method="POST" action="{{ route('cart.store') }}" data-cart-add data-product-image="{{ $product->primaryImageUrl() }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button
                        type="submit"
                        class="inline-flex h-7 items-center justify-center rounded-full bg-obsidian/[0.07] px-3 text-[11px] font-semibold text-ink transition hover:bg-obsidian hover:text-[#F5EFE5] cursor-pointer"
                        aria-label="Tambah {{ $product->name }} ke keranjang"
                    >
                        + Tambah
                    </button>
                </form>
            @else
                <span class="text-[11px] text-ink-muted/70">Stok habis</span>
            @endif
        </div>
    </div>
</article>
