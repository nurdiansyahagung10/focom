<x-layouts.store title="Access Restricted — FreshMart">
    <section class="mx-auto max-w-2xl px-4 py-20 text-center space-y-6">
        <span class="inline-flex items-center rounded-full bg-red-50 px-4 py-1.5 text-xs font-semibold text-danger">
            403 &middot; Restricted Access
        </span>
        <h1 class="font-display text-4xl font-semibold text-ink sm:text-5xl">
            You don't have permission to view this page.
        </h1>
        <p class="mx-auto max-w-md text-sm leading-relaxed text-ink-muted">
            This area is reserved for authorized FreshMart accounts.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <x-button :href="route('home')" size="lg">Return to Storefront</x-button>
        </div>
    </section>
</x-layouts.store>
