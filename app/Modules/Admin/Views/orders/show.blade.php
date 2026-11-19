@extends('admin::layouts.admin')

@section('title', 'Pesanan · ' . $order->order_number)

@section('topbar_actions')
    <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank" class="u-btn u-btn-graphite-secondary h-9 px-4">
        <x-unslop-icon name="printer" class="text-[#171717]" />
        <span>Cetak invoice</span>
    </a>
    <a href="{{ route('admin.orders.index') }}" class="u-btn u-btn-graphite-ghost h-9 px-3">
        <x-unslop-icon name="arrow_left" class="text-[#737373]" />
        <span>Kembali</span>
    </a>
@endsection

@section('content')
@php
    $totalWeight = $order->items->sum(fn ($item) => ((int) $item->weight_grams) * ((int) $item->quantity));
    $addr = is_array($order->shipping_address) ? $order->shipping_address : json_decode($order->shipping_address ?? '[]', true);
    $addr = is_array($addr) ? $addr : [];

    $gatewayLabel = match ($order->payment?->payment_gateway) {
        'manual_transfer' => 'Transfer manual',
        'qrisly' => 'RajaOngkir Qrisly',
        'midtrans' => 'Midtrans',
        default => $order->payment?->payment_gateway ? ucfirst(str_replace('_', ' ', $order->payment->payment_gateway)) : '-',
    };

    $shippingState = $order->shipment?->shipping_status ?? 'pending';
    $shippingDot = match ($shippingState) {
        'in_transit' => ['label' => 'Dalam pengiriman', 'dot' => '#5B21E6', 'text' => '#4C1D95'],
        'delivered' => ['label' => 'Terkirim', 'dot' => '#16A34A', 'text' => '#15803D'],
        'cancelled' => ['label' => 'Dibatalkan', 'dot' => '#DC2626', 'text' => '#B91C1C'],
        default => ['label' => 'Menunggu', 'dot' => '#737373', 'text' => '#737373'],
    };
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Order Summary Header Strip -->
    <section class="u-card-graphite px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-3">
                <span class="font-mono text-[18px] leading-[24px] font-medium text-[#171717] tnum">
                    {{ $order->order_number }}
                </span>
                <x-status-dot :meta="$order->status_dot" :tag="true" />
            </div>
            <p class="text-[13px] leading-[20px] text-[#737373]">
                Dipesan {{ $order->created_at->format('d M Y, H:i:s') }} WIB · {{ $order->user ? $order->user->name : 'Guest' }}@if($order->user && $order->user->email) ({{ $order->user->email }})@endif
            </p>
        </div>

        <div class="sm:text-right space-y-0.5 shrink-0">
            <p class="text-[12px] leading-[16px] text-[#737373]">Total tagihan</p>
            <p class="font-mono text-[20px] leading-[28px] font-medium text-[#171717] tnum">
                {{ $order->formatted_grand_total }}
            </p>
        </div>
    </section>

    <!-- 2:1 Fulfillment Split -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

        <!-- Left Column (2/3): Manifest + Destination -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Manifest Card -->
            <section class="u-card-graphite p-6 space-y-4">
                <div class="pb-3 border-b border-[#E5E5E7] flex items-center justify-between gap-4">
                    <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Manifes barang</h2>
                    <span class="font-mono text-[12px] leading-[16px] text-[#737373] tnum">
                        {{ $order->items->count() }} item · {{ $totalWeight }} g
                    </span>
                </div>

                <div class="divide-y divide-[#E5E5E7]">
                    @foreach($order->items as $item)
                        @php
                            $thumbUrl = $item->product?->primaryImage?->url;
                        @endphp
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-14 h-14 rounded-[8px] bg-[#F4F4F5] border border-[#E5E5E7] overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($thumbUrl)
                                        <img src="{{ $thumbUrl }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                    @else
                                        <x-unslop-icon name="cube" class="text-[#737373]" />
                                    @endif
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <h3 class="text-[14px] leading-[20px] font-medium text-[#171717] truncate">
                                        {{ $item->product_name }}
                                    </h3>
                                    <p class="font-mono text-[12px] leading-[16px] text-[#737373] tnum">
                                        {{ $item->quantity }} unit × {{ $item->formatted_price }} · {{ $item->weight_grams }} g
                                    </p>
                                </div>
                            </div>
                            <span class="font-mono text-[14px] leading-[20px] font-medium text-[#171717] whitespace-nowrap tnum">
                                {{ $item->formatted_subtotal }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-[#E5E5E7] space-y-2">
                    <div class="flex items-center justify-between text-[13px] leading-[20px]">
                        <span class="text-[#525252]">Subtotal produk</span>
                        <span class="font-mono font-medium text-[#171717] tnum">Rp {{ number_format($order->items_total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-[13px] leading-[20px]">
                        <span class="text-[#525252]">
                            Biaya pengiriman{{ $order->shipment ? ' (' . $order->shipment->courier_name . ' ' . $order->shipment->courier_service . ')' : '' }}
                        </span>
                        <span class="font-mono font-medium text-[#171717] tnum">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-3 border-t border-[#E5E5E7] flex items-baseline justify-between">
                        <span class="text-[14px] leading-[20px] font-medium text-[#171717]">Total tagihan</span>
                        <span class="font-mono text-[18px] leading-[24px] font-medium text-[#171717] tnum">{{ $order->formatted_grand_total }}</span>
                    </div>
                </div>
            </section>

            <!-- Destination Card -->
            <section class="u-card-graphite p-6 space-y-4">
                <div class="pb-3 border-b border-[#E5E5E7] flex items-center justify-between gap-4">
                    <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Alamat tujuan</h2>
                    @if($order->shipment)
                        <span class="font-mono text-[12px] leading-[16px] text-[#737373]">
                            {{ $order->shipment->courier_name }} · {{ $order->shipment->courier_service }}
                        </span>
                    @endif
                </div>

                <div class="rounded-[12px] bg-[#F4F4F5] border border-[#E5E5E7] p-4 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[13px] leading-[20px] font-medium text-[#171717]">{{ $addr['recipient_name'] ?? '-' }}</span>
                        <span class="font-mono text-[12px] leading-[16px] text-[#737373]">{{ $addr['phone_number'] ?? '-' }}</span>
                    </div>
                    <p class="text-[13px] leading-[20px] text-[#525252]">
                        {{ $addr['address_line'] ?? '-' }},
                        {{ !empty($addr['district_name']) ? $addr['district_name'] . ', ' : '' }}
                        {{ $addr['city_name'] ?? '-' }},
                        {{ $addr['province_name'] ?? '-' }} {{ $addr['postal_code'] ?? '-' }}
                    </p>
                    @if($order->customer_note)
                        <div class="pt-3 border-t border-[#E5E5E7] text-[12px] leading-[18px] text-[#737373]">
                            Catatan pembeli: "{{ rtrim($order->customer_note, '.') }}"
                        </div>
                    @endif
                </div>
            </section>

        </div>

        <!-- Right Column (1/3): Verification, Shipment & Cancel -->
        <div class="lg:col-span-1 space-y-5">

            <!-- 1. Payment Verification Card -->
            <section class="u-card-graphite p-5 space-y-4">
                <div class="pb-3 border-b border-[#E5E5E7] space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Verifikasi pembayaran</h2>
                        <span class="font-mono text-[11px] leading-[16px] text-[#737373]">{{ $gatewayLabel }}</span>
                    </div>
                    @if($order->payment)
                        <div>
                            <x-status-dot :meta="$order->payment->payment_status_dot" :tag="true" />
                        </div>
                    @endif
                </div>

                @if($order->payment && $order->payment->paid_at)
                    <div class="flex items-center justify-between text-[12px] leading-[16px]">
                        <span class="text-[#737373]">Waktu lunas</span>
                        <span class="font-mono font-medium text-[#171717] tnum">{{ $order->payment->paid_at->format('d/m/Y H:i') }} WIB</span>
                    </div>
                @endif

                @if($order->payment && $order->payment->payment_proof)
                    <div class="space-y-2">
                        <span class="block text-[12px] leading-[16px] font-medium text-[#525252]">Bukti transfer</span>
                        <a
                            href="{{ $order->payment->payment_proof_url }}"
                            target="_blank"
                            title="Buka foto ukuran penuh"
                            class="block w-full h-44 rounded-[12px] overflow-hidden border border-[#E5E5E7] bg-[#F4F4F5] p-1 hover:border-[#D4D4D8] u-transition"
                        >
                            <img src="{{ $order->payment->payment_proof_url }}" alt="Bukti transfer pembayaran" class="w-full h-full object-cover rounded-[8px]">
                        </a>

                        @if($order->payment->payment_status !== 'paid')
                            <form method="POST" action="{{ route('admin.orders.verify', $order->id) }}" class="pt-2">
                                @csrf
                                <button type="submit" class="u-btn u-btn-graphite-primary w-full h-10">
                                    <x-unslop-icon name="check" class="text-white" />
                                    <span>Konfirmasi lunas</span>
                                </button>
                            </form>
                        @endif
                    </div>
                @elseif($order->payment && $order->payment->payment_status !== 'paid')
                    <p class="text-[12px] leading-[18px] text-[#737373]">
                        Belum ada bukti transfer yang diunggah oleh pelanggan
                    </p>
                @endif
            </section>

            <!-- 2. Shipment & Resi Card -->
            <section class="u-card-graphite p-5 space-y-4">
                <div class="pb-3 border-b border-[#E5E5E7] flex items-center justify-between gap-2">
                    <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Pengiriman &amp; resi</h2>
                    <x-status-dot
                        :label="$shippingDot['label']"
                        :dot="$shippingDot['dot']"
                        :text-color="$shippingDot['text']"
                    />
                </div>

                <div class="space-y-2 text-[12px] leading-[16px]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#737373]">Ekspedisi</span>
                        <span class="font-mono font-medium text-[#171717]">{{ $order->shipment ? $order->shipment->courier_name : '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[#737373]">Layanan</span>
                        <span class="font-mono font-medium text-[#171717]">{{ $order->shipment ? $order->shipment->courier_service : '-' }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.orders.ship', $order->id) }}" class="pt-3 border-t border-[#E5E5E7] space-y-3">
                    @csrf
                    <div class="space-y-2">
                        <label for="order-tracking-number" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Nomor resi ekspedisi</label>
                        <input
                            id="order-tracking-number"
                            type="text"
                            name="tracking_number"
                            value="{{ old('tracking_number', $order->shipment ? $order->shipment->tracking_number : '') }}"
                            required
                            placeholder="Contoh: JNE9988776655"
                            class="w-full h-10 px-3 font-mono text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] placeholder:text-[#737373] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                        >
                    </div>

                    <button type="submit" class="u-btn u-btn-graphite-primary w-full h-10">
                        <x-unslop-icon name="truck" class="text-white" />
                        <span>Simpan resi &amp; kirim</span>
                    </button>
                </form>
            </section>

            <!-- 3. Quiet Danger Cancellation Card -->
            @if($order->status !== 'cancelled' && $order->status !== 'completed')
                <section class="u-card-graphite p-5 space-y-3">
                    <p class="text-[12px] leading-[18px] text-[#737373]">
                        Pembatalan otomatis mengembalikan stok produk ke inventaris
                    </p>
                    <form method="POST" action="{{ route('admin.orders.cancel', $order->id) }}" onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan otomatis dikembalikan ke inventaris.')">
                        @csrf
                        <button type="submit" class="u-btn u-btn-graphite-danger w-full h-9">
                            Batalkan pesanan
                        </button>
                    </form>
                </section>
            @endif

        </div>

    </div>
</div>
@endsection
