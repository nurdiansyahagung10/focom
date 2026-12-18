<x-layouts.admin title="Review Management">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-semibold text-ink">Customer Reviews</h2>
                <p class="text-sm text-ink-muted">Inspect verified product reviews. Original review texts remain immutable for future sentiment analysis.</p>
            </div>
            <x-button :href="route('admin.sentiment.export')" variant="outline" size="sm">Export CSV for ML</x-button>
        </div>

        <x-card padding="p-4">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search review text or buyer name..." class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                </div>
                <div class="sm:col-span-3">
                    <select name="product_id" class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All Products</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="rating" class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All Ratings</option>
                        @for ($star = 5; $star >= 1; $star--)
                            <option value="{{ $star }}" @selected(request('rating') == $star)>{{ $star }} Stars</option>
                        @endfor
                    </select>
                </div>
                <div class="sm:col-span-1">
                    <select name="visibility" class="w-full rounded-2xl border border-line bg-canvas px-3 py-2.5 text-sm focus:border-brand-600 focus:outline-none">
                        <option value="">All</option>
                        <option value="visible" @selected(request('visibility') === 'visible')>Visible</option>
                        <option value="hidden" @selected(request('visibility') === 'hidden')>Hidden</option>
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <x-button type="submit" size="sm" class="w-full">Filter</x-button>
                    @if (request()->hasAny(['search', 'product_id', 'rating', 'visibility']))
                        <x-button :href="route('admin.reviews.index')" variant="outline" size="sm">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-brand-50/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5">Product &amp; Buyer</th>
                            <th class="px-6 py-3.5">Rating</th>
                            <th class="px-6 py-3.5">Review Excerpt</th>
                            <th class="px-6 py-3.5">Visibility</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($reviews as $review)
                            <tr class="hover:bg-canvas/60">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-ink">{{ $review->isStoreReview() ? 'Store Review' : ($review->product?->name ?? 'Deleted Product') }}</p>
                                    <p class="text-xs text-ink-muted">{{ $review->user?->name }} &middot; {{ $review->created_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <x-rating-stars :rating="$review->rating" />
                                </td>
                                <td class="px-6 py-4 max-w-md">
                                    <p class="line-clamp-2 text-ink">{{ $review->review_text }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge :variant="$review->is_visible ? 'success' : 'neutral'">
                                        {{ $review->is_visible ? 'Visible' : 'Hidden' }}
                                    </x-badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <x-button :href="route('admin.reviews.show', $review)" variant="outline" size="sm">Inspect</x-button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-ink-muted">No reviews match your filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <div>{{ $reviews->links() }}</div>
    </div>
</x-layouts.admin>
