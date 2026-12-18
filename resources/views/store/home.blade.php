<x-layouts.store title="FreshMart — Buah Segar Pilihan, Diantar ke Rumah Anda">
    @php
        $heroSlides = $bestSellers->take(3)->values();
    @endphp

    {{-- Cozy Editorial Hero Section --}}
    <section class="mx-auto max-w-7xl px-4 pt-8 pb-12 sm:px-6 sm:pt-12 sm:pb-16 lg:px-8">
        {{-- Editorial Headline Row --}}
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end pb-8 sm:pb-10 border-b border-line/80">
            <div class="lg:col-span-8">
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-5xl lg:text-[52px] lg:leading-[1.08]">
                    Buah Segar Petikan Kebun, Manis Alami Setiap Hari.
                </h1>
            </div>
            <div class="lg:col-span-4 lg:text-right">
                <p class="text-sm leading-relaxed text-ink-muted max-w-sm lg:ml-auto">
                    Mangga pilihan, apel renyah, jeruk segar, dan beri dataran tinggi yang dipetik langsung dari kebun lokal terpercaya dan dikirim dingin ke dapur Anda.
                </p>
            </div>
        </div>

        {{-- Hero Content Grid --}}
        <div class="mt-8 sm:mt-10 grid items-center gap-8 lg:grid-cols-12 lg:gap-10">
            {{-- Left: Clean Value List + Signature Dark Pill CTA --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-8">
                <ul class="space-y-4">
                    @foreach ([
                        ['title' => '100% Panen Kebun Lokal', 'desc' => 'Dipetik pada tingkat kematangan terbaik dari petani lokal terpercaya.'],
                        ['title' => 'Pengiriman Dingin Hari yang Sama', 'desc' => 'Kurir khusus berpendingin mengantar pesanan dalam 2–4 jam.'],
                        ['title' => 'Kemasan Ramah Lingkungan', 'desc' => 'Boks berventilasi dan bantalan aman agar buah sampai tanpa memar.'],
                        ['title' => 'Ulasan Pelanggan Transparan', 'desc' => 'Penilaian jujur dari pelanggan yang telah berbelanja di FreshMart.'],
                    ] as $perk)
                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-line bg-surface text-ink">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $perk['title'] }}</p>
                                <p class="text-xs leading-relaxed text-ink-muted">{{ $perk['desc'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-3 rounded-full bg-obsidian pl-6 pr-2.5 py-2.5 text-sm font-semibold text-[#F5EFE5] transition hover:bg-brand-700"
                    >
                        <span>Belanja Sekarang</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#F5EFE5] text-obsidian text-xs">
                            &rarr;
                        </span>
                    </a>
                    <x-button :href="route('categories.index')" variant="outline" size="md">
                        Lihat Kategori
                    </x-button>
                </div>
            </div>

            {{-- Right: Interactive Top-3 Harvest Showcase --}}
            <div class="lg:col-span-7">
                @if ($heroSlides->isNotEmpty())
                    <div
                        x-data="{ active: 0, total: {{ $heroSlides->count() }} }"
                        class="relative overflow-hidden rounded-3xl border border-line bg-canvas-subtle/75 p-4 sm:p-5"
                    >
                        @foreach ($heroSlides as $index => $slide)
                            <div
                                x-show="active === {{ $index }}"
                                x-transition:enter="transition ease-out duration-250"
                                x-transition:enter-start="opacity-0 scale-[0.98]"
                                x-transition:enter-end="opacity-100 scale-100"
                                @if ($index > 0) x-cloak @endif
                                class="space-y-4"
                            >
                                <a href="{{ route('products.show', $slide) }}" class="group relative block aspect-[16/10] overflow-hidden rounded-2xl bg-white border border-line/60">
                                    <img
                                        src="{{ $slide->primaryImageUrl() }}"
                                        alt="{{ $slide->name }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                    <span class="absolute top-3 left-3 rounded-md bg-[#F5EFE5]/95 border border-line px-2.5 py-1 text-[11px] font-semibold text-ink">
                                        Pilihan Hari Ini #{{ $index + 1 }}
                                    </span>
                                    @if (($slide->visible_reviews_count ?? 0) > 0)
                                        <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-md bg-white/95 border border-line/70 px-2.5 py-1 text-xs font-semibold text-ink">
                                            <span class="text-amber-500">&#9733;</span>
                                            {{ number_format((float) $slide->visible_reviews_avg_rating, 1) }}
                                        </span>
                                    @endif
                                </a>

                                <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-line/80 bg-surface px-5 py-4">
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-ink-muted">
                                            {{ $slide->category?->name ?? 'Panen Segar' }}
                                        </p>
                                        <a href="{{ route('products.show', $slide) }}" class="mt-0.5 block truncate text-lg font-semibold text-ink transition hover:text-brand-600">
                                            {{ $slide->name }}
                                        </a>
                                        <p class="mt-0.5 text-sm font-semibold text-ink tabular-nums">
                                            {{ \App\Support\Currency::formatIdr($slide->price) }}
                                            <span class="text-xs font-normal text-ink-muted">/ {{ $slide->unit->label() }}</span>
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('products.show', $slide) }}" class="rounded-full border border-line bg-canvas px-4 py-2 text-xs font-semibold text-ink transition hover:border-obsidian">
                                            Detail
                                        </a>
                                        @if ($slide->isInStock())
                                            <form method="POST" action="{{ route('cart.store') }}" data-cart-add data-product-image="{{ $slide->primaryImageUrl() }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $slide->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="rounded-full bg-obsidian px-4 py-2 text-xs font-semibold text-[#F5EFE5] transition hover:bg-brand-700 cursor-pointer">
                                                    + Keranjang
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- Minimal Slider Controls --}}
                        @if ($heroSlides->count() > 1)
                            <div class="mt-4 flex items-center justify-between px-1">
                                <div class="flex items-center gap-1.5">
                                    @foreach ($heroSlides as $index => $slide)
                                        <button
                                            type="button"
                                            @click="active = {{ $index }}"
                                            :class="active === {{ $index }} ? 'w-6 bg-obsidian' : 'w-2 bg-ink-muted/35 hover:bg-ink-muted/65'"
                                            class="h-2 rounded-full transition-all duration-200 cursor-pointer"
                                            aria-label="Tampilkan pilihan {{ $index + 1 }}"
                                        ></button>
                                    @endforeach
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="active = (active - 1 + total) % total"
                                        class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-ink transition hover:bg-obsidian hover:text-[#F5EFE5] hover:border-obsidian cursor-pointer"
                                        aria-label="Buah sebelumnya"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m15 18-6-6 6-6"/></svg>
                                    </button>
                                    <button
                                        type="button"
                                        @click="active = (active + 1) % total"
                                        class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-ink transition hover:bg-obsidian hover:text-[#F5EFE5] hover:border-obsidian cursor-pointer"
                                        aria-label="Buah berikutnya"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 18 6-6-6-6"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Matte Charcoal Showcase: Categories + How It Works --}}
    <section id="categories" class="bg-obsidian text-[#F5EFE5] py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-14 sm:space-y-16">
            {{-- Header + Stat Callout --}}
            <div class="grid gap-6 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7 space-y-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-lime-fresh">Jelajahi Kategori</p>
                    <h2 class="font-display text-3xl font-semibold tracking-tight text-[#F5EFE5] sm:text-4xl">
                        Pilih kategori buah favorit Anda.
                    </h2>
                    <p class="max-w-xl text-sm leading-relaxed text-[#EAE0D0]/70">
                        Dari buah tropis harum hingga beri segar dataran tinggi, setiap kategori diisi ulang setiap pagi agar kualitas rasa selalu terjaga.
                    </p>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-obsidian-line bg-obsidian-soft p-5 space-y-1.5">
                        <p class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#F5EFE5] tabular-nums">98%</p>
                        <p class="text-xs font-medium text-lime-fresh">Skor Kesegaran Panen</p>
                        <p class="text-[11px] leading-relaxed text-[#EAE0D0]/60">Disortir manual untuk tekstur, aroma, dan kemanisan terbaik.</p>
                    </div>
                    <div class="rounded-2xl border border-obsidian-line bg-obsidian-soft p-5 space-y-1.5">
                        <p class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#F5EFE5] tabular-nums">2–4j</p>
                        <p class="text-xs font-medium text-lime-fresh">Pengiriman Dingin</p>
                        <p class="text-[11px] leading-relaxed text-[#EAE0D0]/60">Diantar dalam kondisi sejuk langsung dari hub sortir ke rumah Anda.</p>
                    </div>
                </div>
            </div>

            {{-- Crisp White Category Cards on Dark Charcoal --}}
            <div class="grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-5">
                @foreach ($categories as $category)
                    <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="group flex flex-col gap-3">
                        <div class="aspect-square overflow-hidden rounded-2xl bg-white p-2 border border-white/10 transition duration-200 group-hover:-translate-y-1">
                            @if ($category->imageUrl())
                                <img
                                    src="{{ $category->imageUrl() }}"
                                    alt="{{ $category->name }}"
                                    class="h-full w-full rounded-xl object-cover transition duration-500 group-hover:scale-105"
                                    loading="lazy"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center rounded-xl bg-canvas-subtle text-xs font-semibold text-ink-muted">
                                    {{ $category->name }}
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center justify-between gap-2 px-0.5">
                            <div class="min-w-0">
                                <h3 class="truncate text-sm font-semibold text-[#F5EFE5] transition group-hover:text-lime-fresh">
                                    {{ $category->name }}
                                </h3>
                                <p class="text-xs text-[#EAE0D0]/55 tabular-nums">{{ $category->products_count }} produk</p>
                            </div>
                            <span class="text-xs text-[#EAE0D0]/50 transition group-hover:translate-x-0.5 group-hover:text-lime-fresh">&rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- How Does It Work? --}}
            <div class="border-t border-obsidian-line pt-12 sm:pt-14">
                <div class="text-center max-w-xl mx-auto mb-10">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-lime-fresh">Proses Mudah</p>
                    <h2 class="mt-2 font-display text-2xl sm:text-3xl font-semibold tracking-tight text-[#F5EFE5]">
                        Bagaimana cara kerjanya?
                    </h2>
                </div>

                <div class="grid grid-cols-2 gap-6 lg:grid-cols-4">
                    @foreach ([
                        ['num' => '01', 'title' => 'Pilih Buah', 'desc' => 'Jelajahi stok segar hari ini dengan informasi asal kebun dan harga transparan.'],
                        ['num' => '02', 'title' => 'Sortir Manual', 'desc' => 'Tim kami memilih tiap buah berdasarkan tingkat kemanisan dan kematangan ideal.'],
                        ['num' => '03', 'title' => 'Kemas Dingin', 'desc' => 'Dikemas dalam boks ramah lingkungan berpendingin agar tetap renyah dan bebas memar.'],
                        ['num' => '04', 'title' => 'Nikmati & Ulas', 'desc' => 'Tiba di rumah dalam hitungan jam. Bagikan ulasan Anda untuk membantu pembeli lain.'],
                    ] as $step)
                        <div class="space-y-3 border-t border-obsidian-line pt-5">
                            <p class="text-sm font-semibold text-lime-fresh tabular-nums">{{ $step['num'] }}</p>
                            <h3 class="text-base font-semibold text-[#F5EFE5]">{{ $step['title'] }}</h3>
                            <p class="text-xs leading-relaxed text-[#EAE0D0]/65">{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Warm Cream Product Shelf: Best-Selling Fruits --}}
    <section id="featured-products" class="mx-auto max-w-7xl px-4 py-14 sm:py-20 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Favorit Pelanggan</p>
                <h2 class="mt-1.5 font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                    Buah Paling Laris
                </h2>
            </div>
            <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-5 py-2.5 text-xs font-semibold text-ink transition hover:border-obsidian hover:bg-obsidian hover:text-[#F5EFE5]">
                <span>Lihat semua buah</span>
                <span>&rarr;</span>
            </a>
        </div>

        <div class="mt-9 grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-6 sm:gap-y-10 lg:grid-cols-4">
            @forelse ($bestSellers as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-2 lg:col-span-4">
                    <x-empty-state title="Belum ada produk tersedia" description="Buah segar akan tampil di sini setelah ditambahkan ke katalog." />
                </div>
            @endforelse
        </div>
    </section>

    {{-- Editorial FAQ & Cozy Philosophy Split --}}
    <section class="mx-auto max-w-7xl px-4 pb-14 sm:pb-20 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-line bg-surface p-6 sm:p-10 lg:p-12">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                {{-- Left Editorial Quote & Info --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="space-y-3">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Info Penting</p>
                        <h2 class="font-display text-2xl sm:text-3xl font-semibold tracking-tight text-ink">
                            Cara belanja di FreshMart
                        </h2>
                        <p class="text-sm leading-relaxed text-ink-muted">
                            Semua yang perlu Anda ketahui tentang sumber kebun kami, pengiriman dingin di hari yang sama, dan garansi kesegaran.
                        </p>
                    </div>

                    <div class="rounded-2xl bg-obsidian p-6 text-[#F5EFE5] space-y-3">
                        <p class="text-sm leading-relaxed text-[#EAE0D0]/90">
                            "Membeli buah segar seharusnya tidak seperti menebak. Kami menyortir tiap panen dengan jujur dan membiarkan ulasan pelanggan berbicara."
                        </p>
                        <p class="text-xs font-semibold text-lime-fresh">Tim Kualitas FreshMart</p>
                    </div>
                </div>

                {{-- Right Interactive Clean Accordion --}}
                <div class="lg:col-span-7 divide-y divide-line border-t border-b border-line" x-data="{ openFaq: 0 }">
                    @foreach ([
                        ['q' => 'Seberapa segar buah saat tiba di rumah?', 'a' => 'Kami menerima stok baru setiap pagi langsung dari kebun mitra. Pesanan baru dikemas setelah checkout dan dikirim menggunakan tas berpendingin.'],
                        ['q' => 'Berapa lama pengiriman hari yang sama?', 'a' => 'Pesanan sebelum pukul 18:00 WIB dikirim dalam 2–4 jam di area jangkauan kami, menjaga buah tetap dingin dan segar sampai di tangan Anda.'],
                        ['q' => 'Apakah ulasan pelanggan di sini transparan?', 'a' => 'Ya. Semua ulasan pelanggan ditampilkan secara terbuka beserta analisis sentimen keseluruhan toko agar Anda bisa berbelanja dengan tenang.'],
                        ['q' => 'Bagaimana jika buah tiba dalam kondisi memar?', 'a' => 'Hubungi tim kami dalam 24 jam dengan foto singkat, dan kami akan segera mengganti atau mengembalikan dana untuk item tersebut.'],
                    ] as $i => $faq)
                        <div class="py-4">
                            <button
                                type="button"
                                @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}"
                                class="flex w-full items-center justify-between gap-4 text-left cursor-pointer"
                            >
                                <span class="text-sm font-semibold text-ink">{{ $faq['q'] }}</span>
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-line text-xs font-semibold text-ink-muted">
                                    <span x-show="openFaq !== {{ $i }}">+</span>
                                    <span x-show="openFaq === {{ $i }}" x-cloak>&minus;</span>
                                </span>
                            </button>
                            <div x-show="openFaq === {{ $i }}" x-transition x-cloak class="pt-3 pr-8">
                                <p class="text-xs sm:text-sm leading-relaxed text-ink-muted">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Store Reviews ("Apa kata mereka?" + Form Ulasan Toko) --}}
    <section id="store-reviews" class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Ulasan Toko</p>
                <h2 class="mt-1.5 font-display text-2xl sm:text-3xl font-semibold tracking-tight text-ink">
                    Apa kata mereka tentang FreshMart?
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if (($storeRatingSummary['total'] ?? 0) > 0)
                    <div class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-xs font-medium text-ink">
                        <span class="text-amber-500">&#9733;</span>
                        <span class="font-semibold tabular-nums">{{ number_format($storeRatingSummary['average'], 1) }}</span>
                        <span class="text-ink-muted">&middot; {{ $storeRatingSummary['total'] }} ulasan</span>
                    </div>
                @endif
                <a href="{{ route('store-reviews.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface px-4 py-2 text-xs font-semibold text-ink transition hover:border-obsidian hover:bg-obsidian hover:text-[#F5EFE5]">
                    <span>Semua Ulasan &amp; Analisis</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
            {{-- Left: Cozy Store Review Submission Form --}}
            <div class="lg:col-span-5">
                <div class="rounded-3xl border border-line bg-surface p-6 sm:p-7 space-y-5">
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold text-ink">Bagikan pengalaman Anda</h3>
                        <p class="text-xs leading-relaxed text-ink-muted">
                            Ceritakan pengalaman belanja Anda di FreshMart — mulai dari kesegaran buah, kecepatan pengiriman, hingga pelayanan kami.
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
                                <label for="store-review-text" class="block text-xs font-semibold text-ink">Ulasan Anda</label>
                                <textarea
                                    id="store-review-text"
                                    name="review_text"
                                    rows="4"
                                    required
                                    minlength="10"
                                    placeholder="Buahnya segar, pengemasan rapi, pengiriman cepat..."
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
                        <div class="rounded-2xl border border-line/80 bg-canvas/60 p-5 space-y-4">
                            <p class="text-xs leading-relaxed text-ink-muted">
                                Masuk terlebih dahulu untuk membagikan ulasan Anda tentang FreshMart dan membantu pembeli lain.
                            </p>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <x-button :href="route('login')" variant="dark" size="sm">
                                    Masuk untuk Menulis Ulasan &rarr;
                                </x-button>
                                <x-button :href="route('register')" variant="outline" size="sm">
                                    Daftar Akun
                                </x-button>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Right: Live Store Reviews List --}}
            <div class="lg:col-span-7">
                @if ($storeReviews->isNotEmpty())
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($storeReviews as $review)
                            <article class="flex flex-col justify-between gap-4 rounded-2xl border border-line bg-surface p-5">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex text-xs tracking-widest text-amber-500">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <span class="{{ $s <= $review->rating ? 'text-amber-500' : 'text-line' }}">&#9733;</span>
                                            @endfor
                                        </span>
                                        <span class="text-[11px] text-ink-muted">{{ $review->created_at->format('d M Y') }}</span>
                                    </div>
                                    <p class="text-sm leading-relaxed text-ink">"{{ $review->review_text }}"</p>
                                    @if ($review->hasReply())
                                        <div class="rounded-xl border border-line/80 bg-canvas/75 px-3.5 py-2.5 space-y-1">
                                            <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-ink-muted">Balasan FreshMart</p>
                                            <p class="text-xs leading-relaxed text-ink-muted line-clamp-2">{{ $review->admin_reply }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2.5 border-t border-line/80 pt-3.5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-obsidian text-[11px] font-semibold text-[#F5EFE5]">
                                        {{ strtoupper(substr($review->user?->name ?? 'P', 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-ink">{{ $review->user?->name ?? 'Pelanggan FreshMart' }}</p>
                                        <p class="text-[10px] text-ink-muted">Ulasan Toko</p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ([
                            ['name' => 'Ayu Pratama', 'city' => 'Jakarta Selatan', 'quote' => 'Mangga Harumanisnya manis banget dan sampai masih segar. Packaging-nya rapi tanpa ada buah yang memar.'],
                            ['name' => 'Budi Santoso', 'city' => 'Bandung', 'quote' => 'Pengiriman cepat dan apel Fujinya renyah semua. Jadi langganan belanja buah mingguan untuk keluarga.'],
                            ['name' => 'Nadia Kusuma', 'city' => 'Surabaya', 'quote' => 'Suka sekali karena stok jelas, checkout gampang, dan pelayanannya selalu ramah dan responsif.'],
                            ['name' => 'Raka Wijaya', 'city' => 'Depok', 'quote' => 'Cold pack-nya benar-benar menjaga buah tetap dingin sampai rumah. Recommended banget untuk buah harian.'],
                        ] as $testimonial)
                            <article class="flex flex-col justify-between gap-4 rounded-2xl border border-line bg-surface p-5">
                                <div class="space-y-3">
                                    <span class="inline-flex text-xs tracking-widest text-amber-500">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                    <p class="text-sm leading-relaxed text-ink">"{{ $testimonial['quote'] }}"</p>
                                </div>
                                <div class="border-t border-line/80 pt-3.5">
                                    <p class="text-xs font-semibold text-ink">{{ $testimonial['name'] }}</p>
                                    <p class="text-[10px] text-ink-muted">{{ $testimonial['city'] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.store>
