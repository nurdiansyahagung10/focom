<x-layouts.store title="Page Not Found — FreshMart">
    <section class="mx-auto max-w-2xl px-4 py-20 text-center space-y-6">
        <span class="inline-flex items-center rounded-full bg-lime-soft px-4 py-1.5 text-xs font-semibold text-brand-800">
            404 &middot; Not Found
        </span>
        <h1 class="font-display text-4xl font-semibold text-ink sm:text-5xl">
            We couldn't find that harvest.
        </h1>
        <p class="mx-auto max-w-md text-sm leading-relaxed text-ink-muted">
            The page or fruit you're looking for may have moved or sold out for the season.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <x-button :href="route('home')" size="lg">Back to Home</x-button>
            <x-button :href="route('shop.index')" variant="outline" size="lg">Browse Fresh Fruits</x-button>
        </div>
    </section>
</x-layouts.store>
