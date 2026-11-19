@extends('layouts.store')

@section('title', 'Checkout Pesanan · Reloo')

@section('content')
<div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <div class="pb-4 border-b border-[#E6E0D6]">
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            Checkout pesanan
        </h1>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[13px] text-[#B91C1C]">
            <p class="font-medium mb-1">Periksa kembali data formulir</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Left: 4 Checkout Step Cards -->
            <div class="lg:col-span-8 space-y-6">

                <!-- 01 Alamat pengiriman -->
                <div class="u-card-warm p-6 space-y-5">
                    <div class="pb-3 border-b border-[#E6E0D6] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-[12px] leading-[16px] font-medium px-2 py-1 rounded-[6px] bg-[#EFEAFE] border border-[#D7C9FA] text-[#5B21E6] tabular-nums">01</span>
                            <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">Alamat pengiriman</h2>
                        </div>
                    </div>

                    @if($addresses->isNotEmpty())
                        <div id="address-book" class="space-y-3">
                            @foreach($addresses as $addr)
                                <label class="address-card block rounded-[12px] p-4 cursor-pointer u-transition {{ $addr->is_default ? 'border-[1.5px] border-[#5B21E6] bg-[#F7F4EE]' : 'border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2]' }}">
                                    <div class="flex items-start gap-3">
                                        <input
                                            type="radio"
                                            name="address_id"
                                            value="{{ $addr->id }}"
                                            {{ $addr->is_default ? 'checked' : '' }}
                                            data-query="{{ $addr->district_name ?: ($addr->city_name ?: $addr->postal_code) }}"
                                            onchange="toggleManualAddress(false); selectAddress(this);"
                                            class="mt-1 accent-[#5B21E6] shrink-0"
                                        >
                                        <div class="space-y-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">{{ $addr->recipient_name }}</span>
                                                <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">{{ $addr->phone_number }}</span>
                                                @if($addr->is_default)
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
                                                {{ $addr->address_line }}, {{ $addr->district_name ? $addr->district_name . ', ' : '' }}{{ $addr->city_name }}, {{ $addr->province_name }} {{ $addr->postal_code }}
                                            </p>
                                        </div>
                                    </div>
                                </label>
                            @endforeach

                            <label class="address-card block rounded-[12px] p-4 border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2] cursor-pointer u-transition">
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="address_id"
                                        value=""
                                        id="use-manual-address"
                                        onchange="toggleManualAddress(true); selectAddress(this);"
                                        class="accent-[#5B21E6] shrink-0"
                                    >
                                    <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Tambah alamat pengiriman baru</span>
                                </div>
                            </label>
                        </div>
                    @endif

                    <!-- Manual Address Fields -->
                    <div id="manual-address-fields" class="{{ $addresses->isNotEmpty() ? 'hidden' : '' }} grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                        <input type="hidden" name="destination_id" id="destination_id" value="{{ old('destination_id') }}">

                        <div class="md:col-span-2 relative">
                            <label for="destination-search-input" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Kecamatan atau kota pengiriman
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    id="destination-search-input"
                                    autocomplete="off"
                                    placeholder="Ketik minimal 3 huruf nama kecamatan atau kota"
                                    class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                                >
                                <div id="destination-loading" class="hidden absolute right-3 top-2.5 text-[12px] text-[#7B7266]">Mencari...</div>
                            </div>
                            <div id="destination-dropdown" class="hidden absolute z-30 left-0 right-0 mt-1 max-h-48 overflow-y-auto bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] shadow-[0_2px_8px_rgba(31,27,22,0.08)] text-[13px] divide-y divide-[#E6E0D6]">
                            </div>
                            <div id="selected-destination-badge" class="hidden mt-2 text-[12px] text-[#15803D] bg-[#ECF7F0] px-3 py-2 rounded-[8px] border border-[#CFE5D5] flex items-center justify-between gap-2">
                                <span id="selected-destination-label"></span>
                                <button type="button" onclick="clearSelectedDestination()" class="text-[#B91C1C] hover:underline font-medium text-[12px] cursor-pointer">Ubah</button>
                            </div>
                        </div>

                        <div>
                            <label for="recipient_name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Nama penerima</label>
                            <input type="text" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" placeholder="Nama penerima paket" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">
                        </div>

                        <div>
                            <label for="phone_number" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Nomor WhatsApp</label>
                            <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number', auth()->user()->phone) }}" placeholder="08xxxxxxxxxx" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] font-mono text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">
                        </div>

                        <div class="md:col-span-2">
                            <label for="address_line" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Alamat lengkap</label>
                            <textarea id="address_line" name="address_line" rows="2" placeholder="Jl. Sudirman Kav. 52, RT 01/RW 03" class="w-full px-3 py-2.5 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">{{ old('address_line') }}</textarea>
                        </div>

                        <div>
                            <label for="province_name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Provinsi</label>
                            <input type="text" id="province_name" name="province_name" value="{{ old('province_name') }}" placeholder="DKI Jakarta" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">
                        </div>

                        <div>
                            <label for="city_name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Kota atau kabupaten</label>
                            <input type="text" id="city_name" name="city_name" value="{{ old('city_name') }}" placeholder="Jakarta Selatan" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">
                        </div>

                        <div>
                            <label for="district_name" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Kecamatan (opsional)</label>
                            <input type="text" id="district_name" name="district_name" value="{{ old('district_name') }}" placeholder="Kebayoran Baru" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">
                        </div>

                        <div>
                            <label for="postal_code" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Kode pos</label>
                            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" placeholder="12190" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] font-mono text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">
                        </div>

                        <div class="md:col-span-2 flex items-center gap-2 pt-1">
                            <input type="checkbox" id="save_address" name="save_address" value="1" class="w-4 h-4 rounded-[4px] border border-[#D5CEC2] accent-[#5B21E6]">
                            <label for="save_address" class="text-[13px] leading-[20px] text-[#5E554A] cursor-pointer">
                                Simpan alamat ini ke buku alamat
                            </label>
                        </div>
                    </div>
                </div>

                <!-- 02 Layanan kurir -->
                <div class="u-card-warm p-6 space-y-5">
                    <div class="pb-3 border-b border-[#E6E0D6] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-[12px] leading-[16px] font-medium px-2 py-1 rounded-[6px] bg-[#EFEAFE] border border-[#D7C9FA] text-[#5B21E6] tabular-nums">02</span>
                            <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">Layanan kurir</h2>
                        </div>
                        <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">
                            Berat {{ number_format($totals['total_weight'], 0, ',', '.') }} g
                        </span>
                    </div>

                    <div id="courier-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($couriers as $code => $c)
                            <label class="courier-card rounded-[12px] p-4 cursor-pointer u-transition flex flex-col justify-between gap-3 {{ $loop->first ? 'border-[1.5px] border-[#5B21E6] bg-[#F7F4EE]' : 'border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2]' }}">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-center gap-3">
                                        <input
                                            type="radio"
                                            name="courier_code"
                                            value="{{ $code }}"
                                            {{ $loop->first ? 'checked' : '' }}
                                            data-cost="{{ $c['cost'] }}"
                                            onchange="selectCourier(this)"
                                            class="accent-[#5B21E6] shrink-0"
                                        >
                                        <div>
                                            <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16] block">{{ $c['name'] }}</span>
                                            <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] block">{{ $c['service'] }}</span>
                                        </div>
                                    </div>
                                    <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums shrink-0">{{ $c['formatted_cost'] }}</span>
                                </div>
                                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266]">Estimasi {{ $c['etd'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 03 Pembayaran -->
                <div class="u-card-warm p-6 space-y-5">
                    <div class="pb-3 border-b border-[#E6E0D6] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-[12px] leading-[16px] font-medium px-2 py-1 rounded-[6px] bg-[#EFEAFE] border border-[#D7C9FA] text-[#5B21E6] tabular-nums">03</span>
                            <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">Pembayaran</h2>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="payment-card block rounded-[12px] p-4 border-[1.5px] border-[#5B21E6] bg-[#F7F4EE] cursor-pointer u-transition">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="payment_gateway" value="qrisly" checked onchange="selectPayment(this)" class="mt-1 accent-[#5B21E6] shrink-0">
                                <div class="flex-1 space-y-2">
                                    <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16] block">QRIS instan</span>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(['BCA', 'Mandiri', 'GoPay', 'OVO', 'DANA', 'ShopeePay'] as $channel)
                                            <span class="px-2 py-1 rounded-[6px] bg-[#FDFBF7] border border-[#E6E0D6] text-[11px] leading-[16px] text-[#5E554A]">{{ $channel }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- 04 Catatan -->
                <div class="u-card-warm p-6 space-y-4">
                    <div class="pb-3 border-b border-[#E6E0D6] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-[12px] leading-[16px] font-medium px-2 py-1 rounded-[6px] bg-[#EFEAFE] border border-[#D7C9FA] text-[#5B21E6] tabular-nums">04</span>
                            <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">Catatan</h2>
                        </div>
                    </div>

                    <div>
                        <label for="customer_note" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                            Catatan pesanan (opsional)
                        </label>
                        <textarea
                            id="customer_note"
                            name="customer_note"
                            rows="2"
                            placeholder="Contoh: lapisi bubble wrap ekstra untuk kotak sepatu"
                            class="w-full p-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                        >{{ old('customer_note') }}</textarea>
                    </div>
                </div>

            </div>

            <!-- Right: Sticky Order Summary (Rincian tagihan) -->
            <div class="lg:col-span-4">
                <div class="u-card-warm p-6 space-y-5 lg:sticky lg:top-24">
                    <div class="pb-3 border-b border-[#E6E0D6]">
                        <h2 class="font-serif text-[24px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                            Rincian tagihan
                        </h2>
                    </div>

                    <div class="divide-y divide-[#E6E0D6] max-h-60 overflow-y-auto pr-1">
                        @foreach($items as $item)
                            <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="w-11 h-11 rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden">
                                    @if($item->product && $item->product->primaryImage)
                                        <img src="{{ $item->product->primaryImage->url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded-[4px]">
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-[13px] leading-[16px] font-medium text-[#1F1B16] truncate">
                                        {{ $item->product ? $item->product->name : '' }}
                                    </h4>
                                    <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                                        {{ $item->quantity }}&times; Rp {{ number_format($item->product ? $item->product->price : 0, 0, ',', '.') }}
                                    </span>
                                </div>
                                <span class="font-mono text-[12px] leading-[16px] font-medium text-[#1F1B16] tabular-nums shrink-0">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $firstCourier = reset($couriers);
                        $defaultShippingCost = $firstCourier ? $firstCourier['cost'] : 0;
                        $initialGrandTotal = $totals['items_total'] + $defaultShippingCost;
                    @endphp
                    <div class="pt-4 border-t border-[#E6E0D6] space-y-2 text-[13px] leading-[20px]">
                        <div class="flex justify-between gap-2 text-[#5E554A]">
                            <span>Subtotal barang ({{ $totals['total_quantity'] }})</span>
                            <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                                Rp {{ number_format($totals['items_total'], 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between gap-2 text-[#5E554A]">
                            <span>Ongkos kirim</span>
                            <span id="summary-shipping" class="font-mono font-medium text-[#1F1B16] tabular-nums">
                                Rp {{ number_format($defaultShippingCost, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="pt-3 border-t border-[#E6E0D6] flex justify-between items-baseline gap-2">
                            <span class="text-[13px] font-medium text-[#1F1B16]">Total pembayaran</span>
                            <span id="summary-grand-total" class="font-mono text-[22px] leading-[28px] font-medium text-[#1F1B16] tabular-nums">
                                Rp {{ number_format($initialGrandTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
                        Konfirmasi dan bayar
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    const subtotal = {{ (float) $totals['items_total'] }};

    function setCardActive(card, isActive) {
        if (!card) return;
        if (isActive) {
            card.classList.remove('border', 'border-[#E6E0D6]', 'bg-[#FDFBF7]', 'hover:border-[#D5CEC2]');
            card.classList.add('border-[1.5px]', 'border-[#5B21E6]', 'bg-[#F7F4EE]');
        } else {
            card.classList.remove('border-[1.5px]', 'border-[#5B21E6]', 'bg-[#F7F4EE]');
            card.classList.add('border', 'border-[#E6E0D6]', 'bg-[#FDFBF7]', 'hover:border-[#D5CEC2]');
        }
    }

    function toggleManualAddress(isManual) {
        const manualFields = document.getElementById('manual-address-fields');
        if (!manualFields) return;
        if (isManual) {
            manualFields.classList.remove('hidden');
        } else {
            manualFields.classList.add('hidden');
        }
    }

    function selectAddress(radio) {
        document.querySelectorAll('.address-card').forEach(c => setCardActive(c, false));
        const parentCard = radio.closest('.address-card');
        setCardActive(parentCard, true);

        const query = radio.getAttribute('data-query');
        if (query && radio.value) {
            autoResolveSavedAddress(query);
        }
    }

    function selectCourier(radio) {
        document.querySelectorAll('.courier-card').forEach(c => setCardActive(c, false));
        const parentCard = radio.closest('.courier-card');
        setCardActive(parentCard, true);

        const shippingCost = parseFloat(radio.getAttribute('data-cost') || '0');
        const grandTotal = subtotal + shippingCost;

        document.getElementById('summary-shipping').textContent = 'Rp ' + shippingCost.toLocaleString('id-ID');
        document.getElementById('summary-grand-total').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    function selectPayment(radio) {
        document.querySelectorAll('.payment-card').forEach(c => setCardActive(c, false));
        const parentCard = radio.closest('.payment-card');
        setCardActive(parentCard, true);
    }

    const totalWeight = {{ (int) $totals['total_weight'] }};
    const searchInput = document.getElementById('destination-search-input');
    const dropdown = document.getElementById('destination-dropdown');
    const loadingIndicator = document.getElementById('destination-loading');
    const destinationIdInput = document.getElementById('destination_id');
    const selectedBadge = document.getElementById('selected-destination-badge');
    const selectedLabel = document.getElementById('selected-destination-label');
    let searchTimeout = null;

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const query = this.value.trim();

            if (query.length < 3) {
                dropdown.classList.add('hidden');
                dropdown.innerHTML = '';
                return;
            }

            loadingIndicator.classList.remove('hidden');

            searchTimeout = setTimeout(() => {
                fetch(`/api/shipping/destinations?search=${encodeURIComponent(query)}&limit=10`)
                    .then(res => res.json())
                    .then(res => {
                        loadingIndicator.classList.add('hidden');
                        if (res.meta && res.meta.code === 200 && Array.isArray(res.data) && res.data.length > 0) {
                            renderDestinations(res.data);
                        } else {
                            dropdown.innerHTML = '<div class="p-3 text-[12px] text-[#7B7266]">Wilayah tidak ditemukan, coba kata kunci kecamatan lain</div>';
                            dropdown.classList.remove('hidden');
                        }
                    })
                    .catch(() => {
                        loadingIndicator.classList.add('hidden');
                        dropdown.classList.add('hidden');
                    });
            }, 350);
        });

        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    }

    function renderDestinations(items) {
        let html = '';
        items.forEach(item => {
            const safeItem = JSON.stringify(item).replace(/"/g, '&quot;');
            html += `
                <div class="p-2.5 hover:bg-[#EFE9DF] cursor-pointer u-transition" onclick="selectDestination(${safeItem})">
                    <div class="font-medium text-[#1F1B16] text-[13px]">${item.subdistrict_name || ''}, ${item.city_name || ''}</div>
                    <div class="font-mono text-[11px] text-[#7B7266]">${item.province_name || ''} ${item.postal_code ? '· ' + item.postal_code : ''}</div>
                </div>
            `;
        });
        dropdown.innerHTML = html;
        dropdown.classList.remove('hidden');
    }

    function selectDestination(item) {
        destinationIdInput.value = item.id;
        selectedLabel.textContent = `Tujuan terpilih: ${item.subdistrict_name}, ${item.city_name}, ${item.province_name} (${item.postal_code || '-'})`;
        selectedBadge.classList.remove('hidden');
        dropdown.classList.add('hidden');
        searchInput.value = '';

        const provInput = document.querySelector('input[name="province_name"]');
        const cityInput = document.querySelector('input[name="city_name"]');
        const distInput = document.querySelector('input[name="district_name"]');
        const postInput = document.querySelector('input[name="postal_code"]');

        if (provInput && item.province_name) provInput.value = item.province_name;
        if (cityInput && item.city_name) cityInput.value = item.city_name;
        if (distInput && (item.district_name || item.subdistrict_name)) distInput.value = item.district_name || item.subdistrict_name;
        if (postInput && item.postal_code) postInput.value = item.postal_code;

        fetchLiveCourierRates(item.id);
    }

    function clearSelectedDestination() {
        destinationIdInput.value = '';
        selectedBadge.classList.add('hidden');
        selectedLabel.textContent = '';
    }

    function fetchLiveCourierRates(destinationId) {
        const courierGrid = document.getElementById('courier-grid');
        courierGrid.innerHTML = '<div class="col-span-2 p-6 text-center text-[13px] text-[#7B7266]">Menghitung ongkos kirim</div>';
        fetch('/api/shipping/calculate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                destination_id: destinationId,
                weight_grams: totalWeight
            })
        })
        .then(res => res.json())
        .then(res => {
            if (res.meta && res.meta.code === 200 && res.data) {
                renderCourierOptions(res.data);
            }
        })
        .catch(() => {});
    }

    function renderCourierOptions(couriersMap) {
        const courierGrid = document.getElementById('courier-grid');
        let html = '';
        let isFirst = true;
        let firstCost = 0;

        Object.keys(couriersMap).forEach(code => {
            if (code === 'flat') return;
            const list = couriersMap[code];
            const c = Array.isArray(list) ? list[0] : list;

            if (isFirst) {
                firstCost = parseFloat(c.cost);
            }

            const isChecked = isFirst ? 'checked' : '';
            const cardClass = isFirst
                ? 'border-[1.5px] border-[#5B21E6] bg-[#F7F4EE]'
                : 'border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2]';

            html += `
                <label class="courier-card rounded-[12px] p-4 cursor-pointer u-transition flex flex-col justify-between gap-3 ${cardClass}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="courier_code" value="${code}" ${isChecked} data-cost="${c.cost}" onchange="selectCourier(this)" class="accent-[#5B21E6] shrink-0">
                            <div>
                                <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16] block">${c.name}</span>
                                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] block">${c.service}</span>
                            </div>
                        </div>
                        <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums shrink-0">${c.formatted_cost}</span>
                    </div>
                    <span class="font-mono text-[11px] leading-[16px] text-[#7B7266]">Estimasi ${c.etd}</span>
                </label>
            `;

            isFirst = false;
        });

        courierGrid.innerHTML = html;

        const grandTotal = subtotal + firstCost;
        document.getElementById('summary-shipping').textContent = 'Rp ' + firstCost.toLocaleString('id-ID');
        document.getElementById('summary-grand-total').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
    }

    function autoResolveSavedAddress(query) {
        const clean = query.trim();
        if (clean.length < 3) return;

        fetch(`/api/shipping/destinations?search=${encodeURIComponent(clean)}&limit=1`)
            .then(res => res.json())
            .then(res => {
                if (res.meta && res.meta.code === 200 && Array.isArray(res.data) && res.data.length > 0) {
                    const dest = res.data[0];
                    destinationIdInput.value = dest.id;
                    fetchLiveCourierRates(dest.id);
                }
            })
            .catch(() => {});
    }

    document.addEventListener('DOMContentLoaded', function () {
        const checkedAddress = document.querySelector('input[name="address_id"]:checked');
        if (checkedAddress && checkedAddress.value) {
            const query = checkedAddress.getAttribute('data-query');
            if (query) {
                autoResolveSavedAddress(query);
            }
        }
    });
</script>
@endsection
