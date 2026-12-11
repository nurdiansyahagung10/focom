@props([
    'title' => 'FreshMart',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — FreshMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink">
    <div class="grid min-h-screen lg:grid-cols-12">
        {{-- Editorial Organic Brand Panel --}}
        <div class="relative hidden lg:col-span-5 lg:m-4 lg:flex flex-col justify-between overflow-hidden rounded-[2.25rem] bg-obsidian p-12 text-white bento-shadow">
            <a href="{{ route('home') }}" class="relative z-10">
                <x-brand-logo variant="light" />
            </a>

            <div class="relative z-10 space-y-5">
                <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-lime-fresh">
                    Farm-to-door freshness
                </span>
                <h1 class="font-display text-4xl font-semibold leading-tight">
                    Fresh fruits, picked at peak ripeness.
                </h1>
                <p class="max-w-sm text-sm leading-relaxed text-white/75">
                    Manage your orders, save delivery addresses, and share honest reviews that help every shopper pick the sweetest harvest.
                </p>
            </div>

            <div class="relative z-10 flex items-center gap-6 text-xs text-white/70">
                <span>100% Fresh Guarantee</span>
                <span>&bull;</span>
                <span>Same-Day Delivery</span>
            </div>

            {{-- Subtle organic background circle --}}
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-brand-600/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -top-20 right-12 h-56 w-56 rounded-full bg-lime-fresh/15 blur-2xl"></div>
        </div>

        {{-- Form Panel --}}
        <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:col-span-7">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <a href="{{ route('home') }}">
                        <x-brand-logo />
                    </a>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
