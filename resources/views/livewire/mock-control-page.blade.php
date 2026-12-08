@php
    $filterTabs = [
        '' => 'Semua',
        'pending_payment' => 'Menunggu pembayaran',
        'processing' => 'Dikemas',
        'shipped' => 'Dalam pengiriman',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $shippingStages = [
        ['value' => \App\Enums\ShippingStatus::Packing->value, 'label' => 'Dikemas', 'index' => 1],
        ['value' => \App\Enums\ShippingStatus::PickedUp->value, 'label' => 'Dijemput Kurir', 'index' => 2],
        ['value' => \App\Enums\ShippingStatus::InTransit->value, 'label' => 'Dalam Perjalanan', 'index' => 3],
        ['value' => \App\Enums\ShippingStatus::OutForDelivery->value, 'label' => 'Diantar ke Alamat', 'index' => 4],
        ['value' => \App\Enums\ShippingStatus::Delivered->value, 'label' => 'Terkirim / Sampai', 'index' => 5],
    ];
@endphp

<div class="max-w-[1280px] mx-auto px-4 sm:px-8 py-8 space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-[22px] leading-[28px] font-medium tracking-[-0.015em] text-[#171717]">
                Kontrol Pembayaran &amp; Pengiriman
            </h1>
            <p class="text-[13px] leading-[20px] text-[#737373]">
                Ubah status pembayaran, terbitkan resi otomatis, dan perbarui progres pengiriman pesanan secara langsung
            </p>
        </div>
        <button
            type="button"
            wire:click="$refresh"
            class="u-btn u-btn-graphite-secondary h-9 px-3.5 text-[12px] shrink-0"
        >
            Muat ulang data
        </button>
    </div>

    <!-- KPI Summary Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="u-card-graphite p-4 space-y-1">
            <span class="text-[12px] text-[#737373] block">Total pesanan</span>
            <span class="font-mono text-[22px] leading-[28px] font-medium text-[#171717] tabular-nums">{{ $counts['total'] }}</span>
        </div>
        <div class="u-card-graphite p-4 space-y-1">
            <span class="text-[12px] text-[#737373] block">Menunggu bayar</span>
            <span class="font-mono text-[22px] leading-[28px] font-medium text-[#B45309] tabular-nums">{{ $counts['pending_payment'] }}</span>
        </div>
        <div class="u-card-graphite p-4 space-y-1">
            <span class="text-[12px] text-[#737373] block">Dikemas</span>
            <span class="font-mono text-[22px] leading-[28px] font-medium text-[#525252] tabular-nums">{{ $counts['processing'] }}</span>
        </div>
        <div class="u-card-graphite p-4 space-y-1">
            <span class="text-[12px] text-[#737373] block">Dikirim</span>
            <span class="font-mono text-[22px] leading-[28px] font-medium text-[#5B21E6] tabular-nums">{{ $counts['shipped'] }}</span>
        </div>
        <div class="u-card-graphite p-4 space-y-1 col-span-2 sm:col-span-1">
            <span class="text-[12px] text-[#737373] block">Selesai</span>
            <span class="font-mono text-[22px] leading-[28px] font-medium text-[#16A34A] tabular-nums">{{ $counts['completed'] }}</span>
        </div>
    </div>

    @if($feedback)
        @php
            $feedbackClasses = match ($feedbackType) {
                'error' => 'bg-[#FEF2F2] border-[#FECACA] text-[#DC2626]',
                'warning' => 'bg-[#FFFBEB] border-[#FDE68A] text-[#B45309]',
                default => 'bg-[#ECFDF3] border-[#BBF7D0] text-[#16A34A]',
            };
        @endphp
        <div class="px-4 py-3 rounded-[10px] border text-[13px] font-medium flex items-center justify-between gap-3 {{ $feedbackClasses }}">
            <span>{{ $feedback }}</span>
            <button type="button" wire:click="$set('feedback', null)" class="text-current opacity-70 hover:opacity-100 cursor-pointer">
                <x-unslop-icon name="x" size="15" />
            </button>
        </div>
    @endif

    <!-- Search & Filter Toolbar -->
    <div class="u-card-graphite p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
            @foreach($filterTabs as $tabKey => $tabLabel)
                @php $active = $statusFilter === $tabKey; @endphp
                <button
                    type="button"
                    wire:click="setStatusFilter('{{ $tabKey }}')"
                    class="h-8 px-3 rounded-[8px] text-[12px] font-medium whitespace-nowrap cursor-pointer u-transition {{ $active ? 'bg-[#171717] text-white' : 'bg-[#F4F4F5] text-[#525252] hover:text-[#171717]' }}"
                >
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        <div class="w-full lg:w-80">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari invoice, nama, email, resi, atau VA"
                class="w-full h-9 px-3 rounded-[8px] bg-[#F4F4F5] border border-[#E5E5E7] text-[13px] text-[#171717] placeholder:text-[#737373] focus:bg-white focus:border-[#171717] focus:outline-none"
            />
        </div>
    </div>

    <!-- Orders Control List -->
    <div class="space-y-4">
        @forelse($orders as $order)
            @php
                $payment = $order->payment;
                $shipment = $order->shipment;
                $addr = is_array($order->shipping_address) ? $order->shipping_address : [];
                $canPay = ! in_array($order->status, [\App\Enums\OrderStatus::Completed, \App\Enums\OrderStatus::Cancelled], true)
                    && $payment?->status !== \App\Enums\PaymentStatus::Paid;
                $canShip = ! in_array($order->status, [\App\Enums\OrderStatus::PendingPayment, \App\Enums\OrderStatus::Cancelled], true);
                $currentShipStep = $shipment?->status?->stepIndex() ?? 0;
                $history = array_reverse($shipment?->mock_tracking_history ?? []);
            @endphp

            <div wire:key="ctrl-order-{{ $order->id }}" class="u-card-graphite p-5 space-y-5">
                <!-- Order Header -->
                <div class="pb-4 border-b border-[#E5E5E7] flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono text-[14px] font-medium text-[#171717] tabular-nums">{{ $order->order_number }}</span>
                            <x-status-dot :meta="$order->status->statusMeta()" :tag="true" size="12" />
                            <span class="font-mono text-[12px] text-[#737373] tabular-nums">
                                {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </span>
                        </div>
                        <p class="text-[13px] text-[#525252]">
                            {{ $order->user?->name ?? '-' }} ({{ $order->user?->email ?? '-' }})
                            &middot; {{ $addr['city_name'] ?? '-' }}
                            &middot; <span class="font-mono font-medium text-[#171717]">{{ $order->formattedTotal() }}</span>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('payment.show', $order) }}" target="_blank" class="u-btn u-btn-graphite-secondary h-8 px-3 text-[12px]">
                            <span>Halaman Bayar</span>
                            <x-unslop-icon name="external_link" size="13" />
                        </a>
                        <a href="{{ route('orders.show', $order) }}" target="_blank" class="u-btn u-btn-graphite-secondary h-8 px-3 text-[12px]">
                            <span>Detail Pesanan</span>
                            <x-unslop-icon name="external_link" size="13" />
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <!-- Left: Payment Control -->
                    <div class="lg:col-span-5 rounded-[12px] bg-[#FAFAFA] border border-[#E5E5E7] p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[12px] font-medium text-[#737373]">Status Pembayaran</span>
                            @if($payment)
                                <x-status-dot :meta="$payment->status->statusMeta()" :tag="true" size="12" />
                            @endif
                        </div>

                        <div class="space-y-1 text-[12px]">
                            <div class="flex justify-between gap-2">
                                <span class="text-[#737373]">Metode</span>
                                <span class="font-medium text-[#171717]">{{ $payment?->methodLabel() ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-[#737373]">Referensi</span>
                                <span class="font-mono text-[#171717] tabular-nums">{{ $payment?->transaction_id ?? '-' }}</span>
                            </div>
                            @if($payment?->formattedVaNumber())
                                <div class="flex justify-between gap-2">
                                    <span class="text-[#737373]">Nomor VA</span>
                                    <span class="font-mono font-medium text-[#171717] tabular-nums">{{ $payment->formattedVaNumber() }}</span>
                                </div>
                            @endif
                            @if($payment?->paid_at)
                                <div class="flex justify-between gap-2">
                                    <span class="text-[#737373]">Dibayar pada</span>
                                    <span class="font-mono text-[#16A34A] tabular-nums">{{ $payment->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                                </div>
                            @endif
                        </div>

                        <div class="pt-2 border-t border-[#E5E5E7] flex flex-wrap gap-2">
                            @if($payment?->status === \App\Enums\PaymentStatus::WaitingVerification)
                                <button
                                    type="button"
                                    wire:click="verifyManualPayment({{ $order->id }})"
                                    wire:loading.attr="disabled"
                                    class="u-btn u-btn-graphite-primary h-8 px-3 text-[12px]"
                                >
                                    Verifikasi Manual (Lunas)
                                </button>
                            @elseif($canPay)
                                <button
                                    type="button"
                                    wire:click="markPaymentPaid({{ $order->id }})"
                                    wire:loading.attr="disabled"
                                    class="u-btn u-btn-graphite-primary h-8 px-3 text-[12px]"
                                >
                                    Tandai Lunas
                                </button>
                                <button
                                    type="button"
                                    wire:click="markPaymentExpired({{ $order->id }})"
                                    wire:loading.attr="disabled"
                                    class="u-btn u-btn-graphite-danger h-8 px-3 text-[12px]"
                                >
                                    Kedaluwarsa
                                </button>
                                <button
                                    type="button"
                                    wire:click="markPaymentFailed({{ $order->id }})"
                                    wire:loading.attr="disabled"
                                    class="u-btn u-btn-graphite-danger h-8 px-3 text-[12px]"
                                >
                                    Gagal
                                </button>
                            @else
                                <span class="text-[12px] text-[#737373]">
                                    {{ $payment?->status === \App\Enums\PaymentStatus::Paid ? 'Pembayaran sudah lunas' : 'Transaksi sudah ditutup' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Right: Shipping Control -->
                    <div class="lg:col-span-7 rounded-[12px] bg-[#FAFAFA] border border-[#E5E5E7] p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="text-[12px] font-medium text-[#737373]">Pengiriman</span>
                                <span class="font-mono text-[12px] font-medium text-[#171717]">
                                    {{ $shipment?->courierLabel() ?? '-' }}
                                </span>
                                @if($shipment?->tracking_number)
                                    <span class="font-mono text-[12px] px-2 py-0.5 rounded-[6px] bg-white border border-[#E5E5E7] text-[#16A34A] tabular-nums">
                                        {{ $shipment->tracking_number }}
                                    </span>
                                @endif
                            </div>

                            @if($shipment)
                                <x-status-dot :meta="$shipment->status->statusMeta()" :tag="true" size="12" />
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-1.5">
                            @foreach($shippingStages as $stage)
                                @php
                                    $isCurrent = $currentShipStep === $stage['index'];
                                    $isDone = $currentShipStep > $stage['index'];
                                @endphp
                                <button
                                    type="button"
                                    wire:click="setShippingStatus({{ $order->id }}, '{{ $stage['value'] }}')"
                                    wire:loading.attr="disabled"
                                    @disabled(! $canShip)
                                    class="h-8 px-2.5 rounded-[8px] text-[12px] font-medium u-transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed {{ $isCurrent ? 'bg-[#5B21E6] text-white border border-[#5B21E6]' : ($isDone ? 'bg-[#ECFDF3] text-[#15803D] border border-[#BBF7D0]' : 'bg-white text-[#171717] border border-[#E5E5E7] hover:bg-[#F4F4F5]') }}"
                                >
                                    {{ $stage['label'] }}
                                </button>
                            @endforeach

                            @if($canShip && $shipment && $shipment->status !== \App\Enums\ShippingStatus::Delivered)
                                <button
                                    type="button"
                                    wire:click="advanceShipping({{ $order->id }})"
                                    wire:loading.attr="disabled"
                                    class="u-btn u-btn-graphite-primary h-8 px-3 text-[12px] ml-auto"
                                >
                                    Majukan 1 Tahap
                                </button>
                            @endif
                        </div>

                        <form wire:submit="addTrackingNote({{ $order->id }})" class="flex items-center gap-2 pt-1">
                            <input
                                type="text"
                                wire:model="customNotes.{{ $order->id }}"
                                placeholder="Tambah checkpoint tracking (misal: Paket tiba di gudang sortir Bandung)"
                                class="flex-1 h-8 px-3 rounded-[8px] bg-white border border-[#E5E5E7] text-[12px] text-[#171717] placeholder:text-[#737373] focus:border-[#171717] focus:outline-none"
                            />
                            <button type="submit" class="u-btn u-btn-graphite-secondary h-8 px-3 text-[12px] shrink-0">
                                Tambah Log
                            </button>
                        </form>

                        @if($history !== [])
                            <details class="pt-1">
                                <summary class="text-[12px] text-[#737373] hover:text-[#171717] cursor-pointer">
                                    Riwayat tracking ({{ count($history) }} entri)
                                </summary>
                                <div class="mt-2 space-y-1.5 border-t border-[#E5E5E7] pt-2">
                                    @foreach($history as $entry)
                                        <div class="text-[12px] flex flex-col sm:flex-row sm:items-baseline gap-1 sm:gap-2">
                                            <span class="font-mono text-[11px] text-[#737373] shrink-0">
                                                {{ ! empty($entry['at']) ? \Illuminate\Support\Carbon::parse($entry['at'])->timezone('Asia/Jakarta')->format('d/m H:i') : '' }}
                                            </span>
                                            <span class="font-medium text-[#171717] shrink-0">{{ $entry['label'] ?? '-' }}</span>
                                            <span class="text-[#525252]">{{ $entry['note'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="u-card-graphite p-12 text-center space-y-2">
                <p class="text-[14px] font-medium text-[#171717]">Belum ada pesanan ditemukan</p>
                <p class="text-[13px] text-[#737373]">Buat pesanan dari storefront atau ubah kata kunci pencarian</p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
