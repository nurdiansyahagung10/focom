<x-layouts.store title="My Reviews — FreshMart">
    <section class="mx-auto max-w-5xl px-4 py-6 sm:py-10 sm:px-6 lg:px-8 space-y-6 sm:space-y-10">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-600">Verified Feedback</p>
                <h1 class="mt-1 font-display text-3xl font-semibold text-ink">My Product Reviews</h1>
                <p class="mt-1 text-sm text-ink-muted">Share honest feedback on delivered fruits. Reviews can be edited within {{ \App\Models\Review::EDIT_WINDOW_DAYS }} days of submission.</p>
            </div>
            <x-button :href="route('orders.index')" variant="outline" size="sm">View My Orders</x-button>
        </div>

        @if ($errors->any())
            <x-alert type="error" :message="$errors->first()" />
        @endif

        {{-- Delivered Items Awaiting Review --}}
        @if ($pendingItems->isNotEmpty())
            <div class="space-y-4">
                <h2 class="text-base font-semibold text-ink">Ready for Your Review ({{ $pendingItems->count() }})</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($pendingItems as $pending)
                        <x-card padding="p-4" class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <img src="{{ $pending['product']->primaryImageUrl() }}" alt="{{ $pending['product']->name }}" class="h-14 w-14 shrink-0 rounded-xl object-cover border border-line/60">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $pending['product']->name }}</p>
                                    <p class="text-xs text-ink-muted font-mono">{{ $pending['order']->order_number }}</p>
                                    <p class="text-[11px] text-ink-muted">Delivered {{ $pending['order']->delivered_at?->format('d M Y') }}</p>
                                </div>
                            </div>
                            <x-button :href="route('products.show', $pending['product']).'#write-review'" size="sm" class="shrink-0">
                                Write Review
                            </x-button>
                        </x-card>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Submitted Reviews History --}}
        <div class="space-y-4">
            <h2 class="text-base font-semibold text-ink">Submitted Reviews</h2>

            @forelse ($reviews as $review)
                <x-card padding="p-5" x-data="{ editing: false, rating: {{ $review->rating }} }">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            @if ($review->product)
                                <a href="{{ route('products.show', $review->product) }}" class="h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-line/60">
                                    <img src="{{ $review->product->primaryImageUrl() }}" alt="{{ $review->product->name }}" class="h-full w-full object-cover">
                                </a>
                            @endif
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($review->isStoreReview())
                                        <span class="text-sm font-semibold text-ink">FreshMart Store Review</span>
                                        <x-badge variant="brand">Store Review</x-badge>
                                    @elseif ($review->product)
                                        <a href="{{ route('products.show', $review->product) }}" class="text-sm font-semibold text-ink hover:text-brand-600">
                                            {{ $review->product->name }}
                                        </a>
                                        <x-badge variant="brand">Verified Purchase</x-badge>
                                    @endif
                                    @if ($review->is_edited)
                                        <x-badge variant="neutral">Edited</x-badge>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-rating-stars :rating="$review->rating" />
                                    <span class="text-xs text-ink-muted">
                                        {{ $review->created_at->format('d M Y') }}
                                        @if ($review->order)
                                            &middot; Order {{ $review->order->order_number }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        @can('update', $review)
                            <button type="button" @click="editing = !editing" class="text-xs font-semibold text-brand-600 hover:text-brand-800 cursor-pointer" x-text="editing ? 'Cancel' : 'Edit Review'"></button>
                        @endcan
                    </div>

                    <p x-show="!editing" class="mt-3 text-sm leading-relaxed text-ink">{{ $review->review_text }}</p>

                    @if ($review->hasReply())
                        <div x-show="!editing" class="mt-3 rounded-xl border border-line/80 bg-canvas/75 px-4 py-3 space-y-1">
                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="font-semibold text-ink">FreshMart Team</span>
                                @if ($review->replied_at)
                                    <span class="text-ink-muted">{{ $review->replied_at->format('d M Y') }}</span>
                                @endif
                            </div>
                            <p class="text-xs sm:text-sm leading-relaxed text-ink-muted">{{ $review->admin_reply }}</p>
                        </div>
                    @endif

                    @can('update', $review)
                        <form x-cloak x-show="editing" method="POST" action="{{ route('reviews.update', $review) }}" class="mt-4 space-y-4 rounded-2xl border border-brand-200/70 bg-brand-50/40 p-4">
                            @csrf
                            @method('PUT')

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-ink">Rating</label>
                                <div class="flex items-center gap-1.5">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <button type="button" @click="rating = {{ $star }}" class="cursor-pointer" aria-label="{{ $star }} stars">
                                            <svg class="h-6 w-6 transition" :class="rating >= {{ $star }} ? 'text-amber-400 fill-amber-400' : 'text-gray-300 fill-gray-300'" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                        </button>
                                    @endfor
                                    <input type="hidden" name="rating" :value="rating">
                                </div>
                            </div>

                            <x-form.textarea label="Updated Review" name="review_text" :value="$review->review_text" rows="3" required />

                            <div class="flex justify-end gap-2">
                                <x-button type="button" variant="ghost" size="sm" @click="editing = false">Cancel</x-button>
                                <x-button type="submit" size="sm">Save Changes</x-button>
                            </div>
                        </form>
                    @endcan
                </x-card>
            @empty
                <x-empty-state
                    title="No reviews submitted yet"
                    description="After your FreshMart order is delivered, you can rate and review each fruit here."
                />
            @endforelse

            <div>{{ $reviews->links() }}</div>
        </div>
    </section>
</x-layouts.store>
