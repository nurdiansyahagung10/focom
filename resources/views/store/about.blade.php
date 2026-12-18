<x-layouts.store title="Tentang Kami — FreshMart">
    @php
        $leadPhoto = $showcaseProducts->get(0)?->primaryImageUrl();
        $secondPhoto = $showcaseProducts->get(1)?->primaryImageUrl();
        $thirdPhoto = $showcaseProducts->get(2)?->primaryImageUrl();
    @endphp

    {{-- 1. Editorial Hero + Bento Photo Collage --}}
    <section class="mx-auto max-w-7xl px-4 pt-10 pb-14 sm:px-6 sm:pt-14 sm:pb-20 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
            {{-- Left: Story Lead --}}
            <div class="lg:col-span-6 space-y-6">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-ink-muted">
                    Cerita Kami &middot; FreshMart Indonesia
                </p>

                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-5xl lg:leading-[1.08]">
                    Buah segar petikan kebun, disortir jujur, dikirim dingin.
                </h1>

                <p class="text-sm sm:text-base leading-relaxed text-ink-muted max-w-xl">
                    FreshMart hadir dari satu hal sederhana: belanja buah secara online seharusnya tidak terasa seperti untung-untungan. Kami bermitra langsung dengan petani kebun lokal di Indonesia, menyortir panen setiap pagi berdasarkan tekstur dan kemanisan alami, lalu mengantarnya dingin ke dapur Anda dalam hitungan jam.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-3 rounded-full bg-obsidian pl-6 pr-2.5 py-2.5 text-sm font-semibold text-[#F5EFE5] transition hover:bg-brand-700"
                    >
                        <span>Jelajahi Buah Segar</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#F5EFE5] text-obsidian text-xs">&rarr;</span>
                    </a>
                    <x-button :href="route('store-reviews.index')" variant="outline" size="md">
                        Baca Ulasan Toko
                    </x-button>
                </div>
            </div>

            {{-- Right: Cozy Editorial Bento Collage --}}
            <div class="lg:col-span-6 grid grid-cols-12 gap-3.5 sm:gap-4">
                <div class="col-span-7 overflow-hidden rounded-3xl border border-line bg-surface aspect-[4/4.6]">
                    @if ($leadPhoto)
                        <img src="{{ $leadPhoto }}" alt="Panen segar FreshMart" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-canvas-subtle text-xs text-ink-muted">Panen Segar</div>
                    @endif
                </div>

                <div class="col-span-5 flex flex-col gap-3.5 sm:gap-4">
                    <div class="overflow-hidden rounded-3xl border border-line bg-surface aspect-square">
                        @if ($secondPhoto)
                            <img src="{{ $secondPhoto }}" alt="Buah lokal pilihan" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-canvas-subtle text-xs text-ink-muted">Pilihan Kebun</div>
                        @endif
                    </div>

                    <div class="flex-1 rounded-3xl bg-obsidian p-5 text-[#F5EFE5] flex flex-col justify-between gap-4 border border-obsidian-line">
                        <p class="text-xs sm:text-[13px] leading-relaxed text-[#EAE0D0]/90">
                            "Kematangan terbaik bukan kebetulan—melainkan hasil rantai pasok yang pendek, sortir teliti, dan mendengar setiap ulasan pelanggan."
                        </p>
                        <p class="text-[11px] font-semibold text-lime-fresh">Tim Kualitas FreshMart</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Live Store Impact Strip (Matte Charcoal Band) --}}
    <section class="bg-obsidian text-[#F5EFE5] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b border-obsidian-line pb-6">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-lime-fresh">Dalam Angka</p>
                    <h2 class="mt-1.5 font-display text-2xl sm:text-3xl font-semibold tracking-tight">
                        Kesegaran yang bisa Anda buktikan.
                    </h2>
                </div>
                <p class="max-w-md text-xs sm:text-sm leading-relaxed text-[#EAE0D0]/65">
                    Setiap batch dipantau dari kedatangan panen hingga tiba di rumah, didukung rating pelanggan nyata dan analisis sentimen berbasis AI.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-2xl border border-obsidian-line bg-obsidian-soft p-5 sm:p-6 space-y-1.5">
                    <p class="font-display text-3xl sm:text-4xl font-semibold tracking-tight tabular-nums">{{ $stats['products'] }}+</p>
                    <p class="text-xs font-semibold text-lime-fresh">Buah Lokal Pilihan</p>
                    <p class="text-[11px] leading-relaxed text-[#EAE0D0]/60">Tersebar di {{ $stats['categories'] }} kategori buah musiman &amp; harian.</p>
                </div>

                <div class="rounded-2xl border border-obsidian-line bg-obsidian-soft p-5 sm:p-6 space-y-1.5">
                    <p class="font-display text-3xl sm:text-4xl font-semibold tracking-tight tabular-nums">2–4j</p>
                    <p class="text-xs font-semibold text-lime-fresh">Pengiriman Dingin</p>
                    <p class="text-[11px] leading-relaxed text-[#EAE0D0]/60">Dikirim dalam kemasan berpendingin agar buah tetap segar.</p>
                </div>

                <div class="rounded-2xl border border-obsidian-line bg-obsidian-soft p-5 sm:p-6 space-y-1.5">
                    <p class="font-display text-3xl sm:text-4xl font-semibold tracking-tight tabular-nums">
                        {{ $stats['reviews'] > 0 ? number_format($stats['avg_rating'], 1) : '4.9' }}<span class="text-xl text-amber-400"> &#9733;</span>
                    </p>
                    <p class="text-xs font-semibold text-lime-fresh">Rating Keseluruhan Toko</p>
                    <p class="text-[11px] leading-relaxed text-[#EAE0D0]/60">
                        {{ $stats['reviews'] > 0 ? 'Dari '.number_format($stats['reviews']).' ulasan pelanggan yang tayang.' : 'Dinilai langsung oleh keluarga pelanggan FreshMart.' }}
                    </p>
                </div>

                <div class="rounded-2xl border border-obsidian-line bg-obsidian-soft p-5 sm:p-6 space-y-1.5">
                    <p class="font-display text-3xl sm:text-4xl font-semibold tracking-tight tabular-nums">24j</p>
                    <p class="text-xs font-semibold text-lime-fresh">Garansi Kesegaran</p>
                    <p class="text-[11px] leading-relaxed text-[#EAE0D0]/60">Penggantian atau pengembalian dana cepat bila buah memar.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Our Philosophy & Three Pillars --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:py-20 sm:px-6 lg:px-8 space-y-12">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-end border-b border-line pb-8">
            <div class="lg:col-span-6 space-y-2">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Filosofi Kami</p>
                <h2 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-4xl">
                    Tiga standar yang selalu kami jaga.
                </h2>
            </div>
            <div class="lg:col-span-6">
                <p class="text-sm leading-relaxed text-ink-muted">
                    Buah di rak supermarket sering melewati banyak perantara dan penyimpanan dingin berminggu-minggu. Kami memangkas rantai tersebut menjadi hitungan jam agar rasa, aroma, dan nutrisinya tetap utuh.
                </p>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach ([
                [
                    'num' => '01',
                    'title' => 'Kemitraan Langsung Kebun Lokal',
                    'desc' => 'Kami bekerja langsung dengan kebun keluarga di Jawa dan Sumatra dengan harga adil bagi petani serta jadwal panen sesuai permintaan harian.',
                    'tag' => 'Rantai Pasok Pendek',
                ],
                [
                    'num' => '02',
                    'title' => 'Kemasan Dingin Ramah Lingkungan',
                    'desc' => 'Setiap pesanan dilindungi sekat kertas kraft berventilasi dan cold pack guna menjaga mangga serta beri tetap utuh tanpa limbah berlebih.',
                    'tag' => 'Perlindungan Anti Memar',
                ],
                [
                    'num' => '03',
                    'title' => 'Ulasan Jujur & Analisis Sentimen AI',
                    'desc' => 'Masukan pelanggan selalu tampil transparan dan dianalisis menggunakan model NLP kami untuk terus meningkatkan kualitas panen berikutnya.',
                    'tag' => 'Kualitas Berbasis Data',
                ],
            ] as $pillar)
                <article class="flex flex-col justify-between gap-6 rounded-3xl border border-line bg-surface p-6 sm:p-7">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-ink-muted tabular-nums">{{ $pillar['num'] }}</span>
                            <span class="rounded-md border border-line bg-canvas-subtle/70 px-2 py-0.5 text-[10px] font-medium text-ink-muted">{{ $pillar['tag'] }}</span>
                        </div>
                        <h3 class="text-lg font-semibold tracking-tight text-ink">{{ $pillar['title'] }}</h3>
                        <p class="text-sm leading-relaxed text-ink-muted">{{ $pillar['desc'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 4. Orchard to Kitchen Journey + Partner Regions --}}
    <section class="mx-auto max-w-7xl px-4 pb-14 sm:pb-20 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-line bg-surface p-6 sm:p-10 lg:p-12 space-y-12">
            {{-- Journey Timeline --}}
            <div class="space-y-8">
                <div class="max-w-xl space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Dari Kebun ke Meja</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-semibold tracking-tight text-ink">
                        Perjalanan harian boks buah Anda.
                    </h2>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['time' => '05:00 WIB', 'title' => 'Kedatangan Pagi', 'desc' => 'Krat panen segar tiba di hub sortir Jakarta langsung dari kebun mitra daerah.'],
                        ['time' => '06:30 WIB', 'title' => 'Sortir Manual', 'desc' => 'Setiap buah diperiksa kemanisan, kepadatan kulit, dan tingkat kematangan alaminya.'],
                        ['time' => 'Saat Dipesan', 'title' => 'Pengemasan Dingin', 'desc' => 'Baru dikemas ketika pesanan masuk menggunakan boks berpendingin—bukan stok kemasan lama.'],
                        ['time' => '2–4 Jam', 'title' => 'Tiba di Rumah', 'desc' => 'Dikirim oleh kurir khusus berpendingin langsung ke depan pintu rumah Anda.'],
                    ] as $stage)
                        <div class="border-t border-line pt-4 space-y-2">
                            <p class="font-mono text-[11px] font-semibold text-brand-700">{{ $stage['time'] }}</p>
                            <h3 class="text-sm sm:text-base font-semibold text-ink">{{ $stage['title'] }}</h3>
                            <p class="text-xs leading-relaxed text-ink-muted">{{ $stage['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Partner Regions Split --}}
            <div class="grid gap-8 border-t border-line pt-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-line bg-canvas-subtle aspect-[4/3]">
                        @if ($thirdPhoto ?? $leadPhoto)
                            <img src="{{ $thirdPhoto ?? $leadPhoto }}" alt="Panen buah Nusantara" class="h-full w-full object-cover">
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-5">
                    <div class="space-y-1.5">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Asal Panen</p>
                        <h3 class="font-display text-2xl font-semibold tracking-tight text-ink">
                            Wilayah kebun mitra di Indonesia.
                        </h3>
                    </div>

                    <div class="divide-y divide-line border-y border-line text-sm">
                        @foreach ([
                            ['region' => 'Probolinggo & Pasuruan, Jawa Timur', 'specialty' => 'Mangga Harumanis & Gedong Gincu'],
                            ['region' => 'Dataran Tinggi Batu & Malang', 'specialty' => 'Apel Kebun Renyah & Jeruk Manis'],
                            ['region' => 'Ciwidey & Lembang, Jawa Barat', 'specialty' => 'Stroberi & Beri Dataran Tinggi'],
                            ['region' => 'Lampung & Sumatra', 'specialty' => 'Pisang Cavendish & Pepaya Matang Pohon'],
                        ] as $origin)
                            <div class="flex flex-col gap-1 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <span class="font-semibold text-ink">{{ $origin['region'] }}</span>
                                <span class="text-xs text-ink-muted">{{ $origin['specialty'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Hub Info + Matte Charcoal Closing CTA --}}
    <section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-12">
            <div class="lg:col-span-5 rounded-3xl border border-line bg-surface p-6 sm:p-8 flex flex-col justify-between gap-6">
                <div class="space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Hub FreshMart</p>
                    <h2 class="font-display text-2xl font-semibold tracking-tight text-ink">Hubungi tim kami.</h2>
                    <p class="text-xs sm:text-sm leading-relaxed text-ink-muted">
                        Punya pertanyaan soal ketersediaan buah musiman, paket buah kantor, atau pesanan aktif? Kami siap membantu setiap hari.
                    </p>
                </div>

                <dl class="space-y-2.5 border-t border-line pt-5 text-xs sm:text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-ink-muted">Hub Sortir</dt>
                        <dd class="font-medium text-ink text-right">Jakarta Selatan, Indonesia</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-ink-muted">Jam Operasional</dt>
                        <dd class="font-medium text-ink text-right">Setiap Hari, 07:00 – 21:00 WIB</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-ink-muted">Email</dt>
                        <dd class="font-medium text-ink text-right">hello@freshmart.test</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-ink-muted">Telepon</dt>
                        <dd class="font-medium text-ink text-right tabular-nums">+62 21 5550 1234</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-7 rounded-3xl bg-obsidian p-8 sm:p-10 text-[#F5EFE5] border border-obsidian-line flex flex-col justify-between gap-8">
                <div class="space-y-3 max-w-lg">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-lime-fresh">Siap Menikmati Panen Hari Ini?</p>
                    <h2 class="font-display text-3xl sm:text-4xl font-semibold tracking-tight leading-tight">
                        Bawa pulang buah segar terbaik hari ini.
                    </h2>
                    <p class="text-sm leading-relaxed text-[#EAE0D0]/70">
                        Lihat stok kebun hari ini, baca ulasan jujur pelanggan, dan nikmati pengiriman dingin langsung ke rumah Anda.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('shop.index') }}"
                        class="inline-flex items-center gap-3 rounded-full bg-[#F5EFE5] pl-6 pr-2.5 py-2.5 text-sm font-semibold text-obsidian transition hover:bg-white"
                    >
                        <span>Belanja Buah Segar</span>
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-obsidian text-[#F5EFE5] text-xs">&rarr;</span>
                    </a>
                    <a
                        href="{{ route('store-reviews.index') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-obsidian-line bg-obsidian-soft px-5 py-3 text-xs sm:text-sm font-semibold text-[#F5EFE5] transition hover:border-lime-fresh"
                    >
                        Lihat Ulasan &amp; Analisis Toko
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.store>
