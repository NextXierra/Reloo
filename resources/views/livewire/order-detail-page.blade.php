@php
    $idMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $dt = ($order->created_at ?? now())->timezone('Asia/Jakarta');
    $formattedTxDate = $dt->format('d') . ' ' . ($idMonths[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y, H:i:s') . ' WIB';
    $addr = is_array($order->shipping_address) ? $order->shipping_address : json_decode((string) $order->shipping_address, true);
    $history = array_reverse($order->shipment?->mock_tracking_history ?? []);
    $shipmentStatus = $order->shipment?->status ?? \App\Enums\ShippingStatus::Pending;
    $currentStep = $shipmentStatus->stepIndex();
    $isActiveOrder = ! in_array($order->status, [\App\Enums\OrderStatus::Completed, \App\Enums\OrderStatus::Cancelled], true);
    $defaultExpanded = in_array($order->status, [\App\Enums\OrderStatus::Processing, \App\Enums\OrderStatus::Shipped, \App\Enums\OrderStatus::Completed], true);
    $shippingStages = [
        ['index' => 1, 'label' => 'Dikemas'],
        ['index' => 2, 'label' => 'Dijemput'],
        ['index' => 3, 'label' => 'Dikirim'],
        ['index' => 4, 'label' => 'Diantar'],
        ['index' => 5, 'label' => 'Sampai'],
    ];
@endphp

<div @if($isActiveOrder) wire:poll.10s @endif class="max-w-[896px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-6">

    <!-- Header -->
    <div class="pb-4 border-b border-[#E6E0D6] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-2">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" wire:navigate class="text-[13px] leading-[20px] text-[#7B7266] hover:text-[#1F1B16] u-transition">Beranda</a>
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                <a href="{{ route('orders.index') }}" wire:navigate class="text-[13px] leading-[20px] text-[#7B7266] hover:text-[#1F1B16] u-transition">Pesanan</a>
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                <span class="font-mono text-[12px] leading-[16px] font-medium text-[#1F1B16] tabular-nums">{{ $order->order_number }}</span>
            </nav>
            <h1 class="font-serif text-[32px] leading-[36px] tracking-[-0.5px] text-[#1F1B16]">
                Detail pesanan
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="u-btn u-btn-warm-secondary h-9 px-4 text-[13px]">
                <x-unslop-icon name="printer" :size="16" />
                <span>Cetak invoice</span>
            </a>
            @if($order->status === \App\Enums\OrderStatus::PendingPayment)
                <a href="{{ route('payment.show', $order) }}" wire:navigate class="u-btn u-btn-warm-primary h-9 px-4 text-[13px]">
                    Bayar sekarang
                </a>
            @endif
            @if($order->status === \App\Enums\OrderStatus::Shipped)
                <button
                    type="button"
                    wire:click="confirmReceived"
                    wire:loading.attr="disabled"
                    class="u-btn u-btn-warm-primary h-9 px-4 text-[13px]"
                >
                    <x-unslop-icon name="check" :size="15" />
                    <span>Konfirmasi pesanan diterima</span>
                </button>
            @endif
        </div>
    </div>

    @if($feedback)
        <div class="p-4 rounded-[12px] bg-[#ECF7F0] border border-[#CFE5D5] text-[13px] text-[#15803D]">
            {{ $feedback }}
        </div>
    @endif

    <div class="space-y-6">

        <!-- Card 1: Status & Delivery -->
        <div x-data="{ showTracking: {{ $defaultExpanded ? 'true' : 'false' }}, copied: false }" class="u-card-warm p-6 space-y-4">
            <div class="pb-4 border-b border-[#E6E0D6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1">
                    <span class="text-[12px] leading-[16px] text-[#7B7266] block">Status transaksi</span>
                    <x-status-dot :meta="$order->status->statusMeta()" size="13" />
                </div>
                <div class="sm:text-right space-y-1">
                    <span class="text-[12px] leading-[16px] text-[#7B7266] block">Waktu transaksi</span>
                    <span class="font-mono text-[13px] leading-[20px] text-[#1F1B16] tabular-nums">{{ $formattedTxDate }}</span>
                </div>
            </div>

            @if($order->status !== \App\Enums\OrderStatus::Cancelled && $order->status !== \App\Enums\OrderStatus::PendingPayment)
                <div class="grid grid-cols-5 gap-2 py-1">
                    @foreach($shippingStages as $stage)
                        @php
                            $reached = $currentStep >= $stage['index'];
                            $isCurrent = $currentStep === $stage['index'];
                        @endphp
                        <div class="space-y-1.5">
                            <div class="h-1.5 rounded-full {{ $reached ? ($isCurrent ? 'bg-[#5B21E6]' : 'bg-[#15803D]') : 'bg-[#E6E0D6]' }}"></div>
                            <span class="block text-[11px] leading-[14px] {{ $reached ? 'font-medium text-[#1F1B16]' : 'text-[#7B7266]' }}">
                                {{ $stage['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Shipment Box -->
            <div class="bg-[#EFE9DF] border border-[#E6E0D6] rounded-[12px] p-4 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <span class="text-[12px] leading-[16px] text-[#7B7266] block">Kurir pengiriman</span>
                        <span class="text-[14px] leading-[20px] font-medium text-[#1F1B16]">
                            {{ $order->shipment ? strtoupper($order->shipment->courier_code) . ' · ' . $order->shipment->courier_service : '-' }}
                        </span>
                        @if($order->shipment)
                            <span class="text-[12px] leading-[16px] text-[#5E554A] block">
                                {{ $order->shipment->status->getLabel() }}
                            </span>
                        @endif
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
                                    x-on:click="navigator.clipboard?.writeText('{{ $order->shipment->tracking_number }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="u-btn u-btn-warm-secondary h-8 px-3 rounded-[6px] text-[12px] bg-[#FDFBF7]"
                                    title="Salin nomor resi"
                                >
                                    <x-unslop-icon name="copy" :size="16" />
                                    <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                                </button>
                                <button
                                    type="button"
                                    x-on:click="showTracking = !showTracking"
                                    class="u-btn u-btn-warm-primary h-8 px-3 rounded-[6px] text-[12px]"
                                    title="Lacak paket"
                                >
                                    Lacak paket
                                </button>
                            </div>
                        @else
                            <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                <span class="font-mono text-[12px] leading-[16px] text-[#7B7266]">Menunggu nomor resi kurir</span>
                                @if($history !== [])
                                    <button
                                        type="button"
                                        x-on:click="showTracking = !showTracking"
                                        class="u-btn u-btn-warm-secondary h-8 px-3 rounded-[6px] text-[12px] bg-[#FDFBF7]"
                                    >
                                        Riwayat proses
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                @if($history !== [] || ($order->shipment && $order->shipment->tracking_number))
                    <div x-show="showTracking" x-cloak class="pt-3 border-t border-[#E6E0D6] space-y-2">
                        <div class="flex justify-between items-center font-mono text-[11px] leading-[16px] text-[#7B7266]">
                            <span>
                                Pelacakan pengiriman{{ $order->shipment?->tracking_number ? ' (' . $order->shipment->tracking_number . ')' : '' }}
                            </span>
                            <button type="button" x-on:click="showTracking = false" class="hover:text-[#1F1B16] cursor-pointer">
                                Tutup
                            </button>
                        </div>
                        @if($history !== [])
                            <div class="space-y-2 mt-2">
                                @foreach($history as $entry)
                                    <div class="border-l-2 border-[#5B21E6] pl-3 py-0.5 text-[12px]">
                                        <div class="font-mono text-[11px] text-[#7B7266]">
                                            {{ ! empty($entry['at']) ? \Illuminate\Support\Carbon::parse($entry['at'])->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '' }}
                                            &middot; {{ $entry['label'] ?? '-' }}
                                        </div>
                                        @if(! empty($entry['note']))
                                            <div class="text-[#1F1B16]">{{ $entry['note'] }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-[12px] text-[#7B7266]">Resi valid, paket sedang menunggu pemindaian pertama dari pihak kurir</p>
                        @endif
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
                    @php $thumbUrl = $item->product?->primaryImageUrl(); @endphp
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-[52px] h-[52px] rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden">
                                @if($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover rounded-[4px]" />
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-[14px] leading-[20px] font-medium text-[#1F1B16] truncate">{{ $item->product_name }}</h3>
                                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                                    {{ $item->quantity }}&times; Rp {{ number_format($item->price, 0, ',', '.') }} &middot; {{ number_format($item->weight_grams, 0, ',', '.') }} g
                                </span>
                            </div>
                        </div>
                        <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums shrink-0">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-[#E6E0D6] space-y-2 text-[13px] leading-[20px]">
                @if($order->payment)
                    <div class="flex justify-between gap-2 text-[#5E554A]">
                        <span>Metode pembayaran</span>
                        <span class="font-medium text-[#1F1B16]">
                            {{ $order->payment->methodLabel() }}
                            @if($order->payment->formattedVaNumber())
                                &middot; <span class="font-mono">{{ $order->payment->formattedVaNumber() }}</span>
                            @endif
                        </span>
                    </div>
                @endif
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Subtotal produk</span>
                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($order->subtotal, 0, ',', '.') }}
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
                        {{ $order->formattedTotal() }}
                    </span>
                </div>
            </div>
        </div>

        @if($order->payment?->proofUrl())
            <div class="u-card-warm p-6 space-y-3">
                <div class="pb-3 border-b border-[#E6E0D6] flex items-center justify-between gap-2">
                    <h2 class="font-serif text-[20px] leading-[24px] text-[#1F1B16]">Bukti transfer</h2>
                    <x-status-dot :meta="$order->payment->status->statusMeta()" :tag="true" />
                </div>
                <a href="{{ $order->payment->proofUrl() }}" target="_blank" class="inline-block overflow-hidden rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-2">
                    <img src="{{ $order->payment->proofUrl() }}" alt="Bukti transfer {{ $order->order_number }}" class="max-h-56 w-auto rounded-[8px] object-contain" />
                </a>
            </div>
        @endif

    </div>
</div>
