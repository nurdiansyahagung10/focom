<x-layouts.admin title="Review Details">
    <div class="max-w-4xl space-y-6">
        <div>
            <a href="{{ route('admin.reviews.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">&larr; Back to Reviews</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h2 class="font-display text-2xl font-semibold text-ink">{{ $review->isStoreReview() ? 'Store Review' : ($review->product?->name ?? 'Deleted Product') }}</h2>
                <x-badge :variant="$review->is_visible ? 'success' : 'neutral'">
                    {{ $review->is_visible ? 'Visible on Storefront' : 'Hidden by Moderation' }}
                </x-badge>
                @if ($review->containsProfanity())
                    <x-badge variant="danger">Flagged: Kata Kasar ({{ implode(', ', $review->matchedProfanityWords()) }})</x-badge>
                @endif
            </div>
            <p class="mt-1 text-xs text-ink-muted">
                By {{ $review->user?->name }} ({{ $review->user?->email }})
                @if ($review->order)
                    &middot; Order {{ $review->order->order_number }}
                @endif
                &middot; {{ $review->created_at->format('d M Y, H:i') }}
            </p>
        </div>

        <x-card class="space-y-5">
            <div class="flex items-center justify-between">
                <x-rating-stars :rating="$review->rating" size="md" />
                @if ($review->is_edited)
                    <x-badge variant="warning">Edited {{ $review->edited_at?->format('d M Y') }}</x-badge>
                @endif
            </div>

            <div class="space-y-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Current Storefront Text</p>
                <p class="rounded-2xl border border-line bg-canvas p-4 text-sm leading-relaxed text-ink">
                    {{ $review->review_text }}
                </p>
            </div>

            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Original Review Text (Immutable for ML)</p>
                    <x-badge variant="lime">Read-Only Dataset Source</x-badge>
                </div>
                <p class="rounded-2xl border border-brand-200 bg-brand-50/40 p-4 text-sm leading-relaxed text-ink">
                    {{ $review->original_review_text }}
                </p>
            </div>
        </x-card>

        <x-card class="space-y-4">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h3 class="text-base font-semibold text-ink">Balas sebagai FreshMart</h3>
                    <p class="text-xs text-ink-muted">Balasan resmi toko yang tampil di bawah ulasan ini pada storefront. Kosongkan lalu simpan untuk menghapus balasan.</p>
                </div>
                @if ($review->hasReply())
                    <x-badge variant="brand">Dibalas {{ $review->replied_at?->format('d M Y') }}</x-badge>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.reviews.reply', $review) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <x-form.textarea
                    label="Balasan Toko"
                    name="admin_reply"
                    rows="3"
                    :value="$review->admin_reply"
                    placeholder="Terima kasih sudah berbelanja di FreshMart! Kami senang buahnya sampai dengan segar..."
                />

                <div class="flex flex-wrap items-center justify-between gap-3">
                    @if ($review->replier)
                        <p class="text-xs text-ink-muted">Terakhir dibalas oleh <span class="font-medium text-ink">{{ $review->replier->name }}</span></p>
                    @else
                        <span></span>
                    @endif
                    <x-button type="submit" variant="dark" size="md">
                        {{ $review->hasReply() ? 'Perbarui Balasan' : 'Terbitkan Balasan' }}
                    </x-button>
                </div>
            </form>
        </x-card>

        <x-card class="space-y-4">
            <div>
                <h3 class="text-base font-semibold text-ink">Traceable Moderation</h3>
                <p class="text-xs text-ink-muted">Hiding a review removes it from public product pages without altering or deleting the underlying ML record.</p>
            </div>

            <form method="POST" action="{{ route('admin.reviews.moderate', $review) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <x-form.select label="Storefront Visibility" name="is_visible" required>
                    <option value="1" @selected($review->is_visible)>Visible on Storefront</option>
                    <option value="0" @selected(! $review->is_visible)>Hidden from Storefront</option>
                </x-form.select>

                <x-form.input
                    label="Moderation Note (Audit Trail)"
                    name="moderation_note"
                    :value="$review->moderation_note"
                    placeholder="Optional reason for visibility change"
                />

                <x-button type="submit" size="md">Save Moderation Status</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.admin>
