@php
    try {
        $navCategories = \App\Models\Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);
    } catch (\Throwable) {
        $navCategories = collect();
    }
@endphp
<!DOCTYPE html>
<html lang="id" class="bg-[#F7F4EE] text-[#1F1B16]">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ isset($title) && $title ? $title . ' · Reloo' : 'Reloo · Marketplace Preloved Terkurasi' }}</title>

    <link rel="icon" href="{{ asset('images/brand/reloo-icon.png') }}" type="image/png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-[#F7F4EE] text-[#1F1B16] font-sans antialiased">
    {{-- StoreHeader (64px Warm Linen) --}}
    <header
        x-data="{
            mobileOpen: false,
            catOpen: false,
            userOpen: false,
            focusSearch(e) {
                if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
                    e.preventDefault();
                    this.$refs.desktopSearch?.focus();
                }
            }
        }"
        x-on:keydown.window="focusSearch($event)"
        class="sticky top-0 z-40 border-b border-[#E6E0D6] bg-[#F7F4EE]/95 backdrop-blur-sm"
    >
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            {{-- Left: Brand + Primary Nav --}}
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center shrink-0 min-h-[44px]">
                    <img
                        src="{{ asset('images/brand/reloo-horizontal.png') }}"
                        alt="Reloo"
                        class="h-7 w-auto"
                    />
                </a>

                <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
                    <a
                        href="{{ route('home') }}"
                        wire:navigate
                        @class([
                            'u-transition inline-flex items-center px-3 py-2 rounded-[8px] text-[13px] font-medium whitespace-nowrap',
                            'text-[#1F1B16] bg-[#EFE9DF]' => request()->routeIs('home'),
                            'text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF]/60' => ! request()->routeIs('home'),
                        ])
                    >
                        Beranda
                    </a>

                    <a
                        href="{{ route('catalog') }}"
                        wire:navigate
                        @class([
                            'u-transition inline-flex items-center px-3 py-2 rounded-[8px] text-[13px] font-medium whitespace-nowrap',
                            'text-[#1F1B16] bg-[#EFE9DF]' => request()->routeIs('catalog') && ! request()->filled('category'),
                            'text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF]/60' => ! (request()->routeIs('catalog') && ! request()->filled('category')),
                        ])
                    >
                        Katalog
                    </a>

                    <div class="relative" x-on:click.outside="catOpen = false">
                        <button
                            type="button"
                            x-on:click="catOpen = !catOpen"
                            @class([
                                'u-transition inline-flex items-center gap-1.5 px-3 py-2 rounded-[8px] text-[13px] font-medium whitespace-nowrap cursor-pointer',
                                'text-[#1F1B16] bg-[#EFE9DF]' => request()->routeIs('catalog') && request()->filled('category'),
                                'text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF]/60' => ! (request()->routeIs('catalog') && request()->filled('category')),
                            ])
                        >
                            <span>Kategori</span>
                            <x-unslop-icon name="chevron_down" size="14" />
                        </button>

                        <div
                            x-show="catOpen"
                            x-transition.opacity.duration.150ms
                            x-cloak
                            class="absolute left-0 mt-2 w-56 rounded-[12px] border border-[#E6E0D6] bg-[#FDFBF7] p-1.5 shadow-sm z-50"
                        >
                            <a
                                href="{{ route('catalog') }}"
                                wire:navigate
                                x-on:click="catOpen = false"
                                class="u-transition flex items-center justify-between rounded-[8px] px-3 py-2 text-[13px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF]"
                            >
                                <span>Semua kategori</span>
                                <x-unslop-icon name="arrow_right" size="14" class="text-[#7B7266]" />
                            </a>
                            <div class="my-1 border-t border-[#E6E0D6]"></div>
                            @foreach($navCategories as $navCategory)
                                <a
                                    href="{{ route('catalog', ['category' => $navCategory->slug]) }}"
                                    wire:navigate
                                    x-on:click="catOpen = false"
                                    class="u-transition block rounded-[8px] px-3 py-2 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]"
                                >
                                    {{ $navCategory->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </nav>
            </div>

            {{-- Center: Quick Search (Desktop) --}}
            <form action="{{ route('catalog') }}" method="GET" class="hidden lg:flex flex-1 max-w-[360px] items-center">
                <div class="relative w-full">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#7B7266]">
                        <x-unslop-icon name="search" size="15" />
                    </span>
                    <input
                        x-ref="desktopSearch"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari sepatu, jam, tas, elektronik"
                        aria-label="Cari produk"
                        class="u-transition w-full h-10 rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] pl-9 pr-10 text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:border-[#5B21E6] focus:outline-none"
                    />
                    <span class="pointer-events-none absolute inset-y-0 right-2.5 flex items-center">
                        <kbd class="u-keycap">/</kbd>
                    </span>
                </div>
            </form>

            {{-- Right: Cart Badge + Auth Actions --}}
            <div class="flex items-center gap-2 sm:gap-3">
                <livewire:cart-badge />

                @auth
                    <div class="relative hidden sm:block" x-on:click.outside="userOpen = false">
                        <button
                            type="button"
                            x-on:click="userOpen = !userOpen"
                            class="u-transition inline-flex items-center gap-2 min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 py-1.5 text-[13px] font-medium text-[#1F1B16] hover:border-[#D5CEC2] hover:bg-[#EFE9DF]/50 cursor-pointer"
                        >
                            <span class="flex h-6 w-6 items-center justify-center rounded-[6px] bg-[#EFE9DF] font-mono text-[11px] font-medium text-[#1F1B16]">
                                {{ auth()->user()->initials() }}
                            </span>
                            <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <x-unslop-icon name="chevron_down" size="14" class="text-[#7B7266]" />
                        </button>

                        <div
                            x-show="userOpen"
                            x-transition.opacity.duration.150ms
                            x-cloak
                            class="absolute right-0 mt-2 w-56 rounded-[12px] border border-[#E6E0D6] bg-[#FDFBF7] p-1.5 shadow-sm z-50"
                        >
                            <div class="px-3 py-2 border-b border-[#E6E0D6] mb-1">
                                <p class="truncate text-[13px] font-medium text-[#1F1B16]">{{ auth()->user()->name }}</p>
                                <p class="truncate text-[12px] text-[#7B7266]">{{ auth()->user()->email }}</p>
                            </div>

                            <a href="{{ route('dashboard') }}" wire:navigate x-on:click="userOpen = false" class="u-transition flex items-center gap-2.5 rounded-[8px] px-3 py-2 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">
                                <x-unslop-icon name="home" size="15" />
                                <span>Ringkasan akun</span>
                            </a>

                            <a href="{{ route('orders.index') }}" wire:navigate x-on:click="userOpen = false" class="u-transition flex items-center gap-2.5 rounded-[8px] px-3 py-2 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">
                                <x-unslop-icon name="clipboard" size="15" />
                                <span>Pesanan Saya</span>
                            </a>

                            <a href="{{ route('settings.addresses') }}" wire:navigate x-on:click="userOpen = false" class="u-transition flex items-center gap-2.5 rounded-[8px] px-3 py-2 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">
                                <x-unslop-icon name="map" size="15" />
                                <span>Alamat</span>
                            </a>

                            <a href="{{ route('settings.profile') }}" wire:navigate x-on:click="userOpen = false" class="u-transition flex items-center gap-2.5 rounded-[8px] px-3 py-2 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">
                                <x-unslop-icon name="user" size="15" />
                                <span>Pengaturan Akun</span>
                            </a>

                            @if(auth()->user()->hasRole('admin'))
                                <div class="my-1 border-t border-[#E6E0D6]"></div>
                                <a href="{{ url('/admin') }}" class="u-transition flex items-center gap-2.5 rounded-[8px] px-3 py-2 text-[13px] font-medium text-[#5B21E6] hover:bg-[#EFEAFE]">
                                    <x-unslop-icon name="external_link" size="15" />
                                    <span>Panel Admin</span>
                                </a>
                            @endif

                            <div class="my-1 border-t border-[#E6E0D6]"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="u-transition flex w-full items-center gap-2.5 rounded-[8px] px-3 py-2 text-[13px] text-[#B91C1C] hover:bg-[#FDF0F0] cursor-pointer">
                                    <x-unslop-icon name="logout" size="15" />
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="hidden sm:flex items-center gap-2">
                        <a href="{{ route('login') }}" wire:navigate class="u-btn u-btn-warm-ghost min-h-[44px] px-3.5">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" wire:navigate class="u-btn u-btn-warm-primary min-h-[44px] px-4">
                            Daftar
                        </a>
                    </div>
                @endauth

                {{-- Mobile Hamburger --}}
                <button
                    type="button"
                    x-on:click="mobileOpen = !mobileOpen"
                    aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] text-[#1F1B16] cursor-pointer"
                >
                    <x-unslop-icon name="menu" size="18" />
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div
            x-show="mobileOpen"
            x-transition.opacity.duration.150ms
            x-cloak
            class="md:hidden border-t border-[#E6E0D6] bg-[#FDFBF7] px-4 py-4 space-y-4"
        >
            <form action="{{ route('catalog') }}" method="GET">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#7B7266]">
                        <x-unslop-icon name="search" size="15" />
                    </span>
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari produk preloved"
                        class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] pl-9 pr-3 text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:border-[#5B21E6] focus:outline-none"
                    />
                </div>
            </form>

            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[8px] px-3 text-[14px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF]">Beranda</a>
                <a href="{{ route('catalog') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[8px] px-3 text-[14px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF]">Katalog</a>
                <div class="pt-1 pb-2 px-3">
                    <p class="text-[12px] font-medium text-[#7B7266] mb-1.5">Kategori</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($navCategories as $navCategory)
                            <a
                                href="{{ route('catalog', ['category' => $navCategory->slug]) }}"
                                wire:navigate
                                x-on:click="mobileOpen = false"
                                class="inline-flex items-center rounded-[6px] border border-[#E6E0D6] bg-[#F7F4EE] px-2.5 py-1 text-[12px] text-[#5E554A]"
                            >
                                {{ $navCategory->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </nav>

            <div class="border-t border-[#E6E0D6] pt-3">
                @auth
                    <div class="flex flex-col gap-1">
                        <a href="{{ route('dashboard') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[44px] items-center gap-2 rounded-[8px] px-3 text-[14px] text-[#1F1B16] hover:bg-[#EFE9DF]">
                            <x-unslop-icon name="home" size="16" />
                            <span>Ringkasan akun</span>
                        </a>
                        <a href="{{ route('orders.index') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[44px] items-center gap-2 rounded-[8px] px-3 text-[14px] text-[#1F1B16] hover:bg-[#EFE9DF]">
                            <x-unslop-icon name="clipboard" size="16" />
                            <span>Pesanan Saya</span>
                        </a>
                        <a href="{{ route('settings.addresses') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[44px] items-center gap-2 rounded-[8px] px-3 text-[14px] text-[#1F1B16] hover:bg-[#EFE9DF]">
                            <x-unslop-icon name="map" size="16" />
                            <span>Alamat</span>
                        </a>
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ url('/admin') }}" class="flex min-h-[44px] items-center gap-2 rounded-[8px] px-3 text-[14px] font-medium text-[#5B21E6] hover:bg-[#EFEAFE]">
                                <x-unslop-icon name="external_link" size="16" />
                                <span>Panel Admin</span>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full min-h-[44px] items-center gap-2 rounded-[8px] px-3 text-[14px] text-[#B91C1C] hover:bg-[#FDF0F0] cursor-pointer">
                                <x-unslop-icon name="logout" size="16" />
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" wire:navigate class="u-btn u-btn-warm-secondary min-h-[44px]">Masuk</a>
                        <a href="{{ route('register') }}" wire:navigate class="u-btn u-btn-warm-primary min-h-[44px]">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- StoreFooter (4-column #FDFBF7) --}}
    <footer class="mt-16 border-t border-[#E6E0D6] bg-[#FDFBF7]">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Column 1: Brand --}}
                <div class="space-y-3">
                    <a href="{{ route('home') }}" wire:navigate class="inline-block">
                        <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto" />
                    </a>
                    <p class="text-[13px] leading-relaxed text-[#5E554A]">
                        Marketplace barang preloved terkurasi dengan penilaian kondisi transparan dan alur belanja yang ringkas
                    </p>
                </div>

                {{-- Column 2: Belanja --}}
                <div class="space-y-3">
                    <h3 class="text-[13px] font-medium text-[#1F1B16]">Belanja</h3>
                    <ul class="space-y-2 text-[13px] text-[#5E554A]">
                        <li><a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a></li>
                        <li><a href="{{ route('catalog') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Semua produk</a></li>
                        @foreach($navCategories->take(3) as $footerCategory)
                            <li>
                                <a href="{{ route('catalog', ['category' => $footerCategory->slug]) }}" wire:navigate class="u-transition hover:text-[#1F1B16]">
                                    {{ $footerCategory->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Column 3: Layanan Pelanggan --}}
                <div class="space-y-3">
                    <h3 class="text-[13px] font-medium text-[#1F1B16]">Akun dan pesanan</h3>
                    <ul class="space-y-2 text-[13px] text-[#5E554A]">
                        <li><a href="{{ route('cart') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Keranjang belanja</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Pesanan saya</a></li>
                            <li><a href="{{ route('settings.addresses') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Buku alamat</a></li>
                            <li><a href="{{ route('settings.profile') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Pengaturan akun</a></li>
                        @else
                            <li><a href="{{ route('login') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Masuk ke akun</a></li>
                            <li><a href="{{ route('register') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Buat akun baru</a></li>
                        @endauth
                    </ul>
                </div>

                {{-- Column 4: Standar Grade Seal --}}
                <div class="space-y-3">
                    <h3 class="text-[13px] font-medium text-[#1F1B16]">Standar Grade Seal</h3>
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <x-grade-seal condition="new" />
                            <span class="text-[12px] text-[#7B7266]">Baru lengkap</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-grade-seal condition="like_new" />
                            <span class="text-[12px] text-[#7B7266]">Seperti baru</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-grade-seal condition="good" />
                            <span class="text-[12px] text-[#7B7266]">Patina wajar</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-[#E6E0D6] pt-6 text-[12px] text-[#7B7266] sm:flex-row sm:items-center sm:justify-between">
                <p>Reloo — Kurasi preloved terpercaya Indonesia</p>
                <p class="font-mono">IDR · Jakarta, Indonesia</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    @fluxScripts
</body>
</html>
