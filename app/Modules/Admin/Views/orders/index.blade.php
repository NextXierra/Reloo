@extends('admin::layouts.admin')

@section('title', 'Pesanan')

@section('topbar_actions')
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="relative flex items-center">
            <span class="absolute left-3 text-[#737373] pointer-events-none">
                <x-unslop-icon name="search" />
            </span>
            <input
                id="admin-order-search"
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nomor invoice"
                class="w-64 h-9 pl-9 pr-10 text-[13px] leading-[20px] bg-[#F4F4F5] border border-[#E5E5E7] rounded-[8px] text-[#171717] placeholder:text-[#737373] focus:bg-[#FFFFFF] focus:outline-none focus:border-[#5B21E6] focus:ring-2 focus:ring-[#5B21E6]/15 u-transition"
            >
            <span class="u-keycap absolute right-2 pointer-events-none bg-[#FFFFFF] border-[#D4D4D8] text-[#737373]">/</span>
        </div>
        @if(request('q'))
            <a href="{{ route('admin.orders.index', array_filter(['status' => request('status')])) }}" class="u-btn u-btn-graphite-ghost h-9 px-3 text-[12px]">Reset</a>
        @endif
    </form>
@endsection

@section('content')
@php
    $statusTabs = [
        '' => 'Semua',
        'pending_payment' => 'Belum bayar',
        'paid' => 'Sudah dibayar',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    $activeStatus = (string) request('status', '');
@endphp

<div class="space-y-6">

    <!-- Segmented Filter Bar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="inline-flex items-center gap-1 p-1 rounded-[10px] bg-[#FFFFFF] border border-[#E5E5E7] overflow-x-auto max-w-full">
            @foreach($statusTabs as $statusKey => $statusLabel)
                @php
                    $isActive = $activeStatus === $statusKey;
                    $tabParams = array_filter([
                        'status' => $statusKey !== '' ? $statusKey : null,
                        'q' => request('q'),
                    ]);
                @endphp
                <a
                    href="{{ route('admin.orders.index', $tabParams) }}"
                    class="h-8 px-3 rounded-[6px] inline-flex items-center text-[13px] leading-[20px] whitespace-nowrap u-transition {{ $isActive ? 'bg-[#171717] text-white font-medium' : 'text-[#525252] hover:text-[#171717] hover:bg-[#F4F4F5]' }}"
                >
                    {{ $statusLabel }}
                </a>
            @endforeach
        </div>

        <span class="font-mono text-[12px] leading-[16px] text-[#737373] tnum shrink-0">
            {{ $orders->total() }} transaksi
        </span>
    </div>

    <!-- Orders Table -->
    <section class="u-card-graphite overflow-hidden">
        <div class="px-6 py-5 border-b border-[#E5E5E7] flex items-center justify-between gap-4">
            <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Daftar pesanan</h2>
            <span class="font-mono text-[12px] leading-[16px] text-[#737373] tnum">
                Diperbarui {{ now()->format('d/m/Y') }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F4F4F5] border-b border-[#E5E5E7] text-[12px] leading-[16px] font-medium text-[#737373]">
                        <th class="py-3 px-5 font-medium">Invoice</th>
                        <th class="py-3 px-4 font-medium">Pelanggan</th>
                        <th class="py-3 px-4 font-medium">Tanggal</th>
                        <th class="py-3 px-4 font-medium">Total</th>
                        <th class="py-3 px-4 font-medium">Status pesanan</th>
                        <th class="py-3 px-4 font-medium">Pembayaran</th>
                        <th class="py-3 px-4 font-medium">Pengiriman</th>
                        <th class="py-3 px-5 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5E7]">
                    @forelse($orders as $order)
                        <tr class="hover:bg-[#FAFAFA] u-transition">
                            <td class="py-4 px-5 font-mono text-[12px] leading-[16px] font-medium text-[#171717] whitespace-nowrap tnum">
                                {{ $order->order_number }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="text-[13px] leading-[18px] font-medium text-[#171717] block">{{ $order->user ? $order->user->name : '-' }}</span>
                                <span class="font-mono text-[11px] leading-[16px] text-[#737373]">{{ $order->user ? $order->user->email : '' }}</span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap tnum">
                                <span class="font-mono text-[12px] leading-[16px] text-[#525252] block">{{ $order->created_at->format('d/m/Y') }}</span>
                                <span class="font-mono text-[11px] leading-[16px] text-[#737373]">{{ $order->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="py-4 px-4 font-mono text-[12px] leading-[16px] font-medium text-[#171717] whitespace-nowrap tnum">
                                {{ $order->formatted_grand_total }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <x-status-dot :meta="$order->status_dot" />
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($order->payment)
                                    <x-status-dot :meta="$order->payment->payment_status_dot" />
                                @else
                                    <span class="text-[12px] text-[#737373]">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                @if($order->shipment && $order->shipment->tracking_number)
                                    <span class="font-mono text-[11px] leading-[16px] font-medium text-[#171717] block">{{ $order->shipment->tracking_number }}</span>
                                    <span class="text-[11px] leading-[16px] text-[#737373]">{{ $order->shipment->courier_name }}</span>
                                @else
                                    <span class="text-[12px] leading-[16px] text-[#737373]">Belum ada resi</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="u-btn u-btn-graphite-secondary h-8 px-3 text-[12px]">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 px-6 text-center text-[13px] leading-[20px] text-[#737373]">
                                Tidak ada pesanan ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-[#E5E5E7]">
            {{ $orders->links('admin::partials.pagination-graphite', ['itemLabel' => 'pesanan']) }}
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('keydown', function (e) {
        if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
            const el = document.getElementById('admin-order-search');
            if (el) {
                e.preventDefault();
                el.focus();
            }
        }
    });
</script>
@endpush
