@extends('layouts.store')

@section('title', 'Profil dan Alamat · Reloo')

@section('content')
@php
    $idMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $joinedAt = $user->created_at;
    $joinedLabel = $joinedAt
        ? (($idMonths[(int) $joinedAt->format('n')] ?? $joinedAt->format('M')) . ' ' . $joinedAt->format('Y'))
        : '-';
    $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<div class="max-w-[1152px] mx-auto px-4 sm:px-8 pt-10 pb-24 flex flex-col gap-8">

    <div class="pb-4 border-b border-[#E6E0D6] flex flex-col gap-1">
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            Profil dan alamat
        </h1>
        <p class="text-[13px] leading-[20px] text-[#7B7266]">
            Kelola informasi akun dan daftar alamat pengiriman Anda
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[344px_minmax(0,1fr)] gap-8 items-start">

        <!-- Left: Profile Card (344px) -->
        <div class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-6 flex flex-col gap-5">
            <div class="pb-4 border-b border-[#E6E0D6] flex items-center gap-4">
                <div class="w-12 h-12 rounded-[12px] bg-[#1F1B16] text-white font-mono text-[18px] font-medium flex items-center justify-center shrink-0">
                    {{ $initial }}
                </div>
                <div class="flex flex-col gap-0.5 min-w-0">
                    <h2 class="text-[15px] leading-[20px] font-medium text-[#1F1B16] truncate">{{ $user->name }}</h2>
                    <span class="font-mono text-[12px] leading-[16px] text-[#5E554A] truncate">{{ $user->email }}</span>
                    <span class="font-mono text-[11px] leading-[16px] text-[#7B7266]">Anggota sejak {{ $joinedLabel }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="profile-name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                        Nama lengkap
                    </label>
                    <input
                        type="text"
                        id="profile-name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('name') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    >
                    @error('name')
                        <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="profile-phone" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                        Nomor WhatsApp
                    </label>
                    <input
                        type="text"
                        id="profile-phone"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        required
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('phone') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    >
                    @error('phone')
                        <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-[#E6E0D6] flex flex-col gap-2">
                    <span class="text-[12px] leading-[16px] font-medium text-[#5E554A]">
                        Ganti kata sandi (opsional)
                    </span>
                    <input
                        type="password"
                        name="current_password"
                        placeholder="Kata sandi saat ini"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('current_password') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    >
                    @error('current_password')
                        <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px]">{{ $message }}</p>
                    @enderror
                    <input
                        type="password"
                        name="new_password"
                        placeholder="Kata sandi baru"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('new_password') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    >
                    @error('new_password')
                        <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px]">{{ $message }}</p>
                    @enderror
                    <input
                        type="password"
                        name="new_password_confirmation"
                        placeholder="Ulangi kata sandi baru"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition"
                    >
                </div>

                <button type="submit" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                    Simpan perubahan
                </button>
            </form>
        </div>

        <!-- Right: Address Book Card -->
        <div class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-6 flex flex-col gap-6">
            <div class="pb-3 border-b border-[#E6E0D6]">
                <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                    Daftar alamat pengiriman
                </h2>
            </div>

            <div class="flex flex-col gap-3">
                @forelse($user->addresses as $address)
                    <div class="rounded-[12px] p-4 flex flex-col gap-2 {{ $address->is_default ? 'bg-[#F7F4EE] border-[1.5px] border-[#5B21E6]' : 'bg-[#FDFBF7] border border-[#E6E0D6]' }}">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">{{ $address->recipient_name }}</span>
                            <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">{{ $address->phone_number }}</span>
                            @if($address->is_default)
                                <x-status-dot
                                    label="Utama"
                                    dot="#15803D"
                                    textColor="#15803D"
                                    bg="#ECF7F0"
                                    border="#CFE5D5"
                                    size="12"
                                    :tag="true"
                                />
                            @endif
                        </div>

                        <p class="text-[13px] leading-[20px] text-[#5E554A]">
                            {{ $address->address_line }}, {{ $address->district_name ? $address->district_name . ', ' : '' }}{{ $address->city_name }}, {{ $address->province_name }} {{ $address->postal_code }}
                        </p>

                        <div class="pt-2 border-t border-[#E6E0D6] flex items-center gap-4">
                            <form method="POST" action="{{ route('profile.address.delete', $address->id) }}" onsubmit="return confirm('Hapus alamat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[12px] leading-[16px] font-medium text-[#B91C1C] hover:underline cursor-pointer">
                                    Hapus alamat
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[12px] border border-dashed border-[#D5CEC2] bg-[#F7F4EE] py-8 text-center text-[13px] leading-[20px] text-[#7B7266]">
                        Belum ada alamat pengiriman yang tersimpan
                    </div>
                @endforelse
            </div>

            <!-- Add New Address Form -->
            <div class="pt-6 border-t border-[#E6E0D6] flex flex-col gap-4">
                <h3 class="font-serif text-[20px] leading-[24px] text-[#1F1B16]">
                    Tambah alamat baru
                </h3>

                <form method="POST" action="{{ route('profile.address.store') }}" class="flex flex-col gap-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="addr-recipient" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Nama penerima
                            </label>
                            <input
                                type="text"
                                id="addr-recipient"
                                name="recipient_name"
                                value="{{ old('recipient_name') }}"
                                required
                                placeholder="Nama lengkap penerima"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('recipient_name') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            >
                            @error('recipient_name')
                                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="addr-phone" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Nomor telepon penerima
                            </label>
                            <input
                                type="text"
                                id="addr-phone"
                                name="phone_number"
                                value="{{ old('phone_number') }}"
                                required
                                placeholder="08xxxxxxxxxx"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('phone_number') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            >
                            @error('phone_number')
                                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="addr-line" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                            Alamat lengkap
                        </label>
                        <textarea
                            id="addr-line"
                            name="address_line"
                            rows="2"
                            required
                            placeholder="Jl. Mawar No. 12 RT 01/RW 02"
                            class="w-full p-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('address_line') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                        >{{ old('address_line') }}</textarea>
                        @error('address_line')
                            <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="addr-province" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Provinsi
                            </label>
                            <input
                                type="text"
                                id="addr-province"
                                name="province_name"
                                value="{{ old('province_name') }}"
                                required
                                placeholder="DKI Jakarta"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('province_name') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            >
                            @error('province_name')
                                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="addr-city" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Kota atau kabupaten
                            </label>
                            <input
                                type="text"
                                id="addr-city"
                                name="city_name"
                                value="{{ old('city_name') }}"
                                required
                                placeholder="Jakarta Selatan"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('city_name') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            >
                            @error('city_name')
                                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="addr-district" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Kecamatan (opsional)
                            </label>
                            <input
                                type="text"
                                id="addr-district"
                                name="district_name"
                                value="{{ old('district_name') }}"
                                placeholder="Kebayoran Baru"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition"
                            >
                        </div>

                        <div>
                            <label for="addr-postal" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Kode pos
                            </label>
                            <input
                                type="text"
                                id="addr-postal"
                                name="postal_code"
                                value="{{ old('postal_code') }}"
                                required
                                placeholder="12190"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('postal_code') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            >
                            @error('postal_code')
                                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <label for="is_default" class="inline-flex items-center gap-2 cursor-pointer text-[13px] leading-[20px] text-[#5E554A]">
                        <input type="checkbox" id="is_default" name="is_default" value="1" class="w-4 h-4 rounded-[4px] border border-[#D5CEC2] accent-[#5B21E6]">
                        <span>Jadikan alamat pengiriman utama</span>
                    </label>

                    <div>
                        <button type="submit" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                            Simpan alamat baru
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
