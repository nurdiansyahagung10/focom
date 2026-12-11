@props([
    'type' => 'success',
    'message' => null,
])

@php
    $styles = [
        'success' => 'border-green-200 bg-green-50 text-green-900',
        'error' => 'border-red-200 bg-red-50 text-red-900',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-900',
        'info' => 'border-brand-200 bg-brand-50 text-brand-900',
    ];
@endphp

@if ($message || trim($slot) !== '')
    <div
        x-data="{ open: true }"
        x-show="open"
        x-transition
        role="alert"
        {{ $attributes->merge(['class' => 'flex items-start justify-between gap-3 rounded-2xl border px-4 py-3 text-sm '.($styles[$type] ?? $styles['info'])]) }}
    >
        <div class="flex items-start gap-2.5">
            <span class="mt-0.5 shrink-0">
                @if ($type === 'success')
                    <svg class="h-4 w-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                @elseif ($type === 'error')
                    <svg class="h-4 w-4 text-danger" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                @else
                    <svg class="h-4 w-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                @endif
            </span>
            <div>{{ $message ?? $slot }}</div>
        </div>
        <button type="button" @click="open = false" class="shrink-0 opacity-60 hover:opacity-100 cursor-pointer" aria-label="Dismiss alert">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>
@endif
