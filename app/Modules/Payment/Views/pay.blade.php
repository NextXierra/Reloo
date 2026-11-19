@extends('layouts.store')

@section('title', 'Selesaikan Pembayaran: ' . $order->order_number . ' · Reloo')

@section('content')
@php
    $isPaid = $order->payment && $order->payment->payment_status === 'paid';
    $isManual = $order->payment && $order->payment->payment_gateway === 'manual_transfer';
    $statusMeta = $order->status === 'pending_payment'
        ? $order->status_dot
        : ($order->payment ? $order->payment->payment_status_dot : $order->status_dot);
@endphp

<!-- RajaOngkir Qrisly Dynamic QRIS -->
<div class="max-w-[896px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <!-- Centered Header -->
    <div class="pb-6 border-b border-[#E6E0D6] flex flex-col items-center text-center gap-3">
        <x-status-dot :meta="$statusMeta" :tag="true" size="12" />
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            Selesaikan pembayaran
        </h1>
        <p class="font-mono text-[13px] leading-[20px] text-[#7B7266] tabular-nums">
            {{ $order->order_number }}
        </p>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[13px] text-[#B91C1C]">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-[minmax(0,500px)_minmax(0,308px)] justify-between gap-6 items-start">

        <!-- Left: Payment Action Card (500px) -->
        <div class="u-card-warm p-7 space-y-5 text-center">
            <div class="pb-4 border-b border-[#E6E0D6] space-y-1">
                <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                    {{ $isManual ? 'Unggah bukti transfer' : 'Pindai kode QRIS' }}
                </h2>
                <p class="text-[13px] leading-[20px] text-[#7B7266]">
                    {{ $isManual ? 'Kirim foto atau tangkapan layar bukti transfer untuk verifikasi tim kami' : 'Buka aplikasi perbankan atau dompet digital untuk memindai' }}
                </p>
            </div>

            @if($isPaid)
                <div class="p-5 rounded-[12px] bg-[#ECF7F0] border border-[#CFE5D5] text-[#15803D] text-[13px] leading-[20px] space-y-1">
                    <p class="font-medium">Pembayaran berhasil dikonfirmasi</p>
                    <p class="text-[#5E554A]">Pesanan Anda telah diverifikasi dan sedang disiapkan oleh kurator untuk pengiriman.</p>
                </div>
            @elseif($isManual)
                <div class="space-y-4 text-left">
                    <div class="rounded-[12px] bg-[#EFE9DF] border border-[#E6E0D6] p-4 space-y-1 text-[13px]">
                        <span class="text-[12px] text-[#7B7266] block">Total nominal transfer</span>
                        <span class="font-mono text-[22px] leading-[28px] font-medium text-[#1F1B16] tabular-nums block">
                            {{ $order->formatted_grand_total }}
                        </span>
                    </div>

                    @if($order->payment->payment_status === 'waiting_verification')
                        <div class="p-4 rounded-[12px] bg-[#EFEAFE] border border-[#D7C9FA] text-[#5B21E6] text-[13px] leading-[20px]">
                            Bukti pembayaran telah diunggah dan sedang menunggu verifikasi admin.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('payment.manual.upload', $order->order_number) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="payment_proof" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                File bukti transfer (JPG, PNG, maks 2 MB)
                            </label>
                            <input
                                type="file"
                                id="payment_proof"
                                name="payment_proof"
                                accept="image/*"
                                required
                                class="w-full p-2.5 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16]"
                            >
                        </div>
                        <button type="submit" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                            Kirim bukti pembayaran
                        </button>
                    </form>
                </div>
            @else
                @if(!empty($qrisData['qr_image_url']))
                    <div class="flex justify-center">
                        <div class="inline-flex p-4 bg-white border border-[#D5CEC2] rounded-[12px]">
                            <img src="{{ $qrisData['qr_image_url'] }}" alt="QRIS Reloo" class="w-60 h-60 object-contain">
                        </div>
                    </div>
                @endif

                <div class="flex flex-col items-center gap-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-[6px] bg-[#EFE9DF] border border-[#E6E0D6]">
                        <span class="text-[12px] leading-[16px] text-[#7B7266]">Referensi</span>
                        <span class="font-mono text-[12px] leading-[16px] font-medium text-[#1F1B16] tabular-nums">
                            {{ $order->payment->transaction_id ?? $qrisData['history_id'] ?? '-' }}
                        </span>
                    </div>

                    <div class="font-mono text-[28px] leading-[36px] font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($qrisData['amount'] ?? $order->grand_total, 0, ',', '.') }}
                    </div>

                    @if(!empty($qrisData['expiry_time']))
                        <p class="font-mono text-[12px] leading-[16px] text-[#A16207] tabular-nums">
                            Berlaku hingga {{ $qrisData['expiry_time'] }}
                        </p>
                    @endif
                </div>

                <div class="pt-4 border-t border-[#E6E0D6] flex flex-col items-center gap-3">
                    <div class="inline-flex items-center gap-2 text-[12px] leading-[16px] text-[#7B7266]">
                        <x-unslop-icon name="shield_check" :size="16" class="text-[#7B7266]" />
                        <span id="polling-status">Status diperbarui otomatis setelah pembayaran terkonfirmasi</span>
                    </div>

                    <button type="button" onclick="checkPaymentStatusNow()" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                        Periksa status pembayaran
                    </button>
                </div>
            @endif
        </div>

        <!-- Right: Rincian tagihan (308px) -->
        <div class="u-card-warm p-5 space-y-5 md:sticky md:top-24">
            <div class="pb-3 border-b border-[#E6E0D6]">
                <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                    Rincian tagihan
                </h2>
            </div>

            @if($order->items->isNotEmpty())
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden">
                                @if($item->product && $item->product->primaryImage)
                                    <img src="{{ $item->product->primaryImage->url }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover rounded-[4px]">
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-[12px] leading-[16px] font-medium text-[#1F1B16] line-clamp-2">{{ $item->product_name }}</p>
                                <p class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                                    {{ $item->quantity }}&times; {{ $item->formatted_price }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="pt-4 border-t border-[#E6E0D6] space-y-2 text-[12px] leading-[16px]">
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Subtotal</span>
                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($order->items_total, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Ongkos kirim ({{ $order->shipment ? $order->shipment->courier_name : 'Kurir' }})</span>
                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>
                <div class="pt-3 border-t border-[#E6E0D6] flex justify-between items-baseline gap-2">
                    <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Total tagihan</span>
                    <span class="font-mono text-[16px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                        {{ $order->formatted_grand_total }}
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-[#E6E0D6]">
                <a href="{{ route('order.show', $order->order_number) }}" class="u-btn u-btn-warm-secondary h-10 w-full text-[13px]">
                    Lihat detail pesanan
                </a>
            </div>
        </div>

    </div>
</div>

@if($order->payment && $order->payment->payment_gateway === 'qrisly' && $order->payment->payment_status !== 'paid')
<script>
    const checkUrl = "{{ route('api.qris.check', $order->order_number) }}";
    const redirectUrl = "{{ route('order.show', $order->order_number) }}";

    async function checkPaymentStatusNow() {
        const statusEl = document.getElementById('polling-status');
        if (statusEl) statusEl.textContent = 'Memeriksa status pembayaran';

        try {
            const res = await fetch(checkUrl, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();

            if (data.status === 'paid' || data.payment_status === 'paid') {
                if (statusEl) statusEl.textContent = 'Pembayaran terkonfirmasi, mengalihkan ke detail pesanan';
                window.location.href = redirectUrl;
            } else {
                if (statusEl) statusEl.textContent = 'Status diperbarui otomatis setelah pembayaran terkonfirmasi';
            }
        } catch (e) {
            if (statusEl) statusEl.textContent = 'Status diperbarui otomatis setelah pembayaran terkonfirmasi';
        }
    }

    setInterval(checkPaymentStatusNow, 3500);
</script>
@endif
@endsection
