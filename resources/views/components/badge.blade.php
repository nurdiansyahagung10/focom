@props([
    'variant' => 'brand',
])

@php
    $styles = [
        'brand' => 'bg-brand-50 text-brand-800 border-brand-200/70',
        'lime' => 'bg-lime-soft text-brand-800 border-lime-fresh/60',
        'neutral' => 'bg-gray-100 text-ink-muted border-line',
        'success' => 'bg-green-50 text-green-700 border-green-200',
        'warning' => 'bg-amber-50 text-amber-800 border-amber-200',
        'danger' => 'bg-red-50 text-danger border-red-200',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-medium '.($styles[$variant] ?? $styles['brand'])]) }}>
    {{ $slot }}
</span>
