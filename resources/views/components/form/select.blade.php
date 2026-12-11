@props([
    'label' => null,
    'name',
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-ink">
            {{ $label }}
            @if ($attributes->has('required'))
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded-2xl border bg-surface px-4 py-2.5 text-sm text-ink transition focus:outline-none focus:ring-2 '.($hasError ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-line focus:border-brand-600 focus:ring-brand-600/20'),
        ]) }}
    >
        {{ $slot }}
    </select>

    <x-form.error :name="$name" />
</div>
