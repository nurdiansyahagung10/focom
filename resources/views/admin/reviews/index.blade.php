<x-layouts.admin title="Review Management">
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Customer Reviews &amp; Moderation</h2>
                <p class="text-sm text-ink-muted">Moderate store &amp; product reviews. Hide reviews containing harsh language in one click while preserving original text for ML.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-button :href="route('admin.reviews.index', ['scope' => 'flagged'])" :variant="request('scope') === 'flagged' ? 'danger' : 'outline'" size="sm">
                    Flagged (Kata Kasar)
                </x-button>
                <x-button :href="route('admin.reviews.index', ['scope' => 'store'])" :variant="request('scope') === 'store' ? 'dark' : 'outline'" size="sm">
                    Store Reviews
                </x-button>
                <x-button :href="route('admin.sentiment.export')" variant="outline" size="sm">Export CSV for ML</x-button>
            </div>
        </div>

        <x-card padding="p-4">
            <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid gap-3 sm:grid-cols-12">
                <div class="sm:col-span-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search review text or buyer name..." class="w-full rounded-2xl border border-line bg-canvas px-4 py-2.5 text-sm focus:border-obsidian focus:outline-none">
                </div>
                <div class="sm:col-span-2">
                    <select name="scope" class="w-full rounded-2xl border border-line bg-canvas px-3 py-2.5 text-sm focus:border-obsidian focus:outline-none">
                        <option value="">All Types</option>
                        <option value="store" @selected(request('scope') === 'store')>Store Reviews</option>
                        <option value="flagged" @selected(request('scope') === 'flagged')>Flagged (Kata Kasar)</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="rating" class="w-full rounded-2xl border border-line bg-canvas px-3 py-2.5 text-sm focus:border-obsidian focus:outline-none">
                        <option value="">All Ratings</option>
                        @for ($star = 5; $star >= 1; $star--)
                            <option value="{{ $star }}" @selected(request('rating') == $star)>{{ $star }} Stars</option>
                        @endfor
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="visibility" class="w-full rounded-2xl border border-line bg-canvas px-3 py-2.5 text-sm focus:border-obsidian focus:outline-none">
                        <option value="">All Visibility</option>
                        <option value="visible" @selected(request('visibility') === 'visible')>Visible</option>
                        <option value="hidden" @selected(request('visibility') === 'hidden')>Hidden</option>
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <x-button type="submit" size="sm" class="w-full">Filter</x-button>
                    @if (request()->hasAny(['search', 'product_id', 'rating', 'visibility', 'scope']))
                        <x-button :href="route('admin.reviews.index')" variant="outline" size="sm">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <x-card padding="p-0" class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line bg-canvas-subtle/50 text-xs font-semibold uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5">Source &amp; Reviewer</th>
                            <th class="px-6 py-3.5">Rating</th>
                            <th class="px-6 py-3.5">Review Excerpt</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Moderation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($reviews as $review)
                            @php($hasProfanity = $review->containsProfanity())
                            <tr class="hover:bg-canvas/60 {{ $hasProfanity && $review->is_visible ? 'bg-[#FBF1EF]/55' : '' }}">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-ink">{{ $review->isStoreReview() ? 'Store Review' : ($review->product?->name ?? 'Deleted Product') }}</p>
                                    <p class="text-xs text-ink-muted">{{ $review->user?->name ?? 'Customer' }} &middot; {{ $review->created_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <x-rating-stars :rating="$review->rating" />
                                </td>
                                <td class="px-6 py-4 max-w-md space-y-1.5">
                                    <p class="line-clamp-2 text-ink">{{ $review->review_text }}</p>
                                    @if ($hasProfanity)
                                        <span class="inline-flex items-center gap-1 rounded-md border border-danger/30 bg-[#FBF1EF] px-2 py-0.5 text-[10px] font-semibold text-danger">
                                            Flagged: Kata Kasar ({{ implode(', ', $review->matchedProfanityWords()) }})
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <x-badge :variant="$review->is_visible ? 'success' : 'neutral'">
                                            {{ $review->is_visible ? 'Visible' : 'Hidden' }}
                                        </x-badge>
                                        @if ($review->hasReply())
                                            <x-badge variant="brand">Replied</x-badge>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.reviews.moderate', $review) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quick" value="1">
                                            <input type="hidden" name="is_visible" value="{{ $review->is_visible ? '0' : '1' }}">
                                            <button
                                                type="submit"
                                                class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer {{ $review->is_visible ? 'border border-danger/35 bg-[#FBF1EF] text-danger hover:bg-danger hover:text-white' : 'border border-line bg-surface text-ink hover:border-obsidian hover:bg-obsidian hover:text-[#F5EFE5]' }}"
                                            >
                                                {{ $review->is_visible ? 'Hide' : 'Show' }}
                                            </button>
                                        </form>
                                        <x-button :href="route('admin.reviews.show', $review)" variant="outline" size="sm">Reply / Inspect</x-button>
                                    </div>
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
