@props([
    'title' => 'Admin Dashboard',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — FreshMart Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-canvas text-ink">
    <div class="flex min-h-screen lg:p-4 lg:gap-4">
        {{-- Sidebar Overlay (Mobile) --}}
        <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-obsidian/50 backdrop-blur-xs lg:hidden"></div>

        {{-- Editorial Matte Charcoal Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed top-4 inset-y-0 left-0 z-40 flex w-68 flex-col bg-obsidian text-[#F5EFE5] border-r border-obsidian-line lg:border transition-transform duration-200 lg:sticky h-[96dvh]! lg:translate-x-0 lg:rounded-3xl">
            <div class="flex h-18 items-center justify-between border-b border-obsidian-line px-6">
                <a href="{{ route('admin.dashboard') }}">
                    <x-brand-logo variant="light" />
                </a>
                <button type="button" @click="sidebarOpen = false"
                    class="text-white/70 hover:text-white lg:hidden cursor-pointer" aria-label="Close sidebar">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 px-3.5 py-5 text-sm font-medium" aria-label="Admin navigation">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-full px-4 py-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-lime-fresh text-obsidian font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.9">
                        <rect width="7" height="9" x="3" y="3" rx="1" />
                        <rect width="7" height="5" x="14" y="3" rx="1" />
                        <rect width="7" height="9" x="14" y="12" rx="1" />
                        <rect width="7" height="5" x="3" y="16" rx="1" />
                    </svg>
                    Dashboard
                </a>

                <div class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-widest text-white/40">
                    Store Management
                </div>
                <a href="{{ route('admin.products.index') }}"
                    class="flex items-center gap-3 rounded-full px-4 py-2.5 transition {{ request()->routeIs('admin.products.*') ? 'bg-lime-fresh text-obsidian font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.9">
                        <path d="m7.5 4.27 9 5.15" />
                        <path
                            d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                    Products
                </a>
                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 rounded-full px-4 py-2.5 transition {{ request()->routeIs('admin.categories.*') ? 'bg-lime-fresh text-obsidian font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.9">
                        <path
                            d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z" />
                    </svg>
                    Categories
                </a>
                <a href="{{ route('admin.orders.index') }}"
                    class="flex items-center gap-3 rounded-full px-4 py-2.5 transition {{ request()->routeIs('admin.orders.*') ? 'bg-lime-fresh text-obsidian font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.9">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
                        <path d="M3 6h18" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                    </svg>
                    Orders
                </a>
                <a href="{{ route('admin.customers.index') }}"
                    class="flex items-center gap-3 rounded-full px-4 py-2.5 transition {{ request()->routeIs('admin.customers.*') ? 'bg-lime-fresh text-obsidian font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.9">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                    Customers
                </a>
                <a href="{{ route('admin.reviews.index') }}"
                    class="flex items-center gap-3 rounded-full px-4 py-2.5 transition {{ request()->routeIs('admin.reviews.*') ? 'bg-lime-fresh text-obsidian font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.9">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                    Reviews
                </a>

                <div class="px-4 pt-5 pb-1 text-[10px] font-semibold uppercase tracking-widest text-white/40">
                    Research Extension
                </div>
                <a href="{{ route('admin.sentiment.index') }}"
                    class="flex items-center justify-between rounded-full px-4 py-2.5 transition {{ request()->routeIs('admin.sentiment.*') ? 'bg-lime-fresh text-obsidian font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.9">
                            <path d="M3 3v18h18" />
                            <path d="m19 9-5 5-4-4-3 3" />
                        </svg>
                        AI Sentiment
                    </span>
                    <span
                        class="rounded-full {{ request()->routeIs('admin.sentiment.*') ? 'bg-obsidian/15 text-obsidian' : 'bg-lime-fresh/20 text-lime-fresh' }} px-2 py-0.5 text-[10px] font-bold">ML</span>
                </a>
            </nav>

            <div class="border-t border-white/10 p-4 space-y-2">
                <a href="{{ route('home') }}"
                    class="flex items-center justify-center rounded-full border border-white/15 px-4 py-2 text-xs font-semibold text-white/90 transition hover:bg-white hover:text-obsidian">
                    View Storefront
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-full px-4 py-2 text-xs font-medium text-white/65 transition hover:bg-white/10 hover:text-white cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex flex-1 flex-col min-w-0">
            <header class=" z-20 px-4 pt-3 lg:px-2 lg:pt-0">
                <div
                    class="flex h-16 items-center justify-between gap-4 rounded-2xl border border-line bg-surface/92 backdrop-blur-md px-5">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface text-ink lg:hidden cursor-pointer"
                            aria-label="Open menu">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <h1 class="text-base font-semibold tracking-tight text-ink sm:text-lg">{{ $title }}
                        </h1>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <x-badge variant="brand">Administrator</x-badge>
                        <div
                            class="flex items-center gap-2 rounded-full border border-line bg-canvas/60 py-1 pl-1 pr-3">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-obsidian text-xs font-semibold text-[#F5EFE5]">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span
                                class="hidden sm:inline text-xs font-semibold text-ink">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:px-2 lg:py-6">
                @if (session('success'))
                    <x-alert type="success" :message="session('success')" class="mb-6" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" class="mb-6" />
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>
