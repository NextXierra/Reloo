<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Reloo · Marketplace Preloved')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/reloo-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/reloo-icon.png') }}">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F7F4EE] text-[#1F1B16] min-h-screen flex flex-col font-sans antialiased selection:bg-[#1F1B16] selection:text-white">

    <header class="bg-[#F7F4EE] border-b border-[#E6E0D6] sticky top-0 z-40">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-6">

            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center select-none rounded-[6px] py-1 focus-visible:outline-2 focus-visible:outline-[#5B21E6] focus-visible:outline-offset-2">
                    <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain">
                </a>

                <nav class="hidden md:flex items-center gap-6">
                    @php
                        $isHome = request()->routeIs('home');
                        $isCatalog = request()->is('catalog*') || request()->is('product*');
                    @endphp
                    <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 py-1 text-[13px] leading-[20px] u-transition {{ $isHome ? 'font-medium text-[#1F1B16]' : 'font-normal text-[#5E554A] hover:text-[#1F1B16]' }}">
                        <span>Beranda</span>
                        @if($isHome)
                            <span class="w-4 h-[2px] rounded-full bg-[#5B21E6]"></span>
                        @endif
                    </a>
                    <a href="{{ url('/catalog') }}" class="flex flex-col items-center gap-1 py-1 text-[13px] leading-[20px] u-transition {{ $isCatalog ? 'font-medium text-[#1F1B16]' : 'font-normal text-[#5E554A] hover:text-[#1F1B16]' }}">
                        <span>Katalog</span>
                        @if($isCatalog)
                            <span class="w-4 h-[2px] rounded-full bg-[#5B21E6]"></span>
                        @endif
                    </a>
                    <div class="relative group py-2">
                        <button type="button" class="inline-flex items-center gap-1 text-[13px] leading-[20px] font-normal text-[#5E554A] hover:text-[#1F1B16] u-transition focus:outline-none">
                            <span>Kategori</span>
                            <x-unslop-icon name="chevron_down" class="text-[#7B7266] group-hover:text-[#1F1B16] u-transition" />
                        </button>
                        <div class="absolute left-0 top-full pt-1 w-48 hidden group-hover:block group-focus-within:block z-50">
                            <div class="rounded-[12px] bg-[#FDFBF7] border border-[#E6E0D6] p-1.5 shadow-[0_1px_2px_rgba(31,27,22,0.06)]">
                                <a href="{{ url('/catalog?category=sepatu') }}" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">Sepatu</a>
                                <a href="{{ url('/catalog?category=tas') }}" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">Tas</a>
                                <a href="{{ url('/catalog?category=jam-tangan') }}" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">Jam tangan</a>
                                <a href="{{ url('/catalog?category=elektronik') }}" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">Elektronik</a>
                                <a href="{{ url('/catalog?category=pakaian') }}" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">Pakaian</a>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <form action="{{ url('/catalog') }}" method="GET" class="hidden sm:block w-full max-w-[360px]">
                <label for="store-search-input" class="sr-only">Cari produk</label>
                <div class="h-9 bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] pl-3 pr-2 flex items-center gap-2 focus-within:border-[#1F1B16] u-transition">
                    <x-unslop-icon name="search" class="text-[#7B7266]" />
                    <input
                        id="store-search-input"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari produk"
                        class="w-full bg-transparent text-[13px] leading-[16px] text-[#1F1B16] placeholder:text-[#7B7266] focus:outline-none"
                    >
                    <kbd class="u-keycap select-none">/</kbd>
                </div>
            </form>

            <div class="flex items-center gap-3">
                @php
                    $cartCount = 0;
                    if (auth()->check()) {
                        $cartCount = \App\Modules\Cart\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                    } else {
                        $cartCount = \App\Modules\Cart\Models\CartItem::where('session_id', session()->getId())->sum('quantity');
                    }
                @endphp
                <a href="{{ url('/cart') }}" title="Keranjang belanja" class="h-9 px-3 bg-[#FDFBF7] border border-[#E6E0D6] hover:bg-[#EFE9DF] rounded-[8px] inline-flex items-center gap-2 u-transition">
                    <x-unslop-icon name="bag" class="text-[#1F1B16]" />
                    <span class="font-mono text-[12px] font-medium leading-[16px] {{ $cartCount > 0 ? 'text-[#5B21E6]' : 'text-[#7B7266]' }}">{{ $cartCount }}</span>
                </a>

                @auth
                    <div class="relative group py-2">
                        <button type="button" class="h-9 pl-2 pr-3 bg-[#FDFBF7] border border-[#E6E0D6] hover:bg-[#EFE9DF] rounded-[8px] inline-flex items-center gap-2 u-transition focus:outline-none">
                            <span class="w-6 h-6 rounded-[6px] bg-[#EFE9DF] border border-[#E6E0D6] flex items-center justify-center font-mono text-[11px] font-medium text-[#1F1B16] uppercase">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="max-w-[110px] truncate text-[13px] leading-[16px] font-medium text-[#1F1B16]">{{ auth()->user()->name }}</span>
                            <x-unslop-icon name="chevron_down" class="text-[#7B7266]" />
                        </button>
                        <div class="absolute right-0 top-full pt-1 w-48 hidden group-hover:block group-focus-within:block z-50">
                            <div class="rounded-[12px] bg-[#FDFBF7] border border-[#E6E0D6] p-1.5 shadow-[0_1px_2px_rgba(31,27,22,0.06)]">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ url('/admin') }}" class="block px-3 py-2 text-[13px] leading-[20px] font-medium text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">
                                        Studio admin
                                    </a>
                                    <div class="my-1 border-t border-[#E6E0D6]"></div>
                                @endif
                                <a href="{{ url('/profile') }}" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">
                                    Profil & alamat
                                </a>
                                <a href="{{ url('/orders') }}" class="block px-3 py-2 text-[13px] leading-[20px] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] rounded-[8px] u-transition">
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
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="h-9 px-3 rounded-[8px] inline-flex items-center text-[13px] leading-[20px] font-medium text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF] u-transition whitespace-nowrap">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="h-9 px-4 rounded-[8px] inline-flex items-center text-[13px] leading-[20px] font-medium bg-[#1F1B16] text-white hover:bg-[#342E27] u-transition whitespace-nowrap">
                            Daftar
                        </a>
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
        @yield('content')
    </main>

    <footer class="bg-[#FDFBF7] border-t border-[#E6E0D6] mt-auto">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-16 pb-12 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-3">
                    <div class="flex items-center select-none">
                        <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain">
                    </div>
                    <p class="text-[13px] leading-[20px] text-[#5E554A]">
                        Marketplace barang preloved untuk sepatu, tas, jam tangan, elektronik, dan pakaian dengan informasi grade kondisi yang jelas
                    </p>
                    <div class="flex items-center gap-2 text-[12px] leading-[16px]">
                        <span class="text-[#7B7266]">WhatsApp</span>
                        <span class="font-mono font-medium text-[#1F1B16]">+62 812-3456-7890</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <h5 class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Kategori</h5>
                    <ul class="space-y-2 text-[13px] leading-[20px] text-[#5E554A]">
                        <li><a href="{{ url('/catalog?category=sepatu') }}" class="hover:text-[#1F1B16] u-transition">Sepatu</a></li>
                        <li><a href="{{ url('/catalog?category=tas') }}" class="hover:text-[#1F1B16] u-transition">Tas</a></li>
                        <li><a href="{{ url('/catalog?category=jam-tangan') }}" class="hover:text-[#1F1B16] u-transition">Jam tangan</a></li>
                        <li><a href="{{ url('/catalog?category=elektronik') }}" class="hover:text-[#1F1B16] u-transition">Elektronik</a></li>
                        <li><a href="{{ url('/catalog?category=pakaian') }}" class="hover:text-[#1F1B16] u-transition">Pakaian</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h5 class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Layanan</h5>
                    <ul class="space-y-2 text-[13px] leading-[20px] text-[#5E554A]">
                        <li><a href="{{ url('/catalog') }}" class="hover:text-[#1F1B16] u-transition">Katalog belanja</a></li>
                        <li><a href="{{ url('/cart') }}" class="hover:text-[#1F1B16] u-transition">Keranjang belanja</a></li>
                        <li><a href="{{ url('/orders') }}" class="hover:text-[#1F1B16] u-transition">Pelacakan pesanan</a></li>
                        <li><a href="{{ url('/profile') }}" class="hover:text-[#1F1B16] u-transition">Akun dan alamat</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h5 class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Tentang Reloo</h5>
                    <ul class="space-y-2 text-[13px] leading-[20px] text-[#5E554A]">
                        <li><a href="{{ url('/#koleksi-terbaru') }}" class="hover:text-[#1F1B16] u-transition">Koleksi terbaru</a></li>
                        <li><a href="{{ url('/catalog') }}" class="hover:text-[#1F1B16] u-transition">Grade kondisi</a></li>
                        <li><a href="{{ url('/orders') }}" class="hover:text-[#1F1B16] u-transition">Bantuan</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-[#E6E0D6] pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="font-mono text-[12px] leading-[16px] text-[#7B7266]">&copy; {{ date('Y') }} Reloo</p>
                <div class="flex items-center gap-6 text-[12px] leading-[16px] text-[#7B7266]">
                    <a href="{{ url('/catalog') }}" class="hover:text-[#1F1B16] u-transition">Katalog</a>
                    <a href="{{ url('/cart') }}" class="hover:text-[#1F1B16] u-transition">Keranjang</a>
                    <span class="font-mono text-[#7B7266]">IDR</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('keydown', function (event) {
            if (event.key !== '/' || event.metaKey || event.ctrlKey || event.altKey) {
                return;
            }
            const active = document.activeElement;
            const tag = active ? active.tagName : '';
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (active && active.isContentEditable)) {
                return;
            }
            const searchInput = document.getElementById('store-search-input');
            if (searchInput) {
                event.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
