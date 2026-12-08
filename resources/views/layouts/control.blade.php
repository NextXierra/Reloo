<!DOCTYPE html>
<html lang="id" class="bg-[#FAFAFA] text-[#171717]">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ isset($title) && $title ? $title . ' · Reloo' : 'Control Center · Reloo' }}</title>

    <link rel="icon" href="{{ asset('images/brand/reloo-icon.png') }}" type="image/png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#FAFAFA] text-[#171717] min-h-screen flex flex-col font-sans antialiased">

    <header class="bg-[#0F0F10] border-b border-[#232326] text-[#EDEDED] sticky top-0 z-40">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-8 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/brand/reloo-icon.png') }}" alt="Reloo" class="w-7 h-7 rounded-[6px] object-contain shrink-0" />
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="text-[14px] font-medium text-[#EDEDED] truncate">Control Center</span>
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-2 py-0.5 rounded-[6px] bg-[#1E1E21] border border-[#232326] font-mono text-[11px] text-[#85858B]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#16A34A]"></span>
                        <span>Pembayaran &amp; Logistik</span>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" class="h-8 px-3 rounded-[8px] bg-[#1E1E21] border border-[#232326] text-[12px] font-medium text-[#EDEDED] hover:bg-[#27272B] inline-flex items-center gap-1.5 u-transition">
                    <span>Toko</span>
                    <x-unslop-icon name="external_link" size="13" class="text-[#85858B]" />
                </a>
                <a href="{{ url('/admin') }}" target="_blank" class="h-8 px-3 rounded-[8px] bg-[#1E1E21] border border-[#232326] text-[12px] font-medium text-[#EDEDED] hover:bg-[#27272B] inline-flex items-center gap-1.5 u-transition">
                    <span>Admin</span>
                    <x-unslop-icon name="external_link" size="13" class="text-[#85858B]" />
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    @livewireScripts
    @fluxScripts
</body>
</html>
