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
                        @if ($product->seller)
                            &middot; Sold by <span class="font-semibold text-ink">{{ $product->seller->name }}</span>
                        @endif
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
                    x-data="{ qty: 1, max: {{ max(1, $product->stock) }} }"
                    class="rounded-[1.75rem] border border-white/90 bg-surface p-5 bento-shadow space-y-4"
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

        {{-- Customer Reviews & Rating Distribution --}}
        <section id="write-review" class="border-t border-line pt-12 space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-brand-600">Verified Buyer Feedback</p>
                    <h2 class="mt-1 font-display text-3xl font-semibold text-ink">Customer Reviews ({{ $ratingSummary['total'] }})</h2>
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-12">
                {{-- Rating Breakdown Summary --}}
                <div class="lg:col-span-4 space-y-5">
                    <x-card class="space-y-5">
                        <div class="flex items-center gap-4">
                            <p class="font-display text-5xl font-bold text-ink tabular-nums">
                                {{ $ratingSummary['total'] > 0 ? number_format($ratingSummary['average'], 1) : '—' }}
                            </p>
                            <div class="space-y-1">
                                <x-rating-stars :rating="$ratingSummary['average']" size="md" />
                                <p class="text-xs text-ink-muted">
                                    Based on {{ $ratingSummary['total'] }} verified {{ \Illuminate\Support\Str::plural('review', $ratingSummary['total']) }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            @foreach ($ratingSummary['distribution'] as $star => $stats)
                                <div class="flex items-center gap-2.5 text-xs">
                                    <span class="w-8 font-medium text-ink tabular-nums">{{ $star }} &#9733;</span>
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-canvas-subtle">
                                        <div class="h-full rounded-full bg-obsidian" style="width: {{ $stats['percentage'] }}%"></div>
                                    </div>
                                    <span class="w-8 text-right text-ink-muted tabular-nums">{{ $stats['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </x-card>

                    {{-- Verified Review Submission Form --}}
                    @if ($eligibleOrder !== null)
                        <x-card x-data="{ rating: {{ old('rating', 5) }} }" class="space-y-4 bg-canvas-subtle/60">
                            <div>
                                <x-badge variant="lime">Verified Buyer</x-badge>
                                <h3 class="mt-2 text-base font-semibold text-ink">Review Your Purchase</h3>
                                <p class="text-xs text-ink-muted font-mono">{{ $eligibleOrder->order_number }}</p>
                            </div>

                            <form method="POST" action="{{ route('reviews.store', $product) }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="order_id" value="{{ $eligibleOrder->id }}">

                                <div class="space-y-1.5">
                                    <label class="block text-xs font-semibold text-ink">Your Rating</label>
                                    <div class="flex items-center gap-1.5">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <button type="button" @click="rating = {{ $star }}" class="cursor-pointer" aria-label="{{ $star }} stars">
                                                <svg class="h-7 w-7 transition" :class="rating >= {{ $star }} ? 'text-amber-400 fill-amber-400' : 'text-gray-300 fill-gray-300'" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                </svg>
                                            </button>
                                        @endfor
                                        <input type="hidden" name="rating" :value="rating">
                                    </div>
                                    <x-form.error name="rating" />
                                </div>

                                <x-form.textarea
                                    label="Write Your Review"
                                    name="review_text"
                                    rows="3"
                                    placeholder="How was the freshness, sweetness, packaging, and delivery?"
                                    required
                                />

                                <x-button type="submit" variant="dark" size="md" class="w-full">
                                    Submit Review
                                </x-button>
                            </form>
                        </x-card>
                    @else
                        <div class="rounded-[1.5rem] bg-canvas-subtle/70 p-5">
                            <p class="text-xs leading-relaxed text-ink-muted">
                                Only customers with a delivered order containing <strong class="text-ink">{{ $product->name }}</strong> can submit a review.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Review List --}}
                <div class="lg:col-span-8 space-y-4">
                    @forelse ($reviews as $review)
                        <x-card padding="p-5" class="space-y-3">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">
                                        {{ strtoupper(substr($review->user?->name ?? 'C', 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-semibold text-ink">{{ $review->user?->name ?? 'Customer' }}</p>
                                            <x-badge variant="brand">Verified Purchase</x-badge>
                                            @if ($review->is_edited)
                                                <span class="text-[11px] text-ink-muted">(Edited)</span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-ink-muted">{{ $review->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <x-rating-stars :rating="$review->rating" />
                            </div>
                            <p class="text-sm leading-relaxed text-ink">{{ $review->review_text }}</p>
                        </x-card>
                    @empty
                        <x-empty-state
                            title="No reviews for {{ $product->name }} yet"
                            description="Be the first verified buyer to share how fresh and tasty this harvest is."
                        />
                    @endforelse

                    <div>{{ $reviews->links() }}</div>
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
