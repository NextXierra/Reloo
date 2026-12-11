@php
    try {
        $navCategories = \App\Models\Category::query()
            ->orderBy('id')
            ->get(['id', 'name', 'slug']);
    } catch (\Throwable) {
        $navCategories = collect();
    }
    $profileUrl = \Illuminate\Support\Facades\Route::has('profile') ? route('profile') : route('settings.profile');
    $resolvedTitle = isset($title) && $title ? $title . ' · Reloo' : 'Reloo · Marketplace Preloved';
    $resolvedDescription = $metaDescription ?? 'Reloo adalah marketplace barang preloved terkurasi untuk sepatu, tas, jam tangan, elektronik, dan pakaian dengan informasi grade kondisi yang jelas.';
    $resolvedOgImage = $metaImage ?? asset('images/unslop_hero_scene.png');
@endphp
<!DOCTYPE html>
<html lang="id" class="bg-[#F7F4EE] text-[#1F1B16]">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}" />
    <link rel="canonical" href="{{ url()->current() }}" />

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Reloo" />
    <meta property="og:title" content="{{ $resolvedTitle }}" />
    <meta property="og:description" content="{{ $resolvedDescription }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ $resolvedOgImage }}" />
    <meta name="twitter:card" content="summary_large_image" />

    <link rel="icon" href="{{ asset('images/brand/reloo-icon.png') }}" type="image/png" />
    <link rel="apple-touch-icon" href="{{ asset('images/brand/reloo-icon.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#F7F4EE] text-[#1F1B16] min-h-screen flex flex-col font-sans antialiased selection:bg-[#1F1B16] selection:text-white">

    <header
        x-data="{
            mobileOpen: false,
            catOpen: false,
            userOpen: false,
            focusSearch(e) {
                if (e.key !== '/' || e.metaKey || e.ctrlKey || e.altKey) return;
                const active = document.activeElement;
                const tag = active ? active.tagName : '';
                if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (active && active.isContentEditable)) return;
                e.preventDefault();
                e.stopPropagation();
                requestAnimationFrame(() => {
                    this.$refs.desktopSearch?.focus();
                    this.$refs.desktopSearch?.select();
                });
            }
        }"
        x-on:keydown.window="focusSearch($event)"
        x-on:keydown.escape.window="catOpen = false; userOpen = false; mobileOpen = false"
        class="bg-[#F7F4EE] border-b border-[#E6E0D6] sticky top-0 z-50"
    >
        <div class="max-w-[1280px] mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-6">

            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center select-none rounded-[6px] py-1 focus-visible:outline-2 focus-visible:outline-[#5B21E6] focus-visible:outline-offset-2">
                    <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain" />
                </a>

                <nav class="hidden md:flex items-center gap-6" aria-label="Navigasi utama">
                    @php
                        $isHome = request()->routeIs('home');
                        $isCatalog = request()->routeIs('catalog') || request()->routeIs('products.show');
                    @endphp
                    <a
                        href="{{ route('home') }}"
                        wire:navigate
                        class="flex flex-col items-center gap-1 py-1 text-[13px] leading-[20px] u-transition {{ $isHome ? 'font-medium text-[#1F1B16]' : 'font-normal text-[#5E554A] hover:text-[#1F1B16]' }}"
                    >
                        <span>Beranda</span>
                        @if($isHome)
                            <span class="w-4 h-[2px] rounded-full bg-[#5B21E6]"></span>
                        @endif
                    </a>

                    <a
                        href="{{ route('catalog') }}"
                        wire:navigate
                        class="flex flex-col items-center gap-1 py-1 text-[13px] leading-[20px] u-transition {{ $isCatalog ? 'font-medium text-[#1F1B16]' : 'font-normal text-[#5E554A] hover:text-[#1F1B16]' }}"
                    >
                        <span>Katalog</span>
                        @if($isCatalog)
                            <span class="w-4 h-[2px] rounded-full bg-[#5B21E6]"></span>
                        @endif
                    </a>

                    <div class="relative py-2" x-on:mouseenter="catOpen = true" x-on:mouseleave="catOpen = false" x-on:click.outside="catOpen = false">
                        <button
                            type="button"
                            x-on:click="catOpen = !catOpen"
                            class="inline-flex items-center gap-1 text-[13px] leading-[20px] font-normal text-[#5E554A] hover:text-[#1F1B16] u-transition focus:outline-none cursor-pointer"
                        >
                            <span>Kategori</span>
                            <x-unslop-icon name="chevron_down" size="14" class="text-[#7B7266]" />
                        </button>
                        <div
                            x-show="catOpen"
                            x-transition.opacity.duration.150ms
                            x-cloak
                            class="absolute left-0 top-full pt-1 w-48 z-50"
                        >
                            <div class="rounded-[12px] bg-[#FDFBF7] border border-[#E6E0D6] p-1.5 shadow-[0_1px_2px_rgba(31,27,22,0.06)]">
                                @foreach($navCategories as $navCategory)
                                    <a
                                        href="{{ route('catalog', ['category' => $navCategory->slug]) }}"
                                        wire:navigate
                                        x-on:click="catOpen = false"
                                        class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition"
                                    >
                                        {{ $navCategory->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <form action="{{ route('catalog') }}" method="GET" class="hidden sm:block w-full max-w-[360px]">
                <label for="store-search-input" class="sr-only">Cari produk</label>
                <div class="h-9 bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] pl-3 pr-2 flex items-center gap-2 focus-within:border-[#1F1B16] u-transition">
                    <x-unslop-icon name="search" size="15" class="text-[#7B7266]" />
                    <input
                        id="store-search-input"
                        x-ref="desktopSearch"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari produk"
                        class="w-full bg-transparent text-[13px] leading-[16px] text-[#1F1B16] placeholder:text-[#7B7266] focus:outline-none"
                    />
                    <kbd class="u-keycap select-none">/</kbd>
                </div>
            </form>

            <div class="flex items-center gap-3">
                <livewire:cart-badge />

                @auth
                    <div class="relative hidden sm:block py-2" x-on:mouseenter="userOpen = true" x-on:mouseleave="userOpen = false" x-on:click.outside="userOpen = false">
                        <button
                            type="button"
                            x-on:click="userOpen = !userOpen"
                            class="h-9 pl-2 pr-3 bg-[#FDFBF7] border border-[#E6E0D6] hover:bg-[#EFE9DF] rounded-[8px] inline-flex items-center gap-2 u-transition focus:outline-none cursor-pointer"
                        >
                            <span class="w-6 h-6 rounded-[6px] bg-[#EFE9DF] border border-[#E6E0D6] flex items-center justify-center font-mono text-[11px] font-medium text-[#1F1B16] uppercase">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[110px] truncate text-[13px] leading-[16px] font-medium text-[#1F1B16]">{{ auth()->user()->name }}</span>
                            <x-unslop-icon name="chevron_down" size="14" class="text-[#7B7266]" />
                        </button>
                        <div
                            x-show="userOpen"
                            x-transition.opacity.duration.150ms
                            x-cloak
                            class="absolute right-0 top-full pt-1 w-48 z-50"
                        >
                            <div class="rounded-[12px] bg-[#FDFBF7] border border-[#E6E0D6] p-1.5 shadow-[0_1px_2px_rgba(31,27,22,0.06)]">
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ url('/admin') }}" class="block px-3 py-2 text-[13px] leading-[20px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">
                                        Studio admin
                                    </a>
                                    <div class="my-1 border-t border-[#E6E0D6]"></div>
                                @endif
                                <a href="{{ $profileUrl }}" wire:navigate x-on:click="userOpen = false" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">
                                    Profil & alamat
                                </a>
                                <a href="{{ route('orders.index') }}" wire:navigate x-on:click="userOpen = false" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">
                                    Riwayat pesanan
                                </a>
                                <div class="my-1 border-t border-[#E6E0D6]"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-[13px] leading-[20px] text-[#B91C1C] hover:bg-[#FDF0F0] rounded-[8px] u-transition cursor-pointer">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="hidden sm:flex items-center gap-2">
                        <a href="{{ route('login') }}" wire:navigate class="h-9 px-3 rounded-[8px] inline-flex items-center text-[13px] leading-[20px] font-medium text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] u-transition whitespace-nowrap">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" wire:navigate class="h-9 px-4 rounded-[8px] inline-flex items-center text-[13px] leading-[20px] font-medium bg-[#1F1B16] text-white hover:bg-[#342E27] u-transition whitespace-nowrap">
                            Daftar
                        </a>
                    </div>
                @endauth

                <button
                    type="button"
                    x-on:click="mobileOpen = !mobileOpen"
                    aria-label="Buka menu navigasi"
                    class="md:hidden h-9 w-9 inline-flex items-center justify-center rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] text-[#1F1B16] cursor-pointer"
                >
                    <x-unslop-icon name="menu" size="16" />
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
                <div class="h-9 bg-[#F7F4EE] border border-[#E6E0D6] rounded-[8px] px-3 flex items-center gap-2">
                    <x-unslop-icon name="search" size="15" class="text-[#7B7266]" />
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari produk"
                        class="w-full bg-transparent text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:outline-none"
                    />
                </div>
            </form>

            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-[8px] px-3 text-[13px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF]">Beranda</a>
                <a href="{{ route('catalog') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-[8px] px-3 text-[13px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF]">Katalog</a>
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
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ url('/admin') }}" class="flex min-h-[40px] items-center rounded-[8px] px-3 text-[13px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF]">Studio admin</a>
                        @endif
                        <a href="{{ $profileUrl }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-[8px] px-3 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">Profil & alamat</a>
                        <a href="{{ route('orders.index') }}" wire:navigate x-on:click="mobileOpen = false" class="flex min-h-[40px] items-center rounded-[8px] px-3 text-[13px] text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16]">Riwayat pesanan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full min-h-[40px] items-center rounded-[8px] px-3 text-[13px] text-[#B91C1C] hover:bg-[#FDF0F0] cursor-pointer">Keluar</button>
                        </form>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" wire:navigate class="u-btn u-btn-warm-secondary h-9">Masuk</a>
                        <a href="{{ route('register') }}" wire:navigate class="u-btn u-btn-warm-primary h-9">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    @if(session('error') || session('success'))
        <div class="max-w-[1280px] mx-auto px-4 sm:px-8 mt-4 w-full space-y-2">
            @if(session('success'))
                <div class="px-4 py-3 text-[13px] leading-[20px] text-[#15803D] rounded-[8px] bg-[#ECF7F0] border border-[#CFE5D5] flex items-center justify-between gap-3">
                    <span class="font-medium">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-[#15803D] hover:text-[#1F1B16] u-transition cursor-pointer">
                        <x-unslop-icon name="x" />
                    </button>
                </div>
            @endif
            @if(session('error'))
                <div class="px-4 py-3 text-[13px] leading-[20px] text-[#B91C1C] rounded-[8px] bg-[#FDF0F0] border border-[#EACACA] flex items-center justify-between gap-3">
                    <span class="font-medium">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-[#B91C1C] hover:text-[#1F1B16] u-transition cursor-pointer">
                        <x-unslop-icon name="x" />
                    </button>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="bg-[#FDFBF7] border-t border-[#E6E0D6] mt-auto">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-16 pb-12 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-3">
                    <div class="flex items-center select-none">
                        <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain" />
                    </div>
                    <p class="text-[13px] leading-[20px] text-[#5E554A]">
                        Marketplace barang preloved untuk sepatu, tas, jam tangan, elektronik, dan pakaian dengan informasi grade kondisi yang jelas
                    </p>
                    @if(config('services.support.whatsapp'))
                        <div class="flex items-center gap-2 text-[12px] leading-[16px]">
                            <span class="text-[#7B7266]">WhatsApp</span>
                            <span class="font-mono font-medium text-[#1F1B16]">{{ config('services.support.whatsapp') }}</span>
                        </div>
                    @endif
                </div>

                <div class="space-y-3">
                    <h4 class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Kategori</h4>
                    <ul class="space-y-2 text-[13px] leading-[20px] text-[#5E554A]">
                        @foreach($navCategories as $footerCategory)
                            <li>
                                <a href="{{ route('catalog', ['category' => $footerCategory->slug]) }}" wire:navigate class="hover:text-[#1F1B16] u-transition">
                                    {{ $footerCategory->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Layanan</h4>
                    <ul class="space-y-2 text-[13px] leading-[20px] text-[#5E554A]">
                        <li><a href="{{ route('catalog') }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Katalog belanja</a></li>
                        <li><a href="{{ route('cart') }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Keranjang belanja</a></li>
                        <li><a href="{{ route('orders.index') }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Pelacakan pesanan</a></li>
                        <li><a href="{{ $profileUrl }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Akun dan alamat</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h4 class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Tentang Reloo</h4>
                    <ul class="space-y-2 text-[13px] leading-[20px] text-[#5E554A]">
                        <li><a href="{{ url('/#koleksi-terbaru') }}" class="hover:text-[#1F1B16] u-transition">Koleksi terbaru</a></li>
                        <li><a href="{{ route('catalog') }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Grade kondisi</a></li>
                        <li><a href="{{ route('orders.index') }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Bantuan</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-[#E6E0D6] pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="font-mono text-[12px] leading-[16px] text-[#7B7266]">&copy; {{ date('Y') }} Reloo</p>
                <div class="flex items-center gap-6 text-[12px] leading-[16px] text-[#7B7266]">
                    <a href="{{ route('catalog') }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Katalog</a>
                    <a href="{{ route('cart') }}" wire:navigate class="hover:text-[#1F1B16] u-transition">Keranjang</a>
                    <span class="font-mono text-[#7B7266]">IDR</span>
                </div>
            </div>
        </div>
    </footer>

    @livewireScripts
    @fluxScripts
</body>
</html>
