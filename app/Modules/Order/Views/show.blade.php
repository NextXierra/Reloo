@extends('layouts.store')

@section('title', 'Detail Pesanan: ' . $order->order_number . ' · Reloo')

@section('content')
@php
    $idMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $dt = $order->created_at;
    $formattedTxDate = $dt->format('d') . ' ' . ($idMonths[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y, H:i:s') . ' WIB';
    $addr = is_array($order->shipping_address) ? $order->shipping_address : json_decode($order->shipping_address, true);
@endphp

<div class="max-w-[896px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-6">

    <!-- Header -->
    <div class="pb-4 border-b border-[#E6E0D6] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-2">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="text-[13px] leading-[20px] text-[#7B7266] hover:text-[#1F1B16] u-transition">Beranda</a>
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                <a href="{{ route('order.index') }}" class="text-[13px] leading-[20px] text-[#7B7266] hover:text-[#1F1B16] u-transition">Pesanan</a>
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                <span class="font-mono text-[12px] leading-[16px] font-medium text-[#1F1B16] tabular-nums">{{ $order->order_number }}</span>
            </nav>
            <h1 class="font-serif text-[32px] leading-[36px] tracking-[-0.5px] text-[#1F1B16]">
                Detail pesanan
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank" class="u-btn u-btn-warm-secondary h-9 px-4 text-[13px]">
                <x-unslop-icon name="printer" :size="16" />
                <span>Cetak invoice</span>
            </a>
            @if($order->status === 'pending_payment')
                <a href="{{ route('payment.pay', $order->order_number) }}" class="u-btn u-btn-warm-primary h-9 px-4 text-[13px]">
                    Bayar sekarang
                </a>
            @endif
        </div>
    </div>

    <div class="space-y-6">

        <!-- Card 1: Status & Delivery -->
        <div class="u-card-warm p-6 space-y-4">
            <div class="pb-4 border-b border-[#E6E0D6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1">
                    <span class="text-[12px] leading-[16px] text-[#7B7266] block">Status transaksi</span>
                    <x-status-dot :meta="$order->status_dot" size="13" />
                </div>
                <div class="sm:text-right space-y-1">
                    <span class="text-[12px] leading-[16px] text-[#7B7266] block">Waktu transaksi</span>
                    <span class="font-mono text-[13px] leading-[20px] text-[#1F1B16] tabular-nums">{{ $formattedTxDate }}</span>
                </div>
            </div>

            <!-- Shipment Box -->
            <div class="bg-[#EFE9DF] border border-[#E6E0D6] rounded-[12px] p-4 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <span class="text-[12px] leading-[16px] text-[#7B7266] block">Kurir pengiriman</span>
                        <span class="text-[14px] leading-[20px] font-medium text-[#1F1B16]">
                            {{ $order->shipment ? $order->shipment->courier_name : '-' }} &middot; {{ $order->shipment ? $order->shipment->courier_service : '-' }}
                        </span>
                    </div>

                    <div class="sm:text-right space-y-1">
                        <span class="text-[12px] leading-[16px] text-[#7B7266] block">Nomor resi</span>
                        @if($order->shipment && $order->shipment->tracking_number)
                            <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                                    {{ $order->shipment->tracking_number }}
                                </span>
                                <button
                                    type="button"
                                    onclick="copyAwb('{{ $order->shipment->tracking_number }}', this)"
                                    class="u-btn u-btn-warm-secondary h-8 px-3 rounded-[6px] text-[12px] bg-[#FDFBF7]"
                                    title="Salin nomor resi"
                                >
                                    <x-unslop-icon name="copy" :size="16" />
                                    <span class="copy-label">Salin</span>
                                </button>
                                <button
                                    type="button"
                                    onclick="trackCustomerAwb('{{ $order->shipment->courier_code }}', '{{ $order->shipment->tracking_number }}')"
                                    class="u-btn u-btn-warm-primary h-8 px-3 rounded-[6px] text-[12px]"
                                    title="Lacak paket"
                                >
                                    Lacak paket
                                </button>
                            </div>
                        @else
                            <span class="font-mono text-[12px] leading-[16px] text-[#7B7266]">Menunggu input resi kurator</span>
                        @endif
                    </div>
                </div>

                @if($order->shipment && $order->shipment->tracking_number)
                    <div id="customerTrackingBox" class="hidden pt-3 border-t border-[#E6E0D6] space-y-2">
                        <div class="flex justify-between items-center font-mono text-[11px] leading-[16px] text-[#7B7266]">
                            <span>Pelacakan pengiriman ({{ $order->shipment->tracking_number }})</span>
                            <button type="button" onclick="document.getElementById('customerTrackingBox').classList.add('hidden')" class="hover:text-[#1F1B16] cursor-pointer">
                                Tutup
                            </button>
                        </div>
                        <div id="customerTrackingTimeline" class="space-y-2 pt-1 text-[12px] text-[#5E554A]">
                            Memuat status pengiriman
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Card 2: Shipping Address -->
        <div class="u-card-warm p-6 space-y-4">
            <div class="pb-3 border-b border-[#E6E0D6]">
                <h2 class="font-serif text-[20px] leading-[24px] text-[#1F1B16]">
                    Alamat penerima
                </h2>
            </div>

            <div class="bg-[#F7F4EE] border border-[#E6E0D6] rounded-[12px] p-4 space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">{{ $addr['recipient_name'] ?? '-' }}</span>
                    <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">{{ $addr['phone_number'] ?? '-' }}</span>
                </div>
                <p class="text-[13px] leading-[20px] text-[#5E554A]">
                    {{ $addr['address_line'] ?? '-' }},
                    {{ !empty($addr['district_name']) ? $addr['district_name'] . ', ' : '' }}
                    {{ $addr['city_name'] ?? '-' }},
                    {{ $addr['province_name'] ?? '-' }} {{ $addr['postal_code'] ?? '-' }}
                </p>
                @if($order->customer_note)
                    <div class="pt-2 border-t border-[#E6E0D6] text-[12px] leading-[18px] text-[#7B7266]">
                        Catatan: "{{ $order->customer_note }}"
                    </div>
                @endif
            </div>
        </div>

        <!-- Card 3: Order Items & Totals -->
        <div class="u-card-warm p-6">
            <div class="pb-3 border-b border-[#E6E0D6]">
                <h2 class="font-serif text-[20px] leading-[24px] text-[#1F1B16]">
                    Barang yang dipesan
                </h2>
            </div>

            <div class="divide-y divide-[#E6E0D6]">
                @foreach($order->items as $item)
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-[52px] h-[52px] rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden">
                                @if($item->product && $item->product->primaryImage)
                                    <img src="{{ $item->product->primaryImage->url }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover rounded-[4px]">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-[14px] leading-[20px] font-medium text-[#1F1B16] truncate">{{ $item->product_name }}</h3>
                                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                                    {{ $item->quantity }}&times; {{ $item->formatted_price }} &middot; {{ number_format($item->weight_grams, 0, ',', '.') }} g
                                </span>
                            </div>
                        </div>
                        <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums shrink-0">
                            {{ $item->formatted_subtotal }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-[#E6E0D6] space-y-2 text-[13px] leading-[20px]">
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Subtotal produk</span>
                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($order->items_total, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Biaya pengiriman</span>
                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>
                <div class="pt-3 border-t border-[#E6E0D6] flex justify-between items-baseline gap-2">
                    <span class="text-[14px] leading-[20px] font-medium text-[#1F1B16]">Total tagihan</span>
                    <span class="font-mono text-[20px] leading-[24px] font-medium text-[#1F1B16] tabular-nums">
                        {{ $order->formatted_grand_total }}
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function copyAwb(text, btn) {
    if (!navigator.clipboard) return;
    navigator.clipboard.writeText(text).then(() => {
        const label = btn ? btn.querySelector('.copy-label') : null;
        if (label) {
            label.textContent = 'Tersalin';
            setTimeout(() => {
                label.textContent = 'Salin';
            }, 2000);
        }
    }).catch(() => {});
}

function trackCustomerAwb(courier, awb) {
    const box = document.getElementById('customerTrackingBox');
    const timelineEl = document.getElementById('customerTrackingTimeline');
    if (!box || !timelineEl) return;

    box.classList.remove('hidden');
    timelineEl.innerHTML = '<span class="text-[#7B7266] text-[12px]">Menghubungi server logistik kurir</span>';

    fetch('/api/shipping/track', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ courier: courier || 'jne', awb: awb })
    })
    .then(r => r.json())
    .then(res => {
        if ((res.meta && res.meta.code === 200) || (res.status === 'success')) {
            const data = res.data || {};
            const history = data.manifest || data.history || data.timeline || [];
            if (Array.isArray(history) && history.length > 0) {
                let html = '<div class="space-y-2 mt-2">';
                history.forEach(item => {
                    const date = item.manifest_date || item.date || item.created_at || '';
                    const desc = item.manifest_description || item.description || item.note || '';
                    const city = item.city_name || '';
                    html += `
                        <div class="border-l-2 border-[#5B21E6] pl-3 py-0.5 text-[12px]">
                            <div class="font-mono text-[11px] text-[#7B7266]">${date} ${city ? '· ' + city : ''}</div>
                            <div class="text-[#1F1B16]">${desc}</div>
                        </div>
                    `;
                });
                html += '</div>';
                timelineEl.innerHTML = html;
            } else {
                timelineEl.innerHTML = '<div class="text-[12px] text-[#7B7266]">Resi valid, namun paket belum memiliki checkpoint pergerakan terbaru di kurir.</div>';
            }
        } else {
            timelineEl.innerHTML = `<div class="text-[12px] text-[#B91C1C]">${(res.meta ? res.meta.message : res.message) || 'Status resi belum dapat diakses'}</div>`;
        }
    })
    .catch(() => {
        timelineEl.innerHTML = '<div class="text-[12px] text-[#B91C1C]">Koneksi ke sistem pelacakan terputus, coba kembali sesaat lagi</div>';
    });
}
</script>
@endsection
