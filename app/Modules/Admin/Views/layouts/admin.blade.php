<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin studio') · Reloo</title>

    <link rel="icon" type="image/png" href="{{ asset('images/brand/reloo-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/reloo-icon.png') }}">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#FAFAFA] text-[#171717] min-h-screen flex font-sans antialiased">

    <aside class="w-64 bg-[#0F0F10] text-[#85858B] flex flex-col shrink-0 min-h-screen border-r border-[#232326]">
        <div class="h-16 flex items-center px-5 gap-3 border-b border-[#232326]">
            <img src="{{ asset('images/brand/reloo-icon.png') }}" alt="Reloo" class="w-7 h-7 object-contain rounded-[6px]">
            <div class="min-w-0">
                <img src="{{ asset('images/brand/reloo-horizontal-white.png') }}" alt="Reloo" class="h-4 w-auto object-contain">
                <span class="text-[11px] leading-[14px] text-[#85858B] block mt-0.5">Admin studio</span>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1">
            @php
                $isDashboard = request()->is('admin');
                $isCategories = request()->is('admin/categories*');
                $isProducts = request()->is('admin/products*');
                $isOrders = request()->is('admin/orders*');
            @endphp

            <a href="{{ url('/admin') }}" class="relative h-9 px-3 rounded-[8px] flex items-center gap-3 text-[13px] leading-[20px] u-transition {{ $isDashboard ? 'bg-[#1E1E21] border border-[#232326] text-[#EDEDED] font-medium' : 'border border-transparent text-[#85858B] hover:text-[#EDEDED] hover:bg-[#1E1E21]/60' }}">
                @if($isDashboard)
                    <span class="absolute left-0 top-2 w-[3px] h-5 rounded-[2px] bg-[#5B21E6]"></span>
                @endif
                <x-unslop-icon name="home" class="{{ $isDashboard ? 'text-[#EDEDED]' : 'text-[#85858B]' }}" />
                <span>Dashboard</span>
            </a>

            <div class="pt-6 pb-2 px-3 text-[12px] font-medium leading-[16px] text-[#85858B]">
                Katalog
            </div>

            <a href="{{ url('/admin/categories') }}" class="relative h-9 px-3 rounded-[8px] flex items-center gap-3 text-[13px] leading-[20px] u-transition {{ $isCategories ? 'bg-[#1E1E21] border border-[#232326] text-[#EDEDED] font-medium' : 'border border-transparent text-[#85858B] hover:text-[#EDEDED] hover:bg-[#1E1E21]/60' }}">
                @if($isCategories)
                    <span class="absolute left-0 top-2 w-[3px] h-5 rounded-[2px] bg-[#5B21E6]"></span>
                @endif
                <x-unslop-icon name="tag" class="{{ $isCategories ? 'text-[#EDEDED]' : 'text-[#85858B]' }}" />
                <span>Kategori produk</span>
            </a>

            <a href="{{ url('/admin/products') }}" class="relative h-9 px-3 rounded-[8px] flex items-center gap-3 text-[13px] leading-[20px] u-transition {{ $isProducts ? 'bg-[#1E1E21] border border-[#232326] text-[#EDEDED] font-medium' : 'border border-transparent text-[#85858B] hover:text-[#EDEDED] hover:bg-[#1E1E21]/60' }}">
                @if($isProducts)
                    <span class="absolute left-0 top-2 w-[3px] h-5 rounded-[2px] bg-[#5B21E6]"></span>
                @endif
                <x-unslop-icon name="cube" class="{{ $isProducts ? 'text-[#EDEDED]' : 'text-[#85858B]' }}" />
                <span>Produk</span>
            </a>

            <div class="pt-6 pb-2 px-3 text-[12px] font-medium leading-[16px] text-[#85858B]">
                Pesanan
            </div>

            <a href="{{ url('/admin/orders') }}" class="relative h-9 px-3 rounded-[8px] flex items-center gap-3 text-[13px] leading-[20px] u-transition {{ $isOrders ? 'bg-[#1E1E21] border border-[#232326] text-[#EDEDED] font-medium' : 'border border-transparent text-[#85858B] hover:text-[#EDEDED] hover:bg-[#1E1E21]/60' }}">
                @if($isOrders)
                    <span class="absolute left-0 top-2 w-[3px] h-5 rounded-[2px] bg-[#5B21E6]"></span>
                @endif
                <x-unslop-icon name="clipboard" class="{{ $isOrders ? 'text-[#EDEDED]' : 'text-[#85858B]' }}" />
                <span>Pesanan & resi</span>
            </a>
        </nav>

        <div class="p-3 border-t border-[#232326] space-y-3">
            <a href="{{ url('/') }}" target="_blank" class="h-9 px-3 rounded-[8px] bg-[#1E1E21] border border-[#232326] hover:bg-[#27272A] text-[13px] leading-[20px] text-[#EDEDED] flex items-center justify-between u-transition">
                <span>Lihat toko publik</span>
                <x-unslop-icon name="external_link" class="text-[#85858B]" />
            </a>
            <div class="flex items-center justify-between px-2 py-1">
                <span class="truncate max-w-[140px] text-[12px] leading-[16px] font-medium text-[#EDEDED]">{{ auth()->user()->name ?? 'Admin Reloo' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[12px] leading-[16px] text-[#85858B] hover:text-[#EDEDED] u-transition cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="h-16 bg-[#FFFFFF] border-b border-[#E5E5E7] px-8 flex items-center justify-between gap-4 shrink-0">
            <h1 class="font-sans text-[18px] font-medium leading-[24px] tracking-[-0.01em] text-[#171717]">
                @hasSection('topbar_title')
                    @yield('topbar_title')
                @else
                    @yield('title', 'Admin studio')
                @endif
            </h1>
            <div class="flex items-center gap-3">
                @yield('topbar_actions')
            </div>
        </header>

        <main class="p-8 flex-1">
            @if(session('success'))
                <div class="px-4 py-3 mb-6 text-[13px] leading-[20px] text-[#15803D] rounded-[8px] bg-[#ECFDF3] border border-[#BBF7D0] flex items-center justify-between gap-3">
                    <span class="font-medium">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-[#15803D] hover:text-[#171717] u-transition cursor-pointer">
                        <x-unslop-icon name="x" />
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="px-4 py-3 mb-6 text-[13px] leading-[20px] text-[#DC2626] rounded-[8px] bg-[#FEF2F2] border border-[#FECACA] flex items-center justify-between gap-3">
                    <span class="font-medium">{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi" class="text-[#DC2626] hover:text-[#171717] u-transition cursor-pointer">
                        <x-unslop-icon name="x" />
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="px-4 py-3 mb-6 text-[13px] leading-[20px] text-[#DC2626] rounded-[8px] bg-[#FEF2F2] border border-[#FECACA]">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
