@props([
    'label',
    'value',
    'helper' => null,
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface p-5 transition duration-200 hover:border-obsidian/25']) }}>
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ $label }}</p>
            <p class="mt-2 font-display text-2xl font-semibold tracking-tight text-ink tabular-nums">{{ $value }}</p>
            @if ($helper)
                <p class="mt-1 text-xs text-ink-muted">{{ $helper }}</p>
            @endif
        </div>
        @if (isset($icon))
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-canvas-subtle text-ink">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>
