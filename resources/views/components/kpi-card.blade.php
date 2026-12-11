@props([
    'label',
    'value',
    'helper' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-[1.75rem] border border-white/90 bg-surface p-5 bento-shadow transition duration-200 hover:-translate-y-0.5']) }}>
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-widest text-ink-muted">{{ $label }}</p>
            <p class="mt-2.5 font-display text-2xl font-bold tracking-tight text-ink tabular-nums">{{ $value }}</p>
            @if ($helper)
                <p class="mt-1 text-xs text-ink-muted">{{ $helper }}</p>
            @endif
        </div>
        @if (isset($icon))
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-canvas-subtle text-brand-700">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>
