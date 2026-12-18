@props([
    'variant' => 'brand',
])

@php
    $styles = [
        'brand' => 'bg-canvas-subtle/80 text-ink border-line',
        'lime' => 'bg-canvas-subtle/80 text-ink border-line',
        'neutral' => 'bg-canvas/70 text-ink-muted border-line',
        'success' => 'bg-[#EDF2EC] text-[#284231] border-[#D5E0D3]',
        'warning' => 'bg-[#F5EFE0] text-[#73511B] border-[#E3D3B3]',
        'danger' => 'bg-[#F6EAE7] text-[#843025] border-[#E5C9C2]',
    ];

    $dots = [
        'success' => 'bg-[#3E6B4C]',
        'warning' => 'bg-[#B8832E]',
        'danger' => 'bg-[#B84333]',
        'neutral' => 'bg-ink-muted/45',
    ];

    $dotClass = $dots[$variant] ?? null;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 text-[11px] font-medium tracking-wide '.($styles[$variant] ?? $styles['brand'])]) }}>
    @if ($dotClass)
        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $dotClass }}"></span>
    @endif
    <span>{{ $slot }}</span>
</span>
