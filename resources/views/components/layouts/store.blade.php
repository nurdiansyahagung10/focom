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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink pb-20 md:pb-0">
    {{-- Top Matte Charcoal Guarantee Bar --}}
    <div class="bg-obsidian text-[#EAE0D0]/85 border-b border-obsidian-line">
        <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-1 text-[11px] font-medium tracking-wide md:justify-between">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-lime-fresh" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                    100% Buah Kebun Lokal Pilihan
                </span>
                <span class="hidden sm:inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-lime-fresh" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                    Pengiriman Dingin Hari yang Sama
                </span>
                <span class="hidden md:inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-lime-fresh" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                    Kemasan Ramah Lingkungan
                </span>
                <span class="hidden lg:inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-lime-fresh" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                    Ulasan Pelanggan Transparan
                </span>
            </div>
        </div>
    </div>

    {{-- Clean Editorial Sticky Header --}}
    <header x-data="{ searchOpen: false }" class="sticky top-0 z-40 border-b border-line/90 bg-canvas/92 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid h-16 grid-cols-2 items-center gap-4 md:grid-cols-3">
                {{-- Left Navigation (Desktop) / Brand (Mobile) --}}
                <div class="flex items-center">
                    <a href="{{ route('home') }}" aria-label="Beranda FreshMart" class="shrink-0 md:hidden">
                        <x-brand-logo />
                    </a>

                    <nav class="hidden md:flex items-center gap-6 text-[11px] font-semibold uppercase tracking-[0.14em]" aria-label="Navigasi utama">
                        <a href="{{ route('home') }}" class="py-1 transition border-b-2 {{ request()->routeIs('home') ? 'border-obsidian text-ink' : 'border-transparent text-ink-muted hover:text-ink' }}">
                            Beranda
                        </a>
                        <a href="{{ route('shop.index') }}" class="py-1 transition border-b-2 {{ request()->routeIs('shop.*', 'products.*') ? 'border-obsidian text-ink' : 'border-transparent text-ink-muted hover:text-ink' }}">
                            Belanja
                        </a>
                        <a href="{{ route('categories.index') }}" class="py-1 transition border-b-2 {{ request()->routeIs('categories.*') ? 'border-obsidian text-ink' : 'border-transparent text-ink-muted hover:text-ink' }}">
                            Kategori
                        </a>
                        <a href="{{ route('store-reviews.index') }}" class="py-1 transition border-b-2 {{ request()->routeIs('store-reviews.*') ? 'border-obsidian text-ink' : 'border-transparent text-ink-muted hover:text-ink' }}">
                            Ulasan
                        </a>
                        <a href="{{ route('about') }}" class="py-1 transition border-b-2 {{ request()->routeIs('about') ? 'border-obsidian text-ink' : 'border-transparent text-ink-muted hover:text-ink' }}">
                            Tentang
                        </a>
                    </nav>
                </div>

                {{-- Centered Clean Wordmark (Desktop) --}}
                <div class="hidden md:flex items-center justify-center">
                    <a href="{{ route('home') }}" aria-label="Beranda FreshMart" class="shrink-0">
                        <x-brand-logo />
                    </a>
                </div>

                {{-- Right Utilities --}}
                <div class="flex items-center justify-end gap-2">
                    {{-- Compact Quick Search (Desktop) --}}
                    <form method="GET" action="{{ route('shop.index') }}" class="hidden xl:flex items-center relative">
                        <svg class="pointer-events-none absolute left-3 h-3.5 w-3.5 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari buah segar..."
                            class="w-40 rounded-full border border-line bg-surface py-1.5 pl-8.5 pr-3.5 text-xs text-ink placeholder:text-ink-muted/75 transition focus:w-48 focus:border-obsidian focus:outline-none"
                        >
                    </form>

                    @auth
                        <div x-data="{ open: false }" class="relative">
                            <button
                                type="button"
                                @click="open = !open"
                                @click.outside="open = false"
                                class="inline-flex h-9 items-center gap-1.5 rounded-full border border-line bg-surface py-1 pl-1 pr-2.5 text-xs font-semibold text-ink transition hover:border-obsidian cursor-pointer"
                            >
                                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-obsidian text-[11px] font-bold text-[#F5EFE5]">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden lg:inline max-w-20 truncate">{{ auth()->user()->name }}</span>
                                <svg class="h-3.5 w-3.5 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div
                                x-cloak
                                x-show="open"
                                x-transition
                                class="absolute right-0 mt-2 w-56 rounded-2xl border border-line bg-surface p-2 bento-shadow"
                            >
                                <div class="border-b border-line px-3 py-2">
                                    <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                                    <p class="truncate text-xs text-ink-muted">{{ auth()->user()->email }}</p>
                                </div>
                                <div class="mt-1 space-y-0.5">
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-brand-700 hover:bg-canvas-subtle">
                                            Dashboard Admin
                                        </a>
                                    @endif
                                    <a href="{{ route('orders.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-ink hover:bg-canvas-subtle">
                                        Pesanan Saya
                                    </a>
                                    <a href="{{ route('reviews.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-ink hover:bg-canvas-subtle">
                                        Ulasan Saya
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm text-ink hover:bg-canvas-subtle">
                                        Profil &amp; Alamat
                                    </a>
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-line pt-1">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm font-medium text-danger hover:bg-red-50 cursor-pointer">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex rounded-full px-3 py-1.5 text-xs font-semibold text-ink-muted transition hover:text-ink">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex rounded-full border border-line bg-surface px-3.5 py-1.5 text-xs font-semibold text-ink transition hover:border-obsidian hover:bg-canvas-subtle">
                            Daftar
                        </a>
                    @endauth

                    {{-- Signature Matte Charcoal Cart Pill --}}
                    <a
                        href="{{ route('cart.index') }}"
                        data-cart-target="desktop"
                        class="inline-flex h-9 items-center gap-2 rounded-full bg-obsidian px-3.5 text-xs font-semibold text-[#F5EFE5] transition hover:bg-brand-700"
                        aria-label="Keranjang belanja"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span data-cart-count class="tabular-nums">{{ $cartCount ?? 0 }}</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Cozy Floating Toast Stack (Handles Flash + Live Add-to-Cart Toasts) --}}
    @php
        $initialToasts = [];
        if (session('success')) {
            $initialToasts[] = ['type' => 'success', 'message' => session('success')];
        }
        if (session('error')) {
            $initialToasts[] = ['type' => 'error', 'message' => session('error')];
        }
        if (session('info')) {
            $initialToasts[] = ['type' => 'info', 'message' => session('info')];
        }
    @endphp
    <div
        x-data="freshmartToasts(@js($initialToasts))"
        @freshmart:toast.window="push($event.detail)"
        aria-live="polite"
        class="pointer-events-none fixed top-20 right-4 left-4 z-50 flex flex-col items-center gap-2.5 sm:top-auto sm:bottom-6 sm:left-auto sm:right-6 sm:items-end"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-show="toast.visible"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-3 scale-[0.97]"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-[0.97]"
                @mouseenter="pause(toast.id)"
                @mouseleave="resume(toast.id)"
                :class="toast.type === 'error'
                    ? 'border-danger/30 bg-[#FBF1EF] text-[#7A2218]'
                    : 'border-obsidian-line bg-obsidian text-[#F5EFE5]'"
                class="pointer-events-auto relative w-full max-w-sm overflow-hidden rounded-2xl border px-3.5 py-3 shadow-xl shadow-obsidian/15"
            >
                <div class="flex items-center gap-3">
                    {{-- Thumbnail or Status Icon --}}
                    <template x-if="toast.image">
                        <img :src="toast.image" alt="" class="h-10 w-10 shrink-0 rounded-xl border border-white/10 object-cover bg-white">
                    </template>
                    <template x-if="!toast.image">
                        <span
                            :class="toast.type === 'error' ? 'bg-danger/12 text-danger' : 'bg-white/10 text-lime-fresh'"
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
                        >
                            <template x-if="toast.type === 'error'">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </template>
                            <template x-if="toast.type !== 'error'">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
                            </template>
                        </span>
                    </template>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs sm:text-[13px] font-medium leading-snug" x-text="toast.message"></p>
                        <template x-if="toast.actionUrl">
                            <a
                                :href="toast.actionUrl"
                                class="mt-1 inline-flex items-center gap-1 text-[11px] font-semibold text-lime-fresh transition hover:text-white"
                            >
                                <span x-text="toast.actionLabel || 'View Cart'"></span>
                                <span>&rarr;</span>
                            </a>
                        </template>
                    </div>

                    <button
                        type="button"
                        @click="dismiss(toast.id)"
                        class="shrink-0 rounded-full p-1 opacity-55 transition hover:opacity-100 cursor-pointer"
                        aria-label="Dismiss notification"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>

                {{-- Subtle Auto-Dismiss Progress Bar --}}
                <div
                    :class="toast.type === 'error' ? 'bg-danger/40' : 'bg-lime-fresh/55'"
                    class="toast-progress absolute bottom-0 left-0 h-0.5 w-full origin-left"
                    :style="toast.paused ? 'animation-play-state: paused' : ''"
                ></div>
            </div>
        </template>
    </div>

    {{-- Main Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Floating Mobile Bottom Dock --}}
    <nav class="fixed bottom-4 inset-x-4 z-40 md:hidden" aria-label="Mobile quick navigation">
        <div class="mx-auto max-w-md glass-panel bento-shadow flex items-center justify-around rounded-full border border-line px-3 py-2">
            <a href="{{ route('home') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('home') ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}" aria-label="Home">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </a>
            <a href="{{ route('shop.index') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('shop.*', 'products.*') ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}" aria-label="Shop">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </a>
            <a href="{{ route('cart.index') }}" data-cart-target="mobile" class="relative flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('cart.*') ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}" aria-label="Cart">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <span data-cart-count class="{{ ($cartCount ?? 0) > 0 ? 'flex' : 'hidden' }} absolute top-1 right-1 h-4 min-w-4 items-center justify-center rounded-full bg-brand-600 px-1 text-[9px] font-bold text-white">{{ $cartCount ?? 0 }}</span>
            </a>
            <a href="{{ auth()->check() ? route('orders.index') : route('login') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('orders.*') ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}" aria-label="Orders">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            </a>
            <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ request()->routeIs('profile.*') ? 'bg-obsidian text-[#F5EFE5]' : 'text-ink-muted hover:text-ink' }}" aria-label="Account">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
            </a>
        </div>
    </nav>

    {{-- Editorial Matte Charcoal Footer --}}
    <footer class="mt-14 bg-obsidian text-[#F5EFE5] border-t border-obsidian-line">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5 space-y-4">
                    <x-brand-logo variant="light" />
                    <p class="max-w-sm text-sm leading-relaxed text-[#EAE0D0]/70">
                        Buah segar pilihan yang dipetik dari kebun lokal terpercaya dan diantar langsung ke dapur Anda dalam kondisi dingin beserta ulasan pelanggan yang transparan.
                    </p>
                </div>

                <div class="md:col-span-3">
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-lime-fresh">Jelajahi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#EAE0D0]/75">
                        <li><a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('shop.index') }}" class="transition hover:text-white">Belanja Buah</a></li>
                        <li><a href="{{ route('categories.index') }}" class="transition hover:text-white">Kategori</a></li>
                        <li><a href="{{ route('store-reviews.index') }}" class="transition hover:text-white">Ulasan &amp; Analisis Toko</a></li>
                        <li><a href="{{ route('about') }}" class="transition hover:text-white">Tentang Kami</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h3 class="text-[11px] font-semibold uppercase tracking-[0.16em] text-lime-fresh">Kontak</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#EAE0D0]/75">
                        <li>hello@freshmart.test</li>
                        <li>+62 21 5550 1234</li>
                        <li>Jakarta Selatan, Indonesia</li>
                        <li>Setiap Hari, 07:00 – 21:00 WIB</li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-2 border-t border-obsidian-line pt-6 text-xs text-[#EAE0D0]/55 sm:flex-row">
                <p>&copy; {{ date('Y') }} FreshMart. Hak cipta dilindungi.</p>
                <p>Kualitas Segar &middot; Pengiriman Cepat &middot; Kebun Lokal Terpercaya</p>
            </div>
        </div>
    </footer>
</body>
</html>
