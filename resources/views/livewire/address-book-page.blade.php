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

            @if($profileFeedback)
                <div class="rounded-[8px] border border-[#CFE5D5] bg-[#ECF7F0] px-3 py-2 text-[12px] text-[#15803D]">
                    {{ $profileFeedback }}
                </div>
            @endif

            <form wire:submit="updateProfile" class="flex flex-col gap-4">
                <div>
                    <label for="profile-name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                        Nama lengkap
                    </label>
                    <input
                        type="text"
                        id="profile-name"
                        wire:model="profileName"
                        required
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('profileName') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    />
                    @error('profileName')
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
                        wire:model="profilePhone"
                        placeholder="08xxxxxxxxxx"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('profilePhone') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    />
                    @error('profilePhone')
                        <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-[#E6E0D6] flex flex-col gap-2">
                    <span class="text-[12px] leading-[16px] font-medium text-[#5E554A]">
                        Ganti kata sandi (opsional)
                    </span>
                    <input
                        type="password"
                        wire:model="currentPassword"
                        placeholder="Kata sandi saat ini"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('currentPassword') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    />
                    @error('currentPassword')
                        <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px]">{{ $message }}</p>
                    @enderror
                    <input
                        type="password"
                        wire:model="newPassword"
                        placeholder="Kata sandi baru"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('newPassword') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                    />
                    @error('newPassword')
                        <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px]">{{ $message }}</p>
                    @enderror
                    <input
                        type="password"
                        wire:model="newPasswordConfirmation"
                        placeholder="Ulangi kata sandi baru"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition"
                    />
                </div>

                <button type="submit" wire:loading.attr="disabled" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                    Simpan perubahan
                </button>
            </form>
        </div>

        <!-- Right: Address Book Card -->
        <div class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-6 flex flex-col gap-6">
            <div class="pb-3 border-b border-[#E6E0D6] flex items-center justify-between gap-3">
                <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                    Daftar alamat pengiriman
                </h2>
            </div>

            @if($feedback)
                <div class="rounded-[8px] border border-[#CFE5D5] bg-[#ECF7F0] px-3 py-2 text-[12px] text-[#15803D]">
                    {{ $feedback }}
                </div>
            @endif

            <div class="flex flex-col gap-3">
                @forelse($addresses as $address)
                    <div wire:key="addr-card-{{ $address->id }}" class="rounded-[12px] p-4 flex flex-col gap-2 {{ $address->is_default ? 'bg-[#F7F4EE] border-[1.5px] border-[#5B21E6]' : 'bg-[#FDFBF7] border border-[#E6E0D6]' }}">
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

                        <div class="pt-2 border-t border-[#E6E0D6] flex flex-wrap items-center gap-4">
                            @if(! $address->is_default)
                                <button type="button" wire:click="setDefault({{ $address->id }})" class="text-[12px] leading-[16px] font-medium text-[#5B21E6] hover:underline cursor-pointer">
                                    Jadikan utama
                                </button>
                            @endif
                            <button type="button" wire:click="editAddress({{ $address->id }})" class="text-[12px] leading-[16px] font-medium text-[#5E554A] hover:text-[#1F1B16] hover:underline cursor-pointer">
                                Ubah
                            </button>
                            <button type="button" wire:click="deleteAddress({{ $address->id }})" class="text-[12px] leading-[16px] font-medium text-[#B91C1C] hover:underline cursor-pointer">
                                Hapus alamat
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[12px] border border-dashed border-[#D5CEC2] bg-[#F7F4EE] py-8 text-center text-[13px] leading-[20px] text-[#7B7266]">
                        Belum ada alamat pengiriman yang tersimpan
                    </div>
                @endforelse
            </div>

            <!-- Add / Edit Address Form -->
            <div class="pt-6 border-t border-[#E6E0D6] flex flex-col gap-4">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-serif text-[20px] leading-[24px] text-[#1F1B16]">
                        {{ $editingId ? 'Ubah alamat pengiriman' : 'Tambah alamat baru' }}
                    </h3>
                    @if($editingId || $showForm)
                        <button type="button" wire:click="cancelForm" class="text-[12px] leading-[16px] text-[#7B7266] hover:text-[#1F1B16] hover:underline cursor-pointer">
                            Batal
                        </button>
                    @endif
                </div>

                <form wire:submit="saveAddress" class="flex flex-col gap-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="addr-recipient" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Nama penerima
                            </label>
                            <input
                                type="text"
                                id="addr-recipient"
                                wire:model="recipientName"
                                required
                                placeholder="Nama lengkap penerima"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('recipientName') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            />
                            @error('recipientName')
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
                                wire:model="phoneNumber"
                                required
                                placeholder="08xxxxxxxxxx"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('phoneNumber') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            />
                            @error('phoneNumber')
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
                            wire:model="addressLine"
                            rows="2"
                            required
                            placeholder="Jl. Mawar No. 12 RT 01/RW 02"
                            class="w-full p-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('addressLine') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                        ></textarea>
                        @error('addressLine')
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
                                wire:model="provinceName"
                                required
                                placeholder="DKI Jakarta"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('provinceName') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            />
                            @error('provinceName')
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
                                wire:model="cityName"
                                required
                                placeholder="Jakarta Selatan"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('cityName') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            />
                            @error('cityName')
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
                                wire:model="districtName"
                                placeholder="Kebayoran Baru"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition"
                            />
                        </div>

                        <div>
                            <label for="addr-postal" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Kode pos
                            </label>
                            <input
                                type="text"
                                id="addr-postal"
                                wire:model="postalCode"
                                required
                                placeholder="12190"
                                class="w-full h-10 px-3 bg-[#EFE9DF] border rounded-[8px] font-mono text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#5B21E6] focus:outline-none u-transition @error('postalCode') border-[#B91C1C] bg-[#FDF0F0] @else border-[#E6E0D6] @enderror"
                            />
                            @error('postalCode')
                                <p class="text-[#B91C1C] font-mono text-[11px] leading-[16px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <label for="is_default" class="inline-flex items-center gap-2 cursor-pointer text-[13px] leading-[20px] text-[#5E554A]">
                        <input type="checkbox" id="is_default" wire:model="isDefault" class="w-4 h-4 rounded-[4px] border border-[#D5CEC2] accent-[#5B21E6]" />
                        <span>Jadikan alamat pengiriman utama</span>
                    </label>

                    <div>
                        <button type="submit" wire:loading.attr="disabled" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                            {{ $editingId ? 'Simpan perubahan alamat' : 'Simpan alamat baru' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
