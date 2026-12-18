@props([
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line/85 bg-surface '.$padding]) }}>
    {{ $slot }}
</div>
