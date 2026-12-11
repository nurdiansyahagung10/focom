@props([
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'rounded-[1.75rem] border border-white/90 bg-surface bento-shadow '.$padding]) }}>
    {{ $slot }}
</div>
