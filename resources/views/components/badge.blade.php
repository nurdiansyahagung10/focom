@props([
    'variant' => 'brand',
])

@php
    $styles = [
        'brand' => 'bg-canvas-subtle text-ink border-line',
        'lime' => 'bg-canvas-subtle text-ink border-line',
        'neutral' => 'bg-surface text-ink-muted border-line',
        'success' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
        'danger' => 'bg-red-50 text-danger border-red-200',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-medium '.($styles[$variant] ?? $styles['brand'])]) }}>
    {{ $slot }}
</span>
