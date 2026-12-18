@props([
    'type' => 'success',
    'message' => null,
])

@php
    $styles = [
        'success' => 'border-obsidian-line bg-obsidian text-[#F5EFE5]',
        'error' => 'border-danger/25 bg-[#FBF1EF] text-[#7A2218]',
        'warning' => 'border-amber-300/70 bg-[#FBF6EA] text-[#6B4A12]',
        'info' => 'border-line bg-surface text-ink',
    ];

    $iconBadge = [
        'success' => 'bg-white/10 text-lime-fresh',
        'error' => 'bg-danger/10 text-danger',
        'warning' => 'bg-amber-500/15 text-amber-700',
        'info' => 'bg-canvas-subtle text-ink',
    ];
@endphp

@if ($message || trim($slot) !== '')
    <div
        x-data="{ open: true }"
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        role="alert"
        {{ $attributes->merge(['class' => 'flex items-center justify-between gap-3 rounded-2xl border px-4 py-3 text-sm '.($styles[$type] ?? $styles['info'])]) }}
    >
        <div class="flex items-center gap-3 min-w-0">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $iconBadge[$type] ?? $iconBadge['info'] }}">
                @if ($type === 'success')
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
                @elseif ($type === 'error')
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                @else
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                @endif
            </span>
            <div class="text-xs sm:text-sm font-medium leading-snug">{{ $message ?? $slot }}</div>
        </div>
        <button type="button" @click="open = false" class="shrink-0 rounded-full p-1 opacity-60 transition hover:opacity-100 cursor-pointer" aria-label="Dismiss alert">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>
@endif
