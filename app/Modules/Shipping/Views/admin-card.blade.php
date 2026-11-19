@php
    $shipment = $order->shipment;
    $hasDeliveryOrder = $shipment && !empty($shipment->delivery_order_no);
    $pickupStatus = $shipment?->pickup_status;

    if (!$hasDeliveryOrder) {
        $komerceStatus = [
            'label' => 'Belum disubmit',
            'dot' => '#737373',
            'text' => '#525252',
            'bg' => '#F4F4F5',
            'border' => '#E5E5E7',
        ];
    } elseif ($pickupStatus === 'scheduled') {
        $komerceStatus = [
            'label' => 'Pickup terjadwal',
            'dot' => '#5B21E6',
            'text' => '#4C1D95',
            'bg' => '#F1ECFE',
            'border' => '#DDD6FE',
        ];
    } elseif ($shipment->shipping_status === 'in_transit') {
        $komerceStatus = [
            'label' => 'Sedang dikirim',
            'dot' => '#5B21E6',
            'text' => '#4C1D95',
            'bg' => '#F1ECFE',
            'border' => '#DDD6FE',
        ];
    } elseif ($shipment->shipping_status === 'delivered') {
        $komerceStatus = [
            'label' => 'Terkirim',
            'dot' => '#16A34A',
            'text' => '#15803D',
            'bg' => '#ECFDF3',
            'border' => '#BBF7D0',
        ];
    } elseif ($pickupStatus === 'cancelled' || $shipment->shipping_status === 'cancelled') {
        $komerceStatus = [
            'label' => 'Dibatalkan',
            'dot' => '#DC2626',
            'text' => '#B91C1C',
            'bg' => '#FEF2F2',
            'border' => '#FECACA',
        ];
    } else {
        $komerceStatus = [
            'label' => 'Order dibuat',
            'dot' => '#B45309',
            'text' => '#92400E',
            'bg' => '#FFFBEB',
            'border' => '#FDE68A',
        ];
    }
@endphp

