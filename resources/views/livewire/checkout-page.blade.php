<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="border-b border-[#E6E0D6] pb-6">
        <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-2" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
            <span class="text-[#D5CEC2]">/</span>
            <a href="{{ route('cart') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Keranjang</a>
            <span class="text-[#D5CEC2]">/</span>
            <span class="text-[#1F1B16] font-medium">Checkout</span>
        </nav>
        <h1 class="font-serif text-[34px] leading-[40px] text-[#1F1B16]">Checkout pesanan</h1>
    </div>

    @if($errorMessage)
        <div class="mt-6 rounded-[8px] border border-[#EACACA] bg-[#FDF0F0] px-4 py-3 text-[13px] text-[#B91C1C]">
            {{ $errorMessage }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12">
        {{-- Left Column: 01 Alamat, 02 Kurir, 03 Pembayaran, 04 Catatan --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- 01. Alamat Pengiriman --}}
            <section class="u-card-warm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center rounded-[6px] border border-[#D7C9FA] bg-[#EFEAFE] px-2 py-0.5 font-mono text-[11px] font-medium text-[#5B21E6]">
                            01
                        </span>
                        <h2 class="font-serif text-[22px] text-[#1F1B16]">Alamat pengiriman</h2>
                    </div>

                    <button
                        type="button"
                        wire:click="$toggle('showAddressForm')"
                        class="u-btn u-btn-warm-secondary min-h-[44px] px-3.5"
                    >
                        <x-unslop-icon name="{{ $showAddressForm ? 'x' : 'plus' }}" size="14" />
                        <span>{{ $showAddressForm ? 'Tutup formulir' : 'Tambah alamat baru' }}</span>
                    </button>
                </div>

                @if($addresses->isNotEmpty())
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach($addresses as $address)
                            <button
                                type="button"
                                wire:key="checkout-addr-{{ $address->id }}"
                                wire:click="selectAddress({{ $address->id }})"
                                @class([
                                    'u-transition text-left rounded-[12px] p-4 cursor-pointer',
                                    'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' => $selectedAddressId === $address->id,
                                    'border border-[#E6E0D6] bg-[#F7F4EE]/60 hover:border-[#D5CEC2]' => $selectedAddressId !== $address->id,
                                ])
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[14px] font-medium text-[#1F1B16]">{{ $address->recipient_name }}</span>
                                    @if($address->is_default)
                                        <span class="rounded-[6px] border border-[#CFE5D5] bg-[#ECF7F0] px-2 py-0.5 text-[11px] font-medium text-[#15803D]">
                                            Utama
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 font-mono text-[12px] text-[#5E554A]">{{ $address->phone_number }}</p>
                                <p class="mt-1.5 text-[13px] leading-snug text-[#5E554A]">
                                    {{ $address->address_line }}, {{ $address->district_name }}, {{ $address->city_name }}, {{ $address->province_name }} {{ $address->postal_code }}
                                </p>
                            </button>
                        @endforeach
                    </div>
                @endif

                @if($showAddressForm)
                    <form wire:submit="saveInlineAddress" class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 space-y-4">
                        <p class="text-[13px] font-medium text-[#1F1B16]">Simpan alamat pengiriman baru</p>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Nama penerima</label>
                                <input type="text" wire:model="recipientName" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                                @error('recipientName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Nomor telepon</label>
                                <input type="text" wire:model="phoneNumber" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 font-mono text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                                @error('phoneNumber') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Alamat lengkap</label>
                                <input type="text" wire:model="addressLine" placeholder="Nama jalan, nomor rumah, RT/RW" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                                @error('addressLine') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Kecamatan</label>
                                <input type="text" wire:model="districtName" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                                @error('districtName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Kota atau kabupaten</label>
                                <input type="text" wire:model="cityName" placeholder="Contoh: Jakarta Selatan" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                                @error('cityName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Provinsi</label>
                                <input type="text" wire:model="provinceName" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                                @error('provinceName') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[12px] font-medium text-[#5E554A] mb-1">Kode pos</label>
                                <input type="text" wire:model="postalCode" class="w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 font-mono text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none" />
                                @error('postalCode') <p class="mt-1 text-[12px] text-[#B91C1C]">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="u-btn u-btn-warm-primary min-h-[44px] px-4">
                                Simpan alamat
                            </button>
                        </div>
                    </form>
                @endif
            </section>

            {{-- 02. Layanan Pengiriman --}}
            <section class="u-card-warm p-6 space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center rounded-[6px] border border-[#D7C9FA] bg-[#EFEAFE] px-2 py-0.5 font-mono text-[11px] font-medium text-[#5B21E6]">
                            02
                        </span>
                        <h2 class="font-serif text-[22px] text-[#1F1B16]">Layanan pengiriman</h2>
                    </div>
                    <span class="font-mono tnum text-[12px] text-[#7B7266]">
                        Berat {{ number_format($totalWeightGrams, 0, ',', '.') }} g
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($rates as $rate)
                        <label
                            wire:key="rate-{{ $rate['key'] }}"
                            @class([
                                'u-transition flex items-center justify-between gap-3 rounded-[12px] p-4 cursor-pointer',
                                'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' => $selectedShippingKey === $rate['key'],
                                'border border-[#E6E0D6] bg-[#F7F4EE]/60 hover:border-[#D5CEC2]' => $selectedShippingKey !== $rate['key'],
                            ])
                        >
                            <div class="flex items-center gap-3">
                                <input
                                    type="radio"
                                    wire:model.live="selectedShippingKey"
                                    value="{{ $rate['key'] }}"
                                    class="h-4 w-4 accent-[#5B21E6]"
                                />
                                <div>
                                    <p class="text-[14px] font-medium text-[#1F1B16]">{{ $rate['label'] }}</p>
                                    <p class="text-[12px] text-[#7B7266]">Estimasi {{ $rate['etd'] }}</p>
                                </div>
                            </div>
                            <span class="font-mono tnum text-[13px] font-medium text-[#1F1B16]">
                                {{ $rate['formatted_cost'] }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- 03. Metode Pembayaran --}}
            <section class="u-card-warm p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center rounded-[6px] border border-[#D7C9FA] bg-[#EFEAFE] px-2 py-0.5 font-mono text-[11px] font-medium text-[#5B21E6]">
                        03
                    </span>
                    <h2 class="font-serif text-[22px] text-[#1F1B16]">Metode pembayaran</h2>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($paymentMethods as $methodKey => $methodLabel)
                        <label
                            wire:key="pay-method-{{ $methodKey }}"
                            @class([
                                'u-transition flex items-center gap-3 rounded-[12px] p-4 cursor-pointer',
                                'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' => $paymentMethod === $methodKey,
                                'border border-[#E6E0D6] bg-[#F7F4EE]/60 hover:border-[#D5CEC2]' => $paymentMethod !== $methodKey,
                            ])
                        >
                            <input
                                type="radio"
                                wire:model.live="paymentMethod"
                                value="{{ $methodKey }}"
                                class="h-4 w-4 accent-[#5B21E6]"
                            />
                            <div>
                                <p class="text-[14px] font-medium text-[#1F1B16]">{{ $methodLabel }}</p>
                                <p class="text-[12px] text-[#7B7266]">
                                    {{ $methodKey === 'mock_qris' ? 'Verifikasi instan melalui simulator QRIS' : 'Unggah bukti transfer untuk verifikasi admin' }}
                                </p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </section>

            {{-- 04. Catatan Tambahan --}}
            <section class="u-card-warm p-6 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center rounded-[6px] border border-[#D7C9FA] bg-[#EFEAFE] px-2 py-0.5 font-mono text-[11px] font-medium text-[#5B21E6]">
                        04
                    </span>
                    <h2 class="font-serif text-[22px] text-[#1F1B16]">Catatan untuk kurir atau toko</h2>
                </div>

                <textarea
                    wire:model="customerNote"
                    rows="2"
                    placeholder="Opsional, misal instruksi titip paket atau permintaan kemasan"
                    class="u-transition w-full rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] p-3 text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:border-[#5B21E6] focus:outline-none"
                ></textarea>
            </section>
        </div>

        {{-- Right Column: Ringkasan Pesanan --}}
        <div class="lg:col-span-4">
            <div class="u-card-warm p-6 space-y-5 sticky top-24">
                <h2 class="font-serif text-[24px] leading-[30px] text-[#1F1B16]">Ringkasan pesanan</h2>

                <div class="divide-y divide-[#E6E0D6] max-h-72 overflow-y-auto pr-1">
                    @foreach($items as $item)
                        @if($item->product)
                            <div class="flex items-center justify-between gap-3 py-3 text-[13px]">
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-[#1F1B16]">{{ $item->product->name }}</p>
                                    <p class="font-mono tnum text-[12px] text-[#7B7266]">
                                        {{ $item->quantity }} &times; {{ $item->product->formattedPrice() }}
                                    </p>
                                </div>
                                <span class="shrink-0 font-mono tnum font-medium text-[#1F1B16]">
                                    Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="space-y-2.5 border-t border-[#E6E0D6] pt-4 text-[13px]">
                    <div class="flex items-center justify-between text-[#5E554A]">
                        <span>Subtotal produk</span>
                        <span class="font-mono tnum text-[#1F1B16]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[#5E554A]">
                        <span>Ongkos kirim</span>
                        <span class="font-mono tnum text-[#1F1B16]">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-[#E6E0D6] pt-3">
                        <span class="font-medium text-[#1F1B16]">Total tagihan</span>
                        <span class="font-mono tnum text-[18px] font-medium text-[#1F1B16]">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <button
                    type="button"
                    wire:click="placeOrder"
                    wire:loading.attr="disabled"
                    class="u-btn u-btn-warm-primary w-full min-h-[44px] px-5"
                >
                    <span>Buat pesanan</span>
                    <x-unslop-icon name="arrow_right" size="15" />
                </button>
            </div>
        </div>
    </div>
</div>
