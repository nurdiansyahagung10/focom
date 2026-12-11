@props([
    'title' => 'FreshMart — Fresh Fruits, Delivered to Your Door',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink pb-20 md:pb-0">
    {{-- Floating Modern Pill Header --}}
    <header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 pt-3 px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl glass-panel bento-shadow rounded-full border border-white/80 px-4 sm:px-5 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" aria-label="FreshMart Home" class="shrink-0">
                <x-brand-logo />
            </a>

            {{-- Centered Floating Pill Navigation --}}
            <nav class="hidden md:flex items-center gap-1 rounded-full bg-canvas-subtle/90 p-1 text-xs font-semibold" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('home') ? 'bg-surface text-brand-800 shadow-xs' : 'text-ink-muted hover:text-ink' }}">
                    Home
                </a>
                <a href="{{ route('shop.index') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('shop.*', 'products.*') ? 'bg-surface text-brand-800 shadow-xs' : 'text-ink-muted hover:text-ink' }}">
                    Shop
                </a>
                <a href="{{ route('categories.index') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('categories.*') ? 'bg-surface text-brand-800 shadow-xs' : 'text-ink-muted hover:text-ink' }}">
                    Categories
                </a>
                <a href="{{ route('about') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('about') ? 'bg-surface text-brand-800 shadow-xs' : 'text-ink-muted hover:text-ink' }}">
                    About Us
                </a>
            </nav>

            {{-- Right Utilities --}}
            <div class="flex items-center gap-2">
                {{-- Pill Quick Search (Desktop) --}}
                <form method="GET" action="{{ route('shop.index') }}" class="hidden xl:flex items-center relative">
                    <svg class="pointer-events-none absolute left-3.5 h-4 w-4 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search fresh fruits..."
                        class="w-48 rounded-full border border-line bg-surface py-2 pl-9 pr-4 text-xs text-ink placeholder:text-ink-muted/75 transition focus:w-56 focus:border-brand-600 focus:outline-none"
                    >
                </form>

                {{-- Circular Cart Pill --}}
                <a href="{{ route('cart.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center rounded-full border border-line/80 bg-surface text-ink transition hover:border-brand-600 hover:text-brand-600" aria-label="Shopping cart">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    <span class="absolute -top-1 -right-1 flex h-4.5 min-w-4.5 items-center justify-center rounded-full bg-brand-600 px-1 text-[10px] font-bold text-white tabular-nums">{{ $cartCount ?? 0 }}</span>
                </a>

                @auth
                    <div x-data="{ open: false }" class="relative">
                        <button
                            type="button"
                            @click="open = !open"
                            @click.outside="open = false"
                            class="inline-flex items-center gap-2 rounded-full border border-line/80 bg-surface py-1 pl-1 pr-3 text-xs font-semibold text-ink transition hover:border-brand-600 cursor-pointer"
                        >
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline max-w-24 truncate">{{ auth()->user()->name }}</span>
                            <svg class="h-3.5 w-3.5 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>

                        <div
                            x-cloak
                            x-show="open"
                            x-transition
                            class="absolute right-0 mt-2.5 w-56 rounded-3xl border border-line bg-surface p-2 bento-shadow"
                        >
                            <div class="border-b border-line px-3.5 py-2.5">
                                <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-ink-muted">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="mt-1 space-y-0.5">
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-2xl px-3.5 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">
                                        Admin Dashboard
                                    </a>
                                @endif
                                <a href="{{ route('orders.index') }}" class="flex items-center gap-2 rounded-2xl px-3.5 py-2 text-sm text-ink hover:bg-brand-50">
                                    My Orders
                                </a>
                                <a href="{{ route('reviews.index') }}" class="flex items-center gap-2 rounded-2xl px-3.5 py-2 text-sm text-ink hover:bg-brand-50">
                                    My Reviews
                                </a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-2xl px-3.5 py-2 text-sm text-ink hover:bg-brand-50">
                                    Profile &amp; Addresses
                                </a>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-line pt-1">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-2xl px-3.5 py-2 text-left text-sm font-medium text-danger hover:bg-red-50 cursor-pointer">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex rounded-full px-3 py-2 text-xs font-semibold text-ink-muted hover:text-brand-700">
                        Sign In
                    </a>
                    <x-button :href="route('register')" variant="dark" size="sm">
                        Join
                    </x-button>
                @endauth
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if (session('success') || session('error') || session('info'))
        <div class="mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            @if (session('error'))
                <x-alert type="error" :message="session('error')" />
            @endif
            @if (session('info'))
                <x-alert type="info" :message="session('info')" />
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Floating Mobile Bottom Dock (Inspired by Minimalist Mobile App Mockup) --}}
    <nav class="fixed bottom-4 inset-x-4 z-40 md:hidden" aria-label="Mobile quick navigation">
        <div class="mx-auto max-w-md glass-panel bento-shadow flex items-center justify-around rounded-full border border-white/90 px-3 py-2">
            <a href="{{ route('home') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('home') ? 'bg-brand-600 text-white' : 'text-ink-muted hover:text-ink' }}" aria-label="Home">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </a>
            <a href="{{ route('shop.index') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('shop.*', 'products.*') ? 'bg-brand-600 text-white' : 'text-ink-muted hover:text-ink' }}" aria-label="Shop">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </a>
            <a href="{{ route('cart.index') }}" class="relative flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('cart.*') ? 'bg-brand-600 text-white' : 'text-ink-muted hover:text-ink' }}" aria-label="Cart">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                @if (($cartCount ?? 0) > 0)
                    <span class="absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-600 px-1 text-[9px] font-bold text-white">{{ $cartCount }}</span>
                @endif
            </a>
            <a href="{{ auth()->check() ? route('orders.index') : route('login') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('orders.*') ? 'bg-brand-600 text-white' : 'text-ink-muted hover:text-ink' }}" aria-label="Orders">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            </a>
            <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('profile.*') ? 'bg-brand-600 text-white' : 'text-ink-muted hover:text-ink' }}" aria-label="Account">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
            </a>
        </div>
    </nav>

    {{-- Modern Bento Rounded Footer --}}
    <footer class="mt-10 sm:mt-14 px-4 pb-6 sm:px-6 sm:pb-8 lg:px-8">
        <div class="mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-obsidian text-white px-6 py-10 sm:px-12 sm:py-12">
            <div class="grid gap-8 md:grid-cols-4">
                <div class="md:col-span-2 space-y-4">
                    <x-brand-logo variant="light" />
                    <p class="max-w-md text-sm leading-relaxed text-white/70">
                        Hand-selected fresh fruits harvested from trusted local orchards and delivered straight to your kitchen with cold-chain care and transparent verified reviews.
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-lime-fresh">Explore</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-white/75">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                        <li><a href="{{ route('shop.index') }}" class="hover:text-white">Shop Fruits</a></li>
                        <li><a href="{{ route('categories.index') }}" class="hover:text-white">Categories</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white">About Us</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-lime-fresh">Contact</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-white/75">
                        <li>hello@freshmart.test</li>
                        <li>+62 21 5550 1234</li>
                        <li>Jakarta Selatan, Indonesia</li>
                        <li>Daily, 07:00 – 21:00 WIB</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 sm:mt-10 flex flex-col items-center justify-between gap-2 border-t border-white/10 pt-5 text-xs text-white/55 sm:flex-row">
                <p>&copy; {{ date('Y') }} FreshMart. All rights reserved.</p>
                <p>Fresh Quality &middot; Fast Delivery &middot; Trusted Products</p>
            </div>
        </div>
    </footer>
</body>
</html>