<div class="u-card-graphite p-6 space-y-4">
    <div class="pb-3 border-b border-[#E5E5E7] flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 min-w-0">
            <x-unslop-icon name="truck" class="text-[#171717]" />
            <h3 class="text-[14px] leading-[20px] font-medium text-[#171717] truncate">Komerce Delivery</h3>
        </div>

        <x-status-dot
            :label="$komerceStatus['label']"
            :dot="$komerceStatus['dot']"
            :text-color="$komerceStatus['text']"
            :bg="$komerceStatus['bg']"
            :border="$komerceStatus['border']"
            :tag="true"
        />
    </div>

    @if(!$hasDeliveryOrder)
        <!-- State A: Create Order in Komerce -->
        <p class="text-[13px] leading-[20px] text-[#525252]">
            Pesanan ini belum disinkronkan ke gateway Komerce Delivery. Buat order pengiriman untuk meneruskan data ekspedisi dan menerima nomor delivery otomatis
        </p>

        <form method="POST" action="{{ route('admin.shipping.store', $order->id) }}">
            @csrf
            <button type="submit" class="u-btn u-btn-graphite-primary w-full h-10">
                <x-unslop-icon name="plus" class="text-white" />
                <span>Submit ke Komerce Delivery</span>
            </button>
        </form>
    @else
        <!-- State B: Delivery Order Details -->
        <div class="rounded-[12px] bg-[#F4F4F5] border border-[#E5E5E7] p-4 text-[12px] leading-[16px] space-y-2">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[#737373]">No. delivery Komerce</span>
                <span class="font-mono font-medium text-[#171717] tnum">{{ $shipment->delivery_order_no }}</span>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[#737373]">Kurir &amp; layanan</span>
                <span class="font-mono font-medium text-[#171717]">{{ strtoupper($shipment->courier_code) }} · {{ $shipment->courier_service }}</span>
            </div>
            @if($shipment->tracking_number)
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-[#E5E5E7]">
                    <span class="text-[#737373]">Nomor resi (AWB)</span>
                    <span class="font-mono font-medium text-[#16A34A] tnum">{{ $shipment->tracking_number }}</span>
                </div>
            @endif
            @if($shipment->pickup_time)
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-[#E5E5E7]">
                    <span class="text-[#737373]">Jadwal pickup</span>
                    <span class="font-mono text-[#171717] tnum">{{ $shipment->pickup_time->format('d/m/Y H:i') }} ({{ $shipment->pickup_vehicle ?: 'Motor' }})</span>
                </div>
            @endif
        </div>

        <!-- Schedule Pickup -->
        @if($pickupStatus !== 'scheduled' && $shipment->shipping_status !== 'delivered' && $shipment->shipping_status !== 'cancelled')
            <form method="POST" action="{{ route('admin.shipping.pickup', $order->id) }}" class="p-4 bg-[#FFFFFF] rounded-[12px] border border-[#E5E5E7] space-y-3">
                @csrf
                <div class="text-[13px] leading-[20px] font-medium text-[#171717]">Jadwalkan penjemputan</div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label for="pickup-date" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Tanggal pickup</label>
                        <input
                            id="pickup-date"
                            type="date"
                            name="pickup_date"
                            value="{{ date('Y-m-d') }}"
                            required
                            class="w-full h-9 px-2.5 font-mono text-[12px] leading-[16px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition tnum"
                        >
                    </div>
                    <div class="space-y-1.5">
                        <label for="pickup-time" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Waktu</label>
                        <input
                            id="pickup-time"
                            type="time"
                            name="pickup_time"
                            value="14:00"
                            required
                            class="w-full h-9 px-2.5 font-mono text-[12px] leading-[16px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition tnum"
                        >
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="pickup-vehicle" class="block text-[12px] leading-[16px] font-medium text-[#525252]">Kendaraan penjemput</label>
                    <select
                        id="pickup-vehicle"
                        name="pickup_vehicle"
                        class="w-full h-9 px-2.5 text-[12px] leading-[16px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
                    >
                        <option value="Motor">Motor (paket kecil / sedang)</option>
                        <option value="Mobil">Mobil (paket banyak / sedang)</option>
                        <option value="Truk">Truk (kargo besar)</option>
                    </select>
                </div>

                <button type="submit" class="u-btn u-btn-graphite-primary w-full h-9">
                    Konfirmasi request pickup
                </button>
            </form>
        @endif

        <!-- Thermal Label & Live Tracking -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <a href="{{ route('admin.shipping.label', $order->id) }}" target="_blank" class="u-btn u-btn-graphite-secondary h-9 px-3 text-[12px]">
                <x-unslop-icon name="printer" class="text-[#171717]" />
                <span>Label thermal</span>
            </a>

            @if($shipment->tracking_number)
                <button type="button" onclick="loadLiveTracking('{{ route('admin.shipping.track', $order->id) }}')" class="u-btn u-btn-graphite-secondary h-9 px-3 text-[12px]">
                    <x-unslop-icon name="map" class="text-[#171717]" />
                    <span>Lacak resi</span>
                </button>
            @endif
        </div>

        <!-- Live Tracking Container -->
        <div id="trackingContainer" class="hidden p-4 bg-[#F4F4F5] rounded-[12px] border border-[#E5E5E7] text-[12px] leading-[18px] space-y-2">
            <div class="flex items-center justify-between pb-2 border-b border-[#E5E5E7]">
                <span class="font-medium text-[#171717]">Riwayat pelacakan resi</span>
                <button type="button" onclick="document.getElementById('trackingContainer').classList.add('hidden')" class="inline-flex items-center gap-1 text-[#737373] hover:text-[#171717] u-transition cursor-pointer">
                    <x-unslop-icon name="x" />
                    <span>Tutup</span>
                </button>
            </div>
            <div id="trackingContent" class="space-y-2 pt-1 text-[#525252]">
                Memuat data pelacakan
            </div>
        </div>

        <!-- Cancel Komerce Delivery Order -->
        @if($shipment->shipping_status !== 'delivered' && $shipment->shipping_status !== 'cancelled' && $pickupStatus !== 'cancelled')
            <form method="POST" action="{{ route('admin.shipping.cancel', $order->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan pengiriman Komerce ini?')" class="pt-3 border-t border-[#E5E5E7]">
                @csrf
                <button type="submit" class="w-full h-8 rounded-[8px] text-[12px] leading-[16px] font-medium text-[#DC2626] hover:bg-[#FEF2F2] border border-transparent hover:border-[#FECACA] u-transition cursor-pointer">
                    Batalkan delivery order Komerce
                </button>
            </form>
        @endif
    @endif
</div>

<script>
function loadLiveTracking(url) {
    const container = document.getElementById('trackingContainer');
    const content = document.getElementById('trackingContent');
    container.classList.remove('hidden');
    content.innerHTML = '<span class="text-[#737373]">Menghubungi gateway kurir</span>';

    fetch(url)
        .then(res => res.json())
        .then(res => {
            if (res.status === 'success' && res.data) {
                let html = '<div class="space-y-2">';
                const timeline = res.data.manifest || res.data.history || res.data.timeline || [];
                if (Array.isArray(timeline) && timeline.length > 0) {
                    timeline.forEach(step => {
                        const date = step.manifest_date || step.date || step.created_at || '';
                        const desc = step.manifest_description || step.description || step.note || '';
                        const city = step.city_name || '';
                        html += `
                            <div class="border-l-2 border-[#171717] pl-3 text-[12px] leading-[18px]">
                                <div class="font-mono text-[11px] text-[#737373]">${date} ${city ? '(' + city + ')' : ''}</div>
                                <div class="text-[#171717] font-medium">${desc}</div>
                            </div>
                        `;
                    });
                } else {
                    html += '<div class="text-[12px] text-[#737373]">Belum ada riwayat pergerakan paket tercatat di gateway kurir</div>';
                }
                html += '</div>';
                content.innerHTML = html;
            } else {
                content.innerHTML = `<span class="text-[#DC2626] text-[12px]">${res.message || 'Resi belum tercatat di sistem gateway'}</span>`;
            }
        })
        .catch(() => {
            content.innerHTML = '<span class="text-[#DC2626] text-[12px]">Gagal memuat status pelacakan resi</span>';
        });
}
</script>
