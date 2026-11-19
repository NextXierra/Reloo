@extends('layouts.store')

@section('title', 'Masuk ke Reloo · Reloo')

@section('content')
<div class="max-w-[448px] mx-auto px-4 sm:px-0 pt-16 pb-24">
    <div class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-8 flex flex-col gap-6">

        <div class="flex flex-col items-center gap-2 text-center">
            <div class="pb-2 select-none">
                <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain">
            </div>
            <h1 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
                Masuk ke Reloo
            </h1>
            <p class="text-[13px] leading-[20px] text-[#7B7266]">
                Akses riwayat pesanan, keranjang, dan buku alamat Anda
            </p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
            @csrf

            <div>
                <label for="email" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                    Alamat email
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@domain.com"
                    class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('email') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                >
                @error('email')
                    <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                    Kata sandi
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('password') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                >
                @error('password')
                    <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 cursor-pointer text-[13px] leading-[20px] text-[#5E554A]">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded-[4px] border border-[#D5CEC2] accent-[#5B21E6]">
                <span>Ingat sesi saya</span>
            </label>

            <button type="submit" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
                Masuk
            </button>
        </form>

        <div class="flex items-center justify-center gap-1.5 text-[13px] leading-[20px]">
            <span class="text-[#7B7266]">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="font-medium text-[#5B21E6] underline hover:text-[#4C1AC4] u-transition">
                Daftar
            </a>
        </div>

    </div>
</div>
@endsection
