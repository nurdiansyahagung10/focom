@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold transition duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';

    $variants = [
        'primary' => 'bg-brand-600 text-white hover:bg-brand-800 shadow-xs',
        'dark' => 'bg-brand-600 text-white hover:bg-brand-800 shadow-xs',
        'secondary' => 'bg-brand-50 text-brand-800 hover:bg-brand-600 hover:text-white',
        'outline' => 'border border-line bg-surface text-ink hover:border-obsidian hover:text-obsidian',
        'ghost' => 'text-ink-muted hover:bg-canvas-subtle hover:text-ink',
        'danger' => 'bg-danger text-white hover:bg-red-700 shadow-xs',
    ];

    $sizes = [
        'sm' => 'rounded-full px-4 py-2 text-xs',
        'md' => 'rounded-full px-5 py-2.5 text-sm',
        'lg' => 'rounded-full px-7 py-3.5 text-sm',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
