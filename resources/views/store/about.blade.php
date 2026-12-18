<x-layouts.store title="About Us — FreshMart">
    <section class="mx-auto max-w-5xl px-4 py-12 sm:py-16 sm:px-6 lg:px-8 space-y-12">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-end border-b border-line pb-10">
            <div class="lg:col-span-7 space-y-4">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Our Story</p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-ink sm:text-5xl lg:leading-[1.08]">
                    Bringing orchard-fresh fruit to everyday tables.
                </h1>
            </div>
            <div class="lg:col-span-5">
                <p class="text-sm leading-relaxed text-ink-muted">
                    FreshMart connects local fruit farmers with households looking for reliable, fresh produce without the guesswork. Every order is packed with care, and every verified customer review helps us continually improve fruit quality and service.
                </p>
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-3">
            <div class="rounded-2xl border border-line bg-surface p-6 space-y-2.5">
                <p class="text-xs font-semibold text-ink-muted tabular-nums">01</p>
                <h2 class="text-base font-semibold text-ink">Direct Sourcing</h2>
                <p class="text-sm leading-relaxed text-ink-muted">We partner with local growers across Indonesia to keep transit times short and flavor at its peak.</p>
            </div>
            <div class="rounded-2xl border border-line bg-surface p-6 space-y-2.5">
                <p class="text-xs font-semibold text-ink-muted tabular-nums">02</p>
                <h2 class="text-base font-semibold text-ink">Honest Reviews</h2>
                <p class="text-sm leading-relaxed text-ink-muted">Only customers with completed orders can submit product ratings and reviews, keeping feedback authentic.</p>
            </div>
            <div class="rounded-2xl border border-line bg-surface p-6 space-y-2.5">
                <p class="text-xs font-semibold text-ink-muted tabular-nums">03</p>
                <h2 class="text-base font-semibold text-ink">Data-Driven Quality</h2>
                <p class="text-sm leading-relaxed text-ink-muted">Structured customer feedback empowers AI-assisted sentiment insights to elevate harvest standards.</p>
            </div>
        </div>

        <div class="rounded-3xl bg-obsidian p-8 sm:p-10 text-[#F5EFE5] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="max-w-lg space-y-2">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-lime-fresh">Ready to taste the harvest?</p>
                <h2 class="text-2xl font-semibold tracking-tight">Explore today's freshest local picks.</h2>
            </div>
            <x-button :href="route('shop.index')" variant="light" size="md">
                Shop Fresh Fruits &rarr;
            </x-button>
        </div>
    </section>
</x-layouts.store>
