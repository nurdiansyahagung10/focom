<x-layouts.store title="Ulasan & Analisis Toko — FreshMart">
    <section class="mx-auto max-w-7xl px-4 py-8 sm:py-12 sm:px-6 lg:px-8 space-y-10">
        {{-- Editorial Header --}}
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div class="space-y-1.5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Analisis Keseluruhan Toko</p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                    Ulasan &amp; Analisis Toko
                </h1>
                <p class="max-w-2xl text-sm leading-relaxed text-ink-muted">
                    Transparansi penuh ulasan pelanggan FreshMart beserta ringkasan rating dan analisis sentimen keseluruhan toko.
                </p>
            </div>
            <x-button :href="route('shop.index')" variant="outline" size="sm">
                Belanja Buah Segar &rarr;
            </x-button>
        </div>

        {{-- Overall Store Analysis Panel --}}
        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Matte Charcoal Score Summary --}}
            <div class="lg:col-span-4 rounded-3xl bg-obsidian p-6 sm:p-7 text-[#F5EFE5] border border-obsidian-line flex flex-col justify-between gap-6">
                <div class="space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-lime-fresh">Rating Keseluruhan</p>
                    <div class="flex items-baseline gap-3">
                        <p class="font-display text-5xl font-semibold tracking-tight tabular-nums">
                            {{ $analytics['total'] > 0 ? number_format($analytics['average'], 1) : '—' }}
                        </p>
                        <span class="text-sm text-[#EAE0D0]/65">/ 5.0</span>
                    </div>
                    <x-rating-stars :rating="$analytics['average']" size="md" />
                    <p class="text-xs text-[#EAE0D0]/70 tabular-nums">
                        Berdasarkan {{ number_format($analytics['total']) }} ulasan yang tayang
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 border-t border-obsidian-line pt-5">
                    <div class="rounded-2xl bg-obsidian-soft border border-obsidian-line p-3.5">
                        <p class="text-xl font-semibold tabular-nums text-[#F5EFE5]">{{ $analytics['satisfaction_rate'] }}%</p>
                        <p class="mt-0.5 text-[11px] text-[#EAE0D0]/65">Kepuasan (4–5&#9733;)</p>
                    </div>
                    <div class="rounded-2xl bg-obsidian-soft border border-obsidian-line p-3.5">
                        <p class="text-xl font-semibold tabular-nums text-lime-fresh">{{ $analytics['sentiment']['positive']['percentage'] }}%</p>
                        <p class="mt-0.5 text-[11px] text-[#EAE0D0]/65">Sentimen Positif</p>
                    </div>
                </div>
            </div>

            {{-- Star Rating Distribution --}}
            <div class="lg:col-span-4 rounded-3xl border border-line bg-surface p-6 sm:p-7 space-y-5">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Rincian Rating</p>
                    <h2 class="mt-1 text-base font-semibold text-ink">Distribusi Bintang</h2>
                </div>

                <div class="space-y-3">
                    @foreach ($analytics['distribution'] as $star => $stats)
                        <a
                            href="{{ route('store-reviews.index', array_filter(['rating' => $star, 'sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null])) }}"
                            class="group flex items-center gap-3 text-xs transition hover:opacity-85"
                        >
                            <span class="w-9 shrink-0 font-semibold text-ink tabular-nums">{{ $star }} &#9733;</span>
                            <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-canvas-subtle">
                                <div class="h-full rounded-full bg-obsidian transition-all duration-300" style="width: {{ $stats['percentage'] }}%"></div>
                            </div>
                            <span class="w-14 shrink-0 text-right text-ink-muted tabular-nums">{{ $stats['count'] }} ({{ $stats['percentage'] }}%)</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Overall Sentiment Breakdown --}}
            <div class="lg:col-span-4 rounded-3xl border border-line bg-surface p-6 sm:p-7 flex flex-col justify-between gap-5">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Analisis Keseluruhan</p>
                    <h2 class="mt-1 text-base font-semibold text-ink">Sentimen Pelanggan</h2>
                    <p class="mt-1 text-xs leading-relaxed text-ink-muted">
                        Ringkasan sentimen keseluruhan berdasarkan ulasan toko yang tampil.
                    </p>
                </div>

                <div class="space-y-3.5">
                    @foreach ([
                        ['key' => 'positive', 'label' => 'Positif', 'bar' => 'bg-[#3E6B4C]', 'dot' => 'bg-[#3E6B4C]'],
                        ['key' => 'neutral', 'label' => 'Netral', 'bar' => 'bg-[#B8832E]', 'dot' => 'bg-[#B8832E]'],
                        ['key' => 'negative', 'label' => 'Negatif', 'bar' => 'bg-[#B84333]', 'dot' => 'bg-[#B84333]'],
                    ] as $item)
                        @php($s = $analytics['sentiment'][$item['key']])
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="inline-flex items-center gap-2 font-medium text-ink">
                                    <span class="h-2 w-2 rounded-full {{ $item['dot'] }}"></span>
                                    {{ $item['label'] }}
                                </span>
                                <span class="text-ink-muted tabular-nums">{{ $s['count'] }} &middot; {{ $s['percentage'] }}%</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-canvas-subtle">
                                <div class="h-full rounded-full {{ $item['bar'] }}" style="width: {{ $s['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Full Reviews + Write Review Split --}}
        <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
            {{-- Left: Full Paginated Reviews --}}
            <div class="lg:col-span-8 space-y-5">
                {{-- Filter & Sort Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <a
                            href="{{ route('store-reviews.index', array_filter(['sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null])) }}"
                            class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['rating'] === null ? 'bg-obsidian text-[#F5EFE5]' : 'border border-line bg-surface text-ink-muted hover:border-obsidian hover:text-ink' }}"
                        >
                            Semua
                        </a>
                        @for ($star = 5; $star >= 1; $star--)
                            <a
                                href="{{ route('store-reviews.index', array_filter(['rating' => $star, 'sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null])) }}"
                                class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition tabular-nums {{ $filters['rating'] === $star ? 'bg-obsidian text-[#F5EFE5]' : 'border border-line bg-surface text-ink-muted hover:border-obsidian hover:text-ink' }}"
                            >
                                {{ $star }} &#9733;
                            </a>
                        @endfor
                    </div>

                    <form method="GET" action="{{ route('store-reviews.index') }}" class="flex items-center gap-2">
                        @if ($filters['rating'] !== null)
                            <input type="hidden" name="rating" value="{{ $filters['rating'] }}">
                        @endif
                        <label for="review-sort" class="text-xs text-ink-muted">Urutkan:</label>
                        <select
                            id="review-sort"
                            name="sort"
                            onchange="this.form.submit()"
                            class="rounded-full border border-line bg-surface px-3.5 py-1.5 text-xs font-semibold text-ink focus:border-obsidian focus:outline-none cursor-pointer"
                        >
                            <option value="newest" @selected($filters['sort'] === 'newest')>Terbaru</option>
                            <option value="highest" @selected($filters['sort'] === 'highest')>Rating Tertinggi</option>
                            <option value="lowest" @selected($filters['sort'] === 'lowest')>Rating Terendah</option>
                        </select>
                    </form>
                </div>

                @if ($reviews->isNotEmpty())
                    <div class="space-y-4">
                        @foreach ($reviews as $review)
                            <article class="rounded-2xl border border-line bg-surface p-5 sm:p-6 space-y-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-obsidian text-xs font-semibold text-[#F5EFE5]">
                                            {{ strtoupper(substr($review->user?->name ?? 'P', 0, 1)) }}
                                        </span>
                                        <div>
                                            <p class="text-sm font-semibold text-ink">{{ $review->user?->name ?? 'Pelanggan FreshMart' }}</p>
                                            <p class="text-xs text-ink-muted">{{ $review->created_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        @if ($review->sentiments->isNotEmpty())
                                            @php($sentiment = $review->sentiments->first()->sentiment_label)
                                            <x-badge :variant="$sentiment->badgeVariant()">{{ $sentiment->label() }}</x-badge>
                                        @endif
                                        <x-rating-stars :rating="$review->rating" />
                                    </div>
                                </div>
                                <p class="text-sm leading-relaxed text-ink">{{ $review->review_text }}</p>

                                @if ($review->hasReply())
                                    <div class="rounded-xl border border-line/80 bg-canvas/75 px-4 py-3 space-y-1">
                                        <div class="flex items-center justify-between gap-2 text-[11px]">
                                            <span class="font-semibold text-ink">Tim FreshMart</span>
                                            @if ($review->replied_at)
                                                <span class="text-ink-muted">{{ $review->replied_at->format('d M Y') }}</span>
                                            @endif
                                        </div>
                                        <p class="text-xs sm:text-sm leading-relaxed text-ink-muted">{{ $review->admin_reply }}</p>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <div class="pt-2">
                        {{ $reviews->links() }}
                    </div>
                @else
                    <x-empty-state
                        title="Belum ada ulasan untuk filter ini"
                        description="Coba hapus filter rating atau jadilah yang pertama membagikan pengalaman belanja di FreshMart."
                    />
                @endif
            </div>

            {{-- Right: Sticky Write a Store Review Card --}}
            <aside class="lg:col-span-4">
                <div class="sticky top-24 rounded-3xl border border-line bg-surface p-6 space-y-5">
                    <div class="space-y-1">
                        <h2 class="text-base font-semibold text-ink">Tulis Ulasan Toko</h2>
                        <p class="text-xs leading-relaxed text-ink-muted">
                            Bagikan pengalaman belanja Anda di FreshMart untuk membantu pembeli lain.
                        </p>
                    </div>

                    @auth
                        <form
                            method="POST"
                            action="{{ route('store-reviews.store') }}"
                            x-data="{ rating: {{ (int) old('rating', 5) }}, hoverRating: 0 }"
                            class="space-y-4"
                        >
                            @csrf

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-ink">Rating Anda</label>
                                <div class="flex items-center gap-1" @mouseleave="hoverRating = 0">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <button
                                            type="button"
                                            @click="rating = {{ $star }}"
                                            @mouseenter="hoverRating = {{ $star }}"
                                            class="p-0.5 transition hover:scale-110 cursor-pointer"
                                            aria-label="Beri nilai {{ $star }} dari 5"
                                        >
                                            <svg
                                                class="h-6 w-6 transition"
                                                :class="(hoverRating || rating) >= {{ $star }} ? 'text-amber-400 fill-amber-400' : 'text-line fill-line'"
                                                viewBox="0 0 20 20"
                                            >
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                        </button>
                                    @endfor
                                    <span class="ml-2 text-xs font-medium text-ink-muted tabular-nums" x-text="rating + ' / 5'"></span>
                                    <input type="hidden" name="rating" :value="rating">
                                </div>
                                <x-form.error name="rating" />
                            </div>

                            <div class="space-y-1.5">
                                <label for="full-store-review-text" class="block text-xs font-semibold text-ink">Ulasan Anda</label>
                                <textarea
                                    id="full-store-review-text"
                                    name="review_text"
                                    rows="4"
                                    required
                                    minlength="10"
                                    placeholder="Ceritakan kesegaran buah, kemasan, dan pengiriman..."
                                    class="w-full rounded-2xl border border-line bg-canvas/55 px-4 py-3 text-sm text-ink placeholder:text-ink-muted/70 transition focus:border-obsidian focus:bg-surface focus:outline-none"
                                >{{ old('review_text') }}</textarea>
                                <x-form.error name="review_text" />
                            </div>

                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-obsidian px-6 py-3 text-xs sm:text-sm font-semibold text-[#F5EFE5] transition hover:bg-brand-700 cursor-pointer"
                            >
                                <span>Kirim Ulasan Toko</span>
                                <span>&rarr;</span>
                            </button>
                        </form>
                    @else
                        <div class="rounded-2xl border border-line/80 bg-canvas/60 p-4 space-y-3">
                            <p class="text-xs leading-relaxed text-ink-muted">
                                Masuk terlebih dahulu untuk membagikan ulasan Anda tentang FreshMart.
                            </p>
                            <x-button :href="route('login')" variant="dark" size="sm" class="w-full">
                                Masuk untuk Menulis Ulasan &rarr;
                            </x-button>
                        </div>
                    @endauth
                </div>
            </aside>
        </div>
    </section>
</x-layouts.store>
