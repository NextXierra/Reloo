@extends('layouts.store')

@section('title', 'Buat Akun Reloo · Reloo')

@section('content')
<div class="max-w-[448px] mx-auto px-4 sm:px-0 pt-16 pb-24">
    <div class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-8 flex flex-col gap-6">

        <div class="flex flex-col items-center gap-2 text-center">
            <div class="pb-2 select-none">
                <img src="{{ asset('images/brand/reloo-horizontal.png') }}" alt="Reloo" class="h-6 w-auto object-contain">
            </div>
            <h1 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
                Buat akun Reloo
            </h1>
            <p class="text-[13px] leading-[20px] text-[#7B7266]">
                Simpan alamat pengiriman dan pantau pesanan kurasi Anda
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
            @csrf

            <div>
                <label for="name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                    Nama lengkap
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder="Budi Santoso"
                    class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('name') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                >
                @error('name')
                    <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                @enderror
            </div>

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
                    placeholder="nama@domain.com"
                    class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('email') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                >
                @error('email')
                    <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                    Nomor WhatsApp
                </label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    placeholder="08123456789"
                    class="w-full h-11 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('phone') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                >
                @error('phone')
                    <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                    Kata sandi (minimal 6 karakter)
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

            <div>
                <label for="password_confirmation" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                    Konfirmasi kata sandi
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    placeholder="••••••••"
                    class="w-full h-11 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition"
                >
            </div>

            <button type="submit" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
                Buat akun
            </button>
        </form>

        <div class="flex items-center justify-center gap-1.5 text-[13px] leading-[20px]">
            <span class="text-[#7B7266]">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="font-medium text-[#5B21E6] underline hover:text-[#4C1AC4] u-transition">
                Masuk
            </a>
        </div>

    </div>
</div>
@endsection
