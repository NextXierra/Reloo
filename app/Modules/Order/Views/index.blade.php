@extends('layouts.store')

@section('title', 'Riwayat Pesanan · Reloo')

@section('content')
@php
    $idMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $tabs = [
        '' => 'Semua',
        'pending_payment' => 'Belum bayar',
        'paid' => 'Sudah dibayar',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
    ];
    $currentStatus = (string) request('status', '');
@endphp

<div class="max-w-[1152px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-6">

    <div class="pb-4 border-b border-[#E6E0D6] space-y-1">
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            Riwayat pesanan
        </h1>
        <p class="text-[13px] leading-[20px] text-[#7B7266]">
            Daftar transaksi dan status pengiriman Anda
        </p>
    </div>

    <!-- Sentence-case Status Filter Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        @foreach($tabs as $statusKey => $statusLabel)
            @php $isActive = $currentStatus === $statusKey; @endphp
            <a
                href="{{ $statusKey === '' ? route('order.index') : route('order.index', ['status' => $statusKey]) }}"
                class="px-3.5 py-2 rounded-[8px] text-[13px] leading-[20px] whitespace-nowrap shrink-0 u-transition {{ $isActive ? 'bg-[#1F1B16] text-white font-medium' : 'bg-[#FDFBF7] border border-[#E6E0D6] text-[#5E554A] hover:text-[#1F1B16] hover:bg-[#EFE9DF]' }}"
            >
                {{ $statusLabel }}
            </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="bg-[#FDFBF7] rounded-[16px] p-12 border border-[#E6E0D6] text-center max-w-md mx-auto space-y-4">
            <h2 class="font-serif text-[24px] leading-[28px] text-[#1F1B16]">
                Belum ada pesanan
            </h2>
            <p class="text-[13px] leading-[20px] text-[#5E554A]">
                Anda belum memiliki riwayat transaksi pada filter status yang dipilih.
            </p>
            <div>
                <a href="{{ route('catalog.index') }}" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                    Mulai belanja
                </a>
            </div>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                @php
                    $dt = $order->created_at;
                    $formattedDate = $dt->format('d') . ' ' . ($idMonths[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y, H:i') . ' WIB';
                @endphp
                <div class="u-card-warm p-6 space-y-4">
                    <!-- Order Head -->
                    <div class="pb-3 border-b border-[#E6E0D6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                                {{ $order->order_number }}
                            </span>
                            <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">
                                {{ $formattedDate }}
                            </span>
                        </div>
                        <x-status-dot :meta="$order->status_dot" size="12" />
                    </div>

                    <!-- Order Items -->
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            @php
                                $thumbUrl = $item->product?->primaryImage?->url;
                            @endphp
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-12 h-12 rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden">
                                        @if($thumbUrl)
                                            <img src="{{ $thumbUrl }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover rounded-[4px]">
                                        @else
                                            <div class="w-full h-full rounded-[4px] bg-[#EFE9DF] flex items-center justify-center font-mono text-[10px] text-[#7B7266]">
                                                Item
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[14px] leading-[20px] font-medium text-[#1F1B16] truncate">
                                            {{ $item->product_name }}
                                        </p>
                                        <p class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                                            {{ $item->quantity }} unit &middot; {{ number_format($item->weight_grams, 0, ',', '.') }} g
                                        </p>
                                    </div>
                                </div>
                                <span class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums shrink-0">
                                    {{ $item->formatted_subtotal }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Footer -->
                    <div class="pt-4 border-t border-[#E6E0D6] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <span class="text-[12px] leading-[16px] text-[#7B7266] block">Total tagihan</span>
                            <span class="font-mono text-[16px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                                {{ $order->formatted_grand_total }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if($order->status === 'pending_payment')
                                <a href="{{ route('payment.pay', $order->order_number) }}" class="u-btn u-btn-warm-primary h-9 px-4 text-[13px]">
                                    Bayar sekarang
                                </a>
                            @endif
                            <a href="{{ route('order.show', $order->order_number) }}" class="u-btn u-btn-warm-secondary h-9 px-3.5 text-[13px]">
                                Detail pesanan
                            </a>
                            <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank" class="u-btn u-btn-warm-ghost h-9 px-3 text-[13px]">
                                Invoice
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="pt-4 border-t border-[#E6E0D6]">
                {{ $orders->links('catalog::partials.pagination-warm', ['itemLabel' => 'pesanan']) }}
            </div>
        </div>
    @endif
</div>
@endsection
