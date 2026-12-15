<div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <div class="pb-4 border-b border-[#E6E0D6]">
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            Checkout pesanan
        </h1>
    </div>

    @if(! $showAddressForm)
        <div class="hidden" wire:poll.visible.10s></div>
    @endif

    @if($errorMessage)
        <div class="p-4 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[13px] text-[#B91C1C]">
            {{ $errorMessage }}
        </div>
    @endif

    @if($hasStockIssues)
        @php
            $issueItems = $unavailableItems->merge($insufficientItems);
        @endphp
        <div class="rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] p-4 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1">
                    <p class="text-[13px] leading-[20px] font-medium text-[#B91C1C]">
                        @if($unavailableItems->isNotEmpty())
                            Ada barang dengan stok habis di keranjang
                        @else
                            Stok beberapa barang berubah
                        @endif
                    </p>
                    <ul class="space-y-1 text-[12px] leading-[18px] text-[#5E554A]">
                        @foreach($issueItems as $issueItem)
                            <li>
                                <span class="font-medium text-[#1F1B16]">{{ $issueItem->product?->name ?? 'Produk tidak tersedia' }}</span>
                                &mdash; {{ $issueItem->stockIssueMessage() }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if($unavailableItems->isNotEmpty())
                        <button type="button" wire:click="removeUnavailableItems" class="u-btn u-btn-warm-danger h-9 px-3.5 text-[12px]">
                            Hapus barang habis
                        </button>
                    @endif
                    @if($insufficientItems->isNotEmpty())
                        <button type="button" wire:click="syncStockQuantities" class="u-btn u-btn-warm-secondary h-9 px-3.5 text-[12px]">
                            Sesuaikan jumlah
                        </button>
                    @endif
                    <a href="{{ route('cart') }}" wire:navigate class="u-btn u-btn-warm-secondary h-9 px-3.5 text-[12px]">
                        Kembali ke keranjang
                    </a>
                </div>
            </div>
        </div>
    @endif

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
                    <div class="space-y-3">
                        @foreach($addresses as $addr)
                            @php $isSelected = ! $showAddressForm && $selectedAddressId === $addr->id; @endphp
                            <label
                                wire:key="checkout-addr-{{ $addr->id }}"
                                wire:click="selectAddress({{ $addr->id }})"
                                class="block rounded-[12px] p-4 cursor-pointer u-transition {{ $isSelected ? 'border-[1.5px] border-[#5B21E6] bg-[#F7F4EE]' : 'border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2]' }}"
                            >
                                <div class="flex items-start gap-3">
                                    <span class="mt-1 w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isSelected ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                        @if($isSelected)
                                            <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                        @endif
                                    </span>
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

                        <button
                            type="button"
                            wire:click="openAddressForm"
                            class="w-full text-left block rounded-[12px] p-4 cursor-pointer u-transition {{ $showAddressForm ? 'border-[1.5px] border-[#5B21E6] bg-[#F7F4EE]' : 'border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2]' }}"
                        >
                            <div class="flex items-center gap-3">
                                <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $showAddressForm ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                    @if($showAddressForm)
                                        <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                    @endif
                                </span>
                                <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Tambah alamat pengiriman baru</span>
                            </div>
                        </button>
                    </div>
                @endif

                @if($showAddressForm)
                    <form wire:submit="saveInlineAddress" class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Nama penerima</label>
                            <input type="text" wire:model="recipientName" placeholder="Nama penerima paket" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition" />
                            @error('recipientName') <p class="mt-1 font-mono text-[11px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Nomor WhatsApp</label>
                            <input type="tel" wire:model="phoneNumber" placeholder="08xxxxxxxxxx" class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] font-mono text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition" />
                            @error('phoneNumber') <p class="mt-1 font-mono text-[11px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">Alamat lengkap</label>
                            <textarea wire:model="addressLine" rows="2" placeholder="Jl. Sudirman Kav. 52, RT 01/RW 03" class="w-full px-3 py-2.5 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"></textarea>
                            @error('addressLine') <p class="mt-1 font-mono text-[11px] text-[#B91C1C]">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <x-location-fields prefix="checkout" focus-border="focus:border-[#1F1B16]" :required="false" />
                        </div>

                        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-1">
                            @if($addresses->isNotEmpty())
                                <button type="button" wire:click="$set('showAddressForm', false)" class="u-btn u-btn-warm-secondary h-10 px-4 text-[13px]">
                                    Batal
                                </button>
                            @endif
                            <button type="submit" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                                Simpan alamat
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- 02 Layanan kurir -->
            <div class="u-card-warm p-6 space-y-5">
                <div class="pb-3 border-b border-[#E6E0D6] flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-[12px] leading-[16px] font-medium px-2 py-1 rounded-[6px] bg-[#EFEAFE] border border-[#D7C9FA] text-[#5B21E6] tabular-nums">02</span>
                        <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">Layanan kurir</h2>
                    </div>
                    <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">
                        Berat {{ number_format($totalWeightGrams, 0, ',', '.') }} g
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($rates as $rate)
                        @php $isCourier = $selectedShippingKey === $rate['key']; @endphp
                        <label
                            wire:key="rate-{{ $rate['key'] }}"
                            class="rounded-[12px] p-4 cursor-pointer u-transition flex flex-col justify-between gap-3 {{ $isCourier ? 'border-[1.5px] border-[#5B21E6] bg-[#F7F4EE]' : 'border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2]' }}"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        wire:model.live="selectedShippingKey"
                                        value="{{ $rate['key'] }}"
                                        class="sr-only"
                                    />
                                    <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isCourier ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                        @if($isCourier)
                                            <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                        @endif
                                    </span>
                                    <div>
                                        <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16] block">{{ $rate['label'] }}</span>
                                        <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] block">{{ $rate['courier_service'] }}</span>
                                    </div>
                                </div>
                                <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums shrink-0">{{ $rate['formatted_cost'] }}</span>
                            </div>
                            <span class="font-mono text-[11px] leading-[16px] text-[#7B7266]">Estimasi {{ $rate['etd'] }}</span>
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
                    @foreach($paymentMethods as $methodKey => $methodLabel)
                        @php
                            $isPay = $paymentMethod === $methodKey;
                            $isQris = $methodKey === 'qris';
                            $badge = match ($methodKey) {
                                'qris' => 'QRIS',
                                'va_bca' => 'BCA',
                                'va_briva' => 'BRI',
                                'va_mandiri' => 'MANDIRI',
                                'va_bni' => 'BNI',
                                default => 'PAY',
                            };
                            $subtitle = $isQris
                                ? 'Scan QR lewat BCA Mobile, Livin\', BRImo, GoPay, OVO, DANA, atau ShopeePay'
                                : 'Nomor Virtual Account diterbitkan otomatis dan terverifikasi instan';
                        @endphp
                        <label
                            wire:key="pay-method-{{ $methodKey }}"
                            class="block rounded-[12px] p-4 cursor-pointer u-transition {{ $isPay ? 'border-[1.5px] border-[#5B21E6] bg-[#F7F4EE]' : 'border border-[#E6E0D6] bg-[#FDFBF7] hover:border-[#D5CEC2]' }}"
                        >
                            <div class="flex items-start gap-3">
                                <input
                                    type="radio"
                                    wire:model.live="paymentMethod"
                                    value="{{ $methodKey }}"
                                    class="sr-only"
                                />
                                <span class="mt-0.5 w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isPay ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                    @if($isPay)
                                        <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                    @endif
                                </span>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">
                                            {{ $methodLabel }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-[6px] bg-[#EFE9DF] border border-[#E6E0D6] font-mono text-[11px] leading-[16px] font-medium text-[#1F1B16] shrink-0">
                                            {{ $badge }}
                                        </span>
                                    </div>
                                    <p class="text-[12px] leading-[18px] text-[#7B7266]">
                                        {{ $subtitle }}
                                    </p>
                                    @if($isQris)
                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            @foreach(['BCA', 'Mandiri', 'BRI', 'GoPay', 'OVO', 'DANA', 'ShopeePay'] as $channel)
                                                <span class="px-2 py-0.5 rounded-[6px] bg-[#FDFBF7] border border-[#E6E0D6] text-[11px] leading-[16px] text-[#5E554A]">{{ $channel }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </label>
                    @endforeach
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
                        wire:model="customerNote"
                        rows="2"
                        placeholder="Contoh: lapisi bubble wrap ekstra untuk kotak sepatu"
                        class="w-full p-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] leading-[20px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                    ></textarea>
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
                        @php
                            $status = $item->availabilityStatus();
                            $isUnavailable = $item->isUnavailable();
                            $isInsufficient = $status === \App\Models\CartItem::STATUS_INSUFFICIENT_STOCK;
                        @endphp
                        @if($item->product)
                            <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0 {{ $isUnavailable ? 'opacity-60' : '' }}">
                                <div class="w-11 h-11 rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden">
                                    @if($item->product->primaryImageUrl())
                                        <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded-[4px] {{ $isUnavailable ? 'grayscale' : '' }}" />
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <h4 class="text-[13px] leading-[16px] font-medium text-[#1F1B16] truncate">
                                        {{ $item->product->name }}
                                    </h4>
                                    <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums block">
                                        {{ $item->quantity }}&times; {{ $item->product->formattedPrice() }}
                                    </span>
                                    @if($isUnavailable)
                                        <x-status-dot
                                            :label="$status === \App\Models\CartItem::STATUS_OUT_OF_STOCK ? 'Stok habis' : 'Tidak tersedia'"
                                            dot="#DC2626"
                                            textColor="#B91C1C"
                                            bg="#FDF0F0"
                                            border="#EACACA"
                                            :tag="true"
                                        />
                                    @elseif($isInsufficient)
                                        <x-status-dot
                                            :label="'Stok tersisa ' . $item->product->stock . ' unit'"
                                            dot="#A16207"
                                            textColor="#A16207"
                                            bg="#FDF6E7"
                                            border="#EAD7B0"
                                            :tag="true"
                                        />
                                    @endif
                                </div>
                                <span class="font-mono text-[12px] leading-[16px] font-medium text-[#1F1B16] tabular-nums shrink-0 {{ $isUnavailable ? 'line-through text-[#7B7266]' : '' }}">
                                    Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @else
                            <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0 opacity-60">
                                <span class="text-[12px] leading-[16px] text-[#B91C1C]">Produk tidak tersedia</span>
                                <x-status-dot
                                    label="Tidak tersedia"
                                    dot="#DC2626"
                                    textColor="#B91C1C"
                                    bg="#FDF0F0"
                                    border="#EACACA"
                                    :tag="true"
                                />
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="pt-4 border-t border-[#E6E0D6] space-y-2 text-[13px] leading-[20px]">
                    <div class="flex justify-between gap-2 text-[#5E554A]">
                        <span>Subtotal barang ({{ $items->sum('quantity') }})</span>
                        <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between gap-2 text-[#5E554A]">
                        <span>Ongkos kirim</span>
                        <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                            Rp {{ number_format($shippingCost, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="pt-3 border-t border-[#E6E0D6] flex justify-between items-baseline gap-2">
                        <span class="text-[13px] font-medium text-[#1F1B16]">Total pembayaran</span>
                        <span class="font-mono text-[22px] leading-[28px] font-medium text-[#1F1B16] tabular-nums">
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <button
                    type="button"
                    wire:click="placeOrder"
                    wire:loading.attr="disabled"
                    @disabled($hasStockIssues)
                    class="u-btn u-btn-warm-primary h-11 w-full text-[14px] {{ $hasStockIssues ? 'opacity-50 cursor-not-allowed' : '' }}"
                >
                    Konfirmasi dan bayar
                </button>

                @if($hasStockIssues)
                    <p class="text-[12px] leading-[16px] text-[#B91C1C] text-center">
                        Hapus atau sesuaikan barang bermasalah sebelum membayar
                    </p>
                @endif
            </div>
        </div>

    </div>
</div>
