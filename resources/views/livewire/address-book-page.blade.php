<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E6E0D6] pb-6">
        <div>
            <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-2" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
                <span class="text-[#D5CEC2]">/</span>
                <a href="{{ route('settings.profile') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Pengaturan</a>
                <span class="text-[#D5CEC2]">/</span>
                <span class="text-[#1F1B16] font-medium">Alamat</span>
            </nav>
            <h1 class="font-serif text-[34px] leading-[40px] text-[#1F1B16]">Buku alamat pengiriman</h1>
        </div>

        <button type="button" wire:click="openCreateForm" class="u-btn u-btn-warm-primary min-h-[44px] px-4">
            <x-unslop-icon name="plus" size="15" />
            <span>Tambah alamat</span>
        </button>
    </div>

    {{-- Settings Quick Nav Tabs --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('settings.profile') }}" wire:navigate class="u-transition inline-flex min-h-[40px] items-center rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3.5 text-[13px] font-medium text-[#5E554A] hover:text-[#1F1B16]">
            Profil
        </a>
        <a href="{{ route('settings.password') }}" wire:navigate class="u-transition inline-flex min-h-[40px] items-center rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3.5 text-[13px] font-medium text-[#5E554A] hover:text-[#1F1B16]">
            Kata sandi
        </a>
        <span class="inline-flex min-h-[40px] items-center rounded-[8px] bg-[#1F1B16] px-3.5 text-[13px] font-medium text-white">
            Alamat
        </span>
    </div>

    @if($feedback)
        <div class="rounded-[12px] border border-[#CFE5D5] bg-[#ECF7F0] px-4 py-3 text-[13px] text-[#15803D]">
            {{ $feedback }}
        </div>
    @endif

    @if($showForm)
        <form wire:submit="saveAddress" class="u-card-warm p-6 space-y-4">
            <div class="flex items-center justify-between gap-3 border-b border-[#E6E0D6] pb-3">
                <h2 class="font-serif text-[22px] text-[#1F1B16]">
                    {{ $editingId ? 'Ubah alamat pengiriman' : 'Tambah alamat baru' }}
                </h2>
                <button type="button" wire:click="cancelForm" class="u-btn u-btn-warm-ghost min-h-[44px] px-3">
                    Batal
                </button>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Nama penerima</label>
                    <input type="text" wire:model="recipientName" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                    @error('recipientName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Nomor telepon</label>
                    <input type="text" wire:model="phoneNumber" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 font-mono text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                    @error('phoneNumber') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Alamat lengkap</label>
                    <input type="text" wire:model="addressLine" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                    @error('addressLine') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Kecamatan</label>
                    <input type="text" wire:model="districtName" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                    @error('districtName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Kota atau kabupaten</label>
                    <input type="text" wire:model="cityName" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                    @error('cityName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Provinsi</label>
                    <input type="text" wire:model="provinceName" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                    @error('provinceName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Kode pos</label>
                    <input type="text" wire:model="postalCode" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 font-mono text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                    @error('postalCode') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 text-[13px] text-[#1F1B16] cursor-pointer">
                <input type="checkbox" wire:model="isDefault" class="h-4 w-4 rounded-[4px] accent-[#5B21E6]" />
                <span>Jadikan sebagai alamat utama</span>
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="submit" class="u-btn u-btn-warm-primary min-h-[44px] px-5">
                    Simpan alamat
                </button>
            </div>
        </form>
    @endif

    @if($addresses->isEmpty())
        <div class="u-card-warm p-12 text-center space-y-3">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-[12px] border border-[#E6E0D6] bg-[#EFE9DF] text-[#7B7266]">
                <x-unslop-icon name="map" size="22" />
            </div>
            <h2 class="font-serif text-[24px] text-[#1F1B16]">Belum ada alamat tersimpan</h2>
            <p class="text-[13px] text-[#5E554A]">Tambahkan alamat pengiriman agar proses checkout berjalan lebih cepat</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach($addresses as $address)
                <div wire:key="addr-card-{{ $address->id }}" @class([
                    'u-card-warm p-5 flex flex-col justify-between gap-4',
                    'border-[1.5px] border-[#5B21E6]' => $address->is_default,
                ])>
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-[15px] font-medium text-[#1F1B16]">{{ $address->recipient_name }}</h2>
                            @if($address->is_default)
                                <span class="rounded-[6px] border border-[#CFE5D5] bg-[#ECF7F0] px-2.5 py-0.5 text-[11px] font-medium text-[#15803D]">
                                    Utama
                                </span>
                            @endif
                        </div>
                        <p class="font-mono text-[12px] text-[#5E554A]">{{ $address->phone_number }}</p>
                        <p class="text-[13px] leading-relaxed text-[#5E554A]">
                            {{ $address->address_line }}, {{ $address->district_name }}, {{ $address->city_name }}, {{ $address->province_name }} {{ $address->postal_code }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 border-t border-[#E6E0D6] pt-3">
                        @if(! $address->is_default)
                            <button type="button" wire:click="setDefault({{ $address->id }})" class="u-btn u-btn-warm-secondary min-h-[44px] px-3">
                                Jadikan utama
                            </button>
                        @endif

                        <button type="button" wire:click="editAddress({{ $address->id }})" class="u-btn u-btn-warm-ghost min-h-[44px] px-3 border border-[#E6E0D6]">
                            <x-unslop-icon name="edit" size="14" />
                            <span>Ubah</span>
                        </button>

                        <button type="button" wire:click="deleteAddress({{ $address->id }})" class="u-btn u-btn-warm-danger min-h-[44px] px-3 ml-auto">
                            <x-unslop-icon name="trash" size="14" />
                            <span>Hapus alamat</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
