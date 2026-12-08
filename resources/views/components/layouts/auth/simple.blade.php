<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-[#F7F4EE] text-[#1F1B16]">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $title ?? 'Reloo · Akun' }}</title>

        <link rel="icon" href="{{ asset('images/brand/reloo-icon.png') }}" type="image/png" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500;600&family=Instrument+Sans:wght@400;500;600&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F7F4EE] text-[#1F1B16] font-sans antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 px-4 py-10 sm:px-6">
            <div class="w-full max-w-[420px] space-y-6">
                <a href="{{ route('home') }}" class="flex justify-center" wire:navigate>
                    <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-7 w-auto" />
                </a>

                <div class="u-card-warm p-7 sm:p-8">
                    {{ $slot }}
                </div>

                <p class="text-center text-[12px] text-[#7B7266]">
                    <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">
                        Kembali ke beranda Reloo
                    </a>
                </p>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
