@extends('admin::layouts.admin')

@section('title', 'Dashboard · ' . $stats['current_month_label'])

@section('topbar_actions')
    <a href="{{ route('home') }}" target="_blank" class="u-btn u-btn-graphite-ghost h-9 px-3">
        <x-unslop-icon name="external_link" class="text-[#737373]" />
        <span>Lihat toko</span>
    </a>
    <a href="{{ route('admin.products.create') }}" class="u-btn u-btn-graphite-primary h-9 px-4">
        <x-unslop-icon name="plus" class="text-white" />
        <span>Tambah produk</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- 4 Compact KPI Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="u-card-graphite p-5 space-y-2">
            <p class="text-[13px] leading-[20px] text-[#737373]">Total omset</p>
            <p class="text-[28px] leading-[36px] font-medium tracking-[-0.015em] text-[#171717] tnum">
                {{ $stats['formatted_total_sales'] }}
            </p>
            <p class="text-[12px] leading-[16px] {{ $stats['sales_delta_positive'] ? 'font-medium text-[#16A34A]' : 'text-[#737373]' }}">
                {{ $stats['sales_delta_label'] }}
            </p>
        </div>

        <div class="u-card-graphite p-5 space-y-2">
            <p class="text-[13px] leading-[20px] text-[#737373]">Total pesanan</p>
            <p class="text-[28px] leading-[36px] font-medium tracking-[-0.015em] text-[#171717] tnum">
                {{ $stats['total_orders'] }}
            </p>
            <p class="text-[12px] leading-[16px] {{ $stats['orders_delta_positive'] ? 'font-medium text-[#16A34A]' : 'text-[#737373]' }}">
                {{ $stats['orders_delta_label'] }}
            </p>
        </div>

        <div class="u-card-graphite p-5 space-y-2">
            <p class="text-[13px] leading-[20px] text-[#737373]">Menunggu pembayaran</p>
            <p class="text-[28px] leading-[36px] font-medium tracking-[-0.015em] text-[#171717] tnum">
                {{ $stats['pending_orders'] }}
            </p>
            <p class="text-[12px] leading-[16px] text-[#737373]">
                {{ $stats['pending_delta_label'] }}
            </p>
        </div>

        <div class="u-card-graphite p-5 space-y-2">
            <p class="text-[13px] leading-[20px] text-[#737373]">Produk aktif</p>
            <p class="text-[28px] leading-[36px] font-medium tracking-[-0.015em] text-[#171717] tnum">
                {{ $stats['total_products'] }}
            </p>
            <p class="text-[12px] leading-[16px] text-[#737373] tnum">
                {{ $stats['active_categories_count'] }} kategori terkurasi
            </p>
        </div>
    </div>

    <!-- Asymmetric Data Moment Row (2/3 Monthly Revenue Chart + 1/3 Category Breakdown) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- 2/3 Width: Monthly Revenue Chart -->
        <section class="lg:col-span-8 u-card-graphite p-6 flex flex-col justify-between gap-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div class="space-y-1">
                    <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Omset bulanan</h2>
                    <p class="text-[12px] leading-[16px] text-[#737373]">{{ $chartMeta['range_label'] }}</p>
                </div>
                <div class="flex items-center gap-4 text-[12px] leading-[16px] text-[#737373]">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-[2px] bg-[#E4E4E7] inline-block"></span>
                        <span>{{ $chartMeta['prev_month_label'] }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[#171717] font-medium">
                        <span class="w-2.5 h-2.5 rounded-[2px] bg-[#5B21E6] inline-block"></span>
                        <span>{{ $chartMeta['current_month_name'] }}</span>
                    </span>
                </div>
            </div>

            <!-- Chart Plot Area -->
            <div class="relative pt-8">
                <div class="grid grid-cols-[52px_1fr] gap-4 items-stretch">
                    <!-- Y-Axis Ticks -->
                    <div class="flex flex-col justify-between h-[184px] text-right font-mono text-[11px] leading-[14px] text-[#737373] tnum">
                        @foreach($chartMeta['y_ticks'] as $tick)
                            <span>{{ $tick }}</span>
                        @endforeach
                    </div>

                    <!-- Gridlines + Bars -->
                    <div class="relative h-[184px]">
                        <!-- 5 Horizontal Hairline Gridlines -->
                        <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                            @for($line = 0; $line < 5; $line++)
                                <div class="w-full border-t border-[#E5E5E7]"></div>
                            @endfor
                        </div>

                        <!-- 6 Monthly Columns -->
                        <div class="relative z-10 h-full grid grid-cols-6 gap-4 sm:gap-6 items-end px-2 sm:px-4">
                            @foreach($monthlyRevenue as $slot)
                                @php
                                    $barPct = $slot['total'] > 0 ? max(6, $slot['pct']) : 3;
                                @endphp
                                <div class="h-full flex flex-col justify-end items-center group">
                                    <div class="w-full max-w-[44px] flex flex-col items-center justify-end h-full">
                                        @if($slot['is_current'])
                                            <span class="mb-2 px-2 py-0.5 rounded-[6px] bg-[#171717] text-white font-mono text-[11px] leading-[16px] font-medium whitespace-nowrap tnum">
                                                {{ $slot['formatted_short'] }}
                                            </span>
                                        @endif
                                        <div
                                            class="w-full rounded-t-[6px] u-transition {{ $slot['is_current'] ? 'bg-[#5B21E6]' : 'bg-[#E4E4E7] group-hover:bg-[#D4D4D8]' }}"
                                            style="height: {{ $barPct }}%;"
                                            title="{{ $slot['full_label'] }}: Rp {{ number_format($slot['total'], 0, ',', '.') }}"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- X-Axis Labels -->
                <div class="grid grid-cols-[52px_1fr] gap-4 mt-3">
                    <div></div>
                    <div class="grid grid-cols-6 gap-4 sm:gap-6 px-2 sm:px-4 text-center">
                        @foreach($monthlyRevenue as $slot)
                            <span class="font-mono text-[11px] leading-[16px] {{ $slot['is_current'] ? 'font-medium text-[#171717]' : 'text-[#737373]' }}">
                                {{ $slot['label'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- 1/3 Width: Category Sales Breakdown -->
        <section class="lg:col-span-4 u-card-graphite p-6 flex flex-col gap-5">
            <div class="space-y-1">
                <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Penjualan per kategori</h2>
                <p class="text-[12px] leading-[16px] text-[#737373]">Kontribusi omset {{ $stats['current_month_label'] }}</p>
            </div>

            <div class="space-y-4 flex-1 flex flex-col justify-center">
                @forelse($categorySales as $cat)
                    @php
                        $isLeader = $loop->first && $cat['total'] > 0;
                        $fillPct = $cat['total'] > 0 ? max(5, $cat['pct']) : 0;
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[13px] leading-[20px] truncate {{ $isLeader ? 'font-medium text-[#171717]' : 'text-[#525252]' }}">
                                {{ $cat['name'] }}
                            </span>
                            <span class="font-mono text-[12px] leading-[20px] shrink-0 tnum {{ $isLeader ? 'font-medium text-[#171717]' : 'text-[#525252]' }}">
                                {{ $cat['formatted_total'] }}
                            </span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-[#F4F4F5] overflow-hidden">
                            <div
                                class="h-full rounded-full {{ $isLeader ? 'bg-[#5B21E6]' : 'bg-[#D4D4D8]' }}"
                                style="width: {{ $fillPct }}%;"
                            ></div>
                        </div>
                    </div>
                @empty
                    <p class="text-[13px] leading-[20px] text-[#737373]">Belum ada kategori aktif</p>
                @endforelse
            </div>
        </section>

    </div>

    <!-- Recent Orders Table -->
    <section class="u-card-graphite overflow-hidden">
        <div class="px-6 py-5 border-b border-[#E5E5E7] flex items-center justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-[15px] leading-[20px] font-medium text-[#171717]">Pesanan terbaru</h2>
                <p class="text-[12px] leading-[16px] text-[#737373]">5 transaksi terakhir masuk ke Reloo</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="u-btn u-btn-graphite-ghost h-9 px-3">
                <span>Semua pesanan</span>
                <x-unslop-icon name="arrow_right" class="text-[#737373]" />
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F4F4F5] border-b border-[#E5E5E7] text-[12px] leading-[16px] font-medium text-[#737373]">
                        <th class="py-3 px-6 font-medium">Invoice</th>
                        <th class="py-3 px-6 font-medium">Pelanggan</th>
                        <th class="py-3 px-6 font-medium">Total</th>
                        <th class="py-3 px-6 font-medium">Status pesanan</th>
                        <th class="py-3 px-6 font-medium">Pembayaran</th>
                        <th class="py-3 px-6 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E5E7]">
                    @forelse($recentOrders as $order)
                        <tr class="hover:bg-[#FAFAFA] u-transition">
                            <td class="py-4 px-6 font-mono text-[12px] leading-[16px] font-medium text-[#171717] whitespace-nowrap tnum">
                                {{ $order->order_number }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-[13px] leading-[20px] font-medium text-[#171717] block">{{ $order->user ? $order->user->name : '-' }}</span>
                                <span class="font-mono text-[11px] leading-[16px] text-[#737373]">{{ $order->user ? $order->user->email : '' }}</span>
                            </td>
                            <td class="py-4 px-6 font-mono text-[12px] leading-[16px] font-medium text-[#171717] whitespace-nowrap tnum">
                                {{ $order->formatted_grand_total }}
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                <x-status-dot :meta="$order->status_dot" />
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap">
                                @if($order->payment)
                                    <x-status-dot :meta="$order->payment->payment_status_dot" />
                                @else
                                    <span class="text-[12px] text-[#737373]">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="u-btn u-btn-graphite-secondary h-8 px-3 text-[12px]">
                                    Rincian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center text-[13px] leading-[20px] text-[#737373]">
                                Belum ada transaksi pesanan masuk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
