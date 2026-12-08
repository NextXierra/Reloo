@php
    $address = $order->shipping_address ?? [];
    $history = array_reverse($order->shipment?->mock_tracking_history ?? []);
@endphp

<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col gap-4 border-b border-[#E6E0D6] pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-2" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
                <span class="text-[#D5CEC2]">/</span>
                <a href="{{ route('orders.index') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Pesanan Saya</a>
                <span class="text-[#D5CEC2]">/</span>
                <span class="text-[#1F1B16] font-medium">{{ $order->order_number }}</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-serif text-[32px] leading-[38px] text-[#1F1B16]">Detail pesanan</h1>
                <x-status-dot :meta="$order->status->statusMeta()" :tag="true" :size="13" />
            </div>
            <p class="mt-1 font-mono text-[13px] text-[#5E554A]">
                {{ $order->order_number }} · {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($order->status === \App\Enums\OrderStatus::PendingPayment)
                <a href="{{ route('payment.show', $order) }}" wire:navigate class="u-btn u-btn-accent min-h-[44px] px-4">
                    <span>Lanjutkan pembayaran</span>
                </a>
            @endif

            @if($order->status === \App\Enums\OrderStatus::Shipped)
                <button
                    type="button"
                    wire:click="confirmReceived"
                    wire:loading.attr="disabled"
                    class="u-btn u-btn-warm-primary min-h-[44px] px-4"
                >
                    <x-unslop-icon name="check" size="15" />
                    <span>Konfirmasi pesanan diterima</span>
                </button>
            @endif

            <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="u-btn u-btn-warm-secondary min-h-[44px] px-4">
                <x-unslop-icon name="download" size="15" />
                <span>Unduh invoice PDF</span>
            </a>
        </div>
    </div>

    @if($feedback)
        <div class="rounded-[12px] border border-[#CFE5D5] bg-[#ECF7F0] px-4 py-3 text-[13px] text-[#15803D]">
            {{ $feedback }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left Column: Items & Tracking Timeline --}}
        <div class="lg:col-span-7 space-y-6">
            {{-- Items --}}
            <section class="u-card-warm p-6 space-y-4">
                <h2 class="font-serif text-[22px] text-[#1F1B16]">Produk yang dibeli</h2>

                <div class="divide-y divide-[#E6E0D6]">
                    @foreach($order->items as $item)
                        <div class="flex items-start justify-between gap-4 py-3.5 text-[13px]">
                            <div class="space-y-1">
                                @if($item->product)
                                    <a href="{{ route('products.show', $item->product) }}" wire:navigate class="font-medium text-[#1F1B16] hover:underline">
                                        {{ $item->product_name }}
                                    </a>
                                @else
                                    <p class="font-medium text-[#1F1B16]">{{ $item->product_name }}</p>
                                @endif
                                <p class="font-mono text-[12px] text-[#7B7266]">
                                    {{ $item->product_sku ?? '-' }} · {{ $item->quantity }} unit &times; Rp {{ number_format($item->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="shrink-0 font-mono tnum font-medium text-[#1F1B16]">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-2 border-t border-[#E6E0D6] pt-4 text-[13px]">
                    <div class="flex items-center justify-between text-[#5E554A]">
                        <span>Subtotal produk</span>
                        <span class="font-mono tnum text-[#1F1B16]">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[#5E554A]">
                        <span>Ongkos kirim</span>
                        <span class="font-mono tnum text-[#1F1B16]">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-[#E6E0D6] pt-2.5">
                        <span class="font-medium text-[#1F1B16]">Total tagihan</span>
                        <span class="font-mono tnum text-[17px] font-medium text-[#1F1B16]">{{ $order->formattedTotal() }}</span>
                    </div>
                </div>
            </section>

            {{-- Shipment & Mock Tracking Timeline --}}
            <section class="u-card-warm p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-serif text-[22px] text-[#1F1B16]">Lacak pengiriman</h2>
                    @if($order->shipment)
                        <x-status-dot :meta="$order->shipment->status->statusMeta()" :tag="true" />
                    @endif
                </div>

                @if($order->shipment)
                    <div class="grid grid-cols-1 gap-3 rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 sm:grid-cols-2 text-[13px]">
                        <div>
                            <p class="text-[12px] text-[#7B7266]">Kurir</p>
                            <p class="mt-0.5 font-medium text-[#1F1B16]">{{ $order->shipment->courierLabel() }}</p>
                        </div>
                        <div>
                            <p class="text-[12px] text-[#7B7266]">Nomor resi (AWB)</p>
                            <p class="mt-0.5 font-mono font-medium text-[#1F1B16]">{{ $order->shipment->tracking_number ?? 'Belum diterbitkan' }}</p>
                        </div>
                    </div>
                @endif

                @if($history !== [])
                    <ol class="relative ml-2 space-y-4 border-l border-[#E6E0D6] pl-5 pt-1">
                        @foreach($history as $idx => $entry)
                            <li class="relative">
                                <span @class([
                                    'absolute -left-[25px] top-1.5 h-2.5 w-2.5 rounded-full border-2 border-[#FDFBF7]',
                                    'bg-[#5B21E6]' => $idx === 0,
                                    'bg-[#D5CEC2]' => $idx > 0,
                                ])></span>
                                <p class="text-[13px] font-medium text-[#1F1B16]">{{ $entry['label'] ?? '-' }}</p>
                                @if(! empty($entry['note']))
                                    <p class="text-[13px] text-[#5E554A]">{{ $entry['note'] }}</p>
                                @endif
                                @if(! empty($entry['at']))
                                    <p class="mt-0.5 font-mono text-[11px] text-[#7B7266]">
                                        {{ \Illuminate\Support\Carbon::parse($entry['at'])->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                    </p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="text-[13px] text-[#7B7266]">Belum ada riwayat pelacakan untuk pesanan ini</p>
                @endif
            </section>
        </div>

        {{-- Right Column: Address & Payment Info --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Shipping Address --}}
            <section class="u-card-warm p-6 space-y-3">
                <h2 class="font-serif text-[20px] text-[#1F1B16]">Alamat pengiriman</h2>
                <div class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 text-[13px] space-y-1">
                    <p class="font-medium text-[#1F1B16]">{{ $address['recipient_name'] ?? '-' }}</p>
                    <p class="font-mono text-[12px] text-[#5E554A]">{{ $address['phone_number'] ?? '-' }}</p>
                    <p class="text-[#5E554A] leading-relaxed">
                        {{ $address['address_line'] ?? '' }}, {{ $address['district_name'] ?? '' }}, {{ $address['city_name'] ?? '' }}, {{ $address['province_name'] ?? '' }} {{ $address['postal_code'] ?? '' }}
                    </p>
                </div>

                @if($order->customer_note)
                    <div class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-3.5 text-[13px]">
                        <p class="text-[12px] font-medium text-[#7B7266]">Catatan pembeli</p>
                        <p class="mt-1 text-[#1F1B16]">{{ $order->customer_note }}</p>
                    </div>
                @endif
            </section>

            {{-- Payment & Proof Preview --}}
            <section class="u-card-warm p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-serif text-[20px] text-[#1F1B16]">Pembayaran</h2>
                    @if($order->payment)
                        <x-status-dot :meta="$order->payment->status->statusMeta()" :tag="true" />
                    @endif
                </div>

                @if($order->payment)
                    <div class="space-y-2 text-[13px]">
                        <div class="flex justify-between gap-2">
                            <span class="text-[#7B7266]">Metode</span>
                            <span class="font-medium text-[#1F1B16]">
                                {{ $order->payment->payment_method === 'mock_bank_transfer' ? 'Mock Bank Transfer' : 'Mock QRIS (Instant)' }}
                            </span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-[#7B7266]">ID transaksi</span>
                            <span class="font-mono text-[#1F1B16]">{{ $order->payment->transaction_id ?? '-' }}</span>
                        </div>
                        @if($order->payment->paid_at)
                            <div class="flex justify-between gap-2">
                                <span class="text-[#7B7266]">Waktu bayar</span>
                                <span class="font-mono text-[#1F1B16]">
                                    {{ $order->payment->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                </span>
                            </div>
                        @endif
                    </div>

                    @if($order->payment->proofUrl())
                        <div class="border-t border-[#E6E0D6] pt-3 space-y-2">
                            <p class="text-[12px] font-medium text-[#7B7266]">Bukti transfer</p>
                            <a href="{{ $order->payment->proofUrl() }}" target="_blank" class="block overflow-hidden rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-2">
                                <img src="{{ $order->payment->proofUrl() }}" alt="Bukti transfer {{ $order->order_number }}" class="max-h-56 w-auto mx-auto rounded-[8px] object-contain" />
                            </a>
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
</div>
