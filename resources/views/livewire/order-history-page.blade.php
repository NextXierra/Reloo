<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E6E0D6] pb-6">
        <div>
            <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-2" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
                <span class="text-[#D5CEC2]">/</span>
                <span class="text-[#1F1B16] font-medium">Pesanan Saya</span>
            </nav>
            <h1 class="font-serif text-[34px] leading-[40px] text-[#1F1B16]">Riwayat pesanan</h1>
        </div>

        <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-secondary min-h-[44px] px-4">
            <span>Belanja lagi</span>
        </a>
    </div>

    {{-- Status Filter Pills --}}
    <div class="flex flex-wrap gap-2">
        <button
            type="button"
            wire:click="setStatus('')"
            @class([
                'u-transition min-h-[40px] rounded-[8px] px-3.5 text-[13px] font-medium cursor-pointer whitespace-nowrap',
                'bg-[#1F1B16] text-white' => $status === '',
                'border border-[#E6E0D6] bg-[#FDFBF7] text-[#5E554A] hover:text-[#1F1B16]' => $status !== '',
            ])
        >
            Semua
        </button>
        @foreach($statuses as $st)
            <button
                type="button"
                wire:click="setStatus('{{ $st->value }}')"
                @class([
                    'u-transition min-h-[40px] rounded-[8px] px-3.5 text-[13px] font-medium cursor-pointer whitespace-nowrap',
                    'bg-[#1F1B16] text-white' => $status === $st->value,
                    'border border-[#E6E0D6] bg-[#FDFBF7] text-[#5E554A] hover:text-[#1F1B16]' => $status !== $st->value,
                ])
            >
                {{ $st->getLabel() }}
            </button>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="u-card-warm p-12 text-center space-y-3">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-[12px] border border-[#E6E0D6] bg-[#EFE9DF] text-[#7B7266]">
                <x-unslop-icon name="clipboard" size="22" />
            </div>
            <h2 class="font-serif text-[24px] text-[#1F1B16]">Belum ada pesanan</h2>
            <p class="text-[13px] text-[#5E554A]">Pesanan yang Anda buat akan muncul beserta status pengiriman di halaman ini</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div wire:key="order-row-{{ $order->id }}" class="u-card-warm p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-[#E6E0D6] pb-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-mono text-[14px] font-medium text-[#1F1B16]">{{ $order->order_number }}</span>
                                <x-status-dot :meta="$order->status->statusMeta()" :tag="true" />
                            </div>
                            <p class="font-mono text-[12px] text-[#7B7266]">
                                {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            @if($order->status === \App\Enums\OrderStatus::PendingPayment)
                                <a href="{{ route('payment.show', $order) }}" wire:navigate class="u-btn u-btn-accent min-h-[44px] px-4">
                                    Bayar sekarang
                                </a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" wire:navigate class="u-btn u-btn-warm-secondary min-h-[44px] px-4">
                                <span>Detail pesanan</span>
                                <x-unslop-icon name="arrow_right" size="14" />
                            </a>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between text-[13px]">
                        <div class="space-y-1">
                            <p class="text-[#1F1B16]">
                                {{ $order->items->first()?->product_name ?? 'Produk Reloo' }}
                                @if($order->items->count() > 1)
                                    <span class="text-[#7B7266]">dan {{ $order->items->count() - 1 }} item lainnya</span>
                                @endif
                            </p>
                            <div class="flex flex-wrap items-center gap-3 text-[12px] text-[#7B7266]">
                                @if($order->payment)
                                    <span class="inline-flex items-center gap-1.5">
                                        Pembayaran:
                                        <x-status-dot :meta="$order->payment->status->statusMeta()" />
                                    </span>
                                @endif
                                @if($order->shipment?->tracking_number)
                                    <span class="font-mono">Resi: {{ $order->shipment->tracking_number }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="sm:text-right">
                            <p class="text-[12px] text-[#7B7266]">Total tagihan</p>
                            <p class="font-mono tnum text-[16px] font-medium text-[#1F1B16]">
                                {{ $order->formattedTotal() }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $orders->links() }}
        </div>
    @endif
</div>
