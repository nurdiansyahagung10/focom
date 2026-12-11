@props([
    'variant' => 'default', // default | light
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $variant === 'light' ? 'bg-white/15 text-lime-fresh' : 'bg-brand-600 text-lime-fresh' }} shadow-xs">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
        </svg>
    </span>
    <span class="font-display text-xl font-bold tracking-tight {{ $variant === 'light' ? 'text-white' : 'text-brand-800' }}">
        Fresh<span class="{{ $variant === 'light' ? 'text-lime-fresh' : 'text-brand-600' }}">Mart</span>
    </span>
</span>
