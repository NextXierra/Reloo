<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice: {{ $order->order_number }} · Reloo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/reloo-icon.png') }}">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            body {
                background-color: #FFFFFF !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .invoice-sheet {
                border: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-[#F7F4EE] text-[#1F1B16] font-sans antialiased p-4 sm:p-10 min-h-screen">
    @php
        $addr = is_array($order->shipping_address) ? $order->shipping_address : json_decode($order->shipping_address, true);
        $gatewayLabel = match ($order->payment?->payment_gateway) {
            'qrisly' => 'QRIS',
            'manual_transfer' => 'Transfer manual',
            default => $order->payment?->payment_gateway ?? '-',
        };
        $payStatusLabel = $order->payment?->payment_status_dot['label'] ?? '-';
        $payStatusText = $order->payment?->payment_status_dot['text_color'] ?? '#5E554A';
        $hashId = substr(md5($order->order_number . $order->created_at), 0, 16);
    @endphp

    <div class="invoice-sheet max-w-[820px] mx-auto bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-6 sm:p-9 space-y-6">

        <!-- Print Button Row -->
        <div class="no-print flex justify-end">
            <button type="button" onclick="window.print()" class="u-btn u-btn-warm-primary h-9 px-4 text-[12px]">
                <x-unslop-icon name="printer" :size="16" />
                <span>Cetak invoice</span>
            </button>
        </div>

        <!-- Header -->
        <div class="pb-5 border-b border-[#E6E0D6] flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-1 select-none">
                    <span class="font-sans font-semibold text-[24px] leading-[28px] tracking-[-0.6px] text-[#1F1B16]">REL</span>
                    <span class="inline-block w-[9px] h-[9px] rounded-full bg-[#5B21E6]"></span>
                    <span class="inline-block w-[9px] h-[9px] rounded-full bg-[#FA26A0]"></span>
                </div>
                <p class="font-mono text-[11px] leading-[16px] text-[#7B7266]">
                    Marketplace preloved &middot; Indonesia
                </p>
                <p class="text-[12px] leading-[16px] text-[#5E554A]">
                    PT Reloo Marketplace Indonesia
                </p>
            </div>

            <div class="sm:text-right space-y-1">
                <h1 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
                    Invoice resmi
                </h1>
                <p class="font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                    {{ $order->order_number }}
                </p>
                <p class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                    Tanggal {{ $order->created_at->format('d/m/Y H:i') }} WIB
                </p>
            </div>
        </div>

        <!-- Equal-height 2-col #F7F4EE Metadata Table -->
        <div class="bg-[#F7F4EE] border border-[#E6E0D6] rounded-[12px] overflow-hidden grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-[#E6E0D6]">
            <div class="p-4 min-h-[112px] space-y-1">
                <p class="text-[11px] leading-[16px] font-medium text-[#7B7266]">Pengiriman ditujukan kepada</p>
                <p class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">
                    {{ $addr['recipient_name'] ?? '-' }} &middot; <span class="font-mono tabular-nums">{{ $addr['phone_number'] ?? '-' }}</span>
                </p>
                <p class="text-[12px] leading-[19px] text-[#5E554A]">
                    {{ $addr['address_line'] ?? '-' }}<br>
                    {{ !empty($addr['district_name']) ? $addr['district_name'] . ', ' : '' }}{{ $addr['city_name'] ?? '-' }}, {{ $addr['province_name'] ?? '-' }} {{ $addr['postal_code'] ?? '-' }}
                </p>
            </div>

            <div class="p-4 min-h-[112px] space-y-1">
                <p class="text-[11px] leading-[16px] font-medium text-[#7B7266]">Logistik dan status pembayaran</p>
                <p class="text-[12px] leading-[19px] text-[#1F1B16]">
                    Kurir: {{ $order->shipment ? $order->shipment->courier_name : '-' }} &middot; {{ $order->shipment ? $order->shipment->courier_service : '-' }}
                </p>
                <p class="font-mono text-[12px] leading-[19px] font-medium text-[#1F1B16] tabular-nums">
                    Resi: {{ $order->shipment && $order->shipment->tracking_number ? $order->shipment->tracking_number : 'Menunggu input resi' }}
                </p>
                <p class="font-mono text-[12px] leading-[19px] font-medium" style="color: {{ $payStatusText }};">
                    Pembayaran: {{ $gatewayLabel }} &middot; {{ $payStatusLabel }}
                </p>
            </div>
        </div>

        <!-- 4-column Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-[#F7F4EE] border-y border-[#E6E0D6]">
                        <th class="py-2.5 px-3 text-left text-[12px] leading-[16px] font-medium text-[#7B7266]">Rincian barang</th>
                        <th class="py-2.5 px-3 text-right text-[12px] leading-[16px] font-medium text-[#7B7266] w-[128px]">Harga satuan</th>
                        <th class="py-2.5 px-3 text-center text-[12px] leading-[16px] font-medium text-[#7B7266] w-[72px]">Jumlah</th>
                        <th class="py-2.5 px-3 text-right text-[12px] leading-[16px] font-medium text-[#7B7266] w-[128px]">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6E0D6]">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3.5 px-3">
                                <p class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">{{ $item->product_name }}</p>
                                <p class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">Berat {{ number_format($item->weight_grams, 0, ',', '.') }} g</p>
                            </td>
                            <td class="py-3.5 px-3 text-right font-mono text-[13px] leading-[20px] text-[#1F1B16] tabular-nums">{{ $item->formatted_price }}</td>
                            <td class="py-3.5 px-3 text-center font-mono text-[13px] leading-[20px] text-[#1F1B16] tabular-nums">{{ $item->quantity }}</td>
                            <td class="py-3.5 px-3 text-right font-mono text-[13px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">{{ $item->formatted_subtotal }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Right-aligned Totals Table (336px) -->
        <div class="flex justify-end">
            <div class="w-full sm:w-[336px] space-y-1">
                <div class="py-1.5 px-3 flex items-center justify-between text-[13px] leading-[20px]">
                    <span class="text-[#5E554A]">Subtotal produk</span>
                    <span class="font-mono text-[#1F1B16] tabular-nums">Rp {{ number_format($order->items_total, 0, ',', '.') }}</span>
                </div>
                <div class="py-1.5 px-3 flex items-center justify-between text-[13px] leading-[20px]">
                    <span class="text-[#5E554A]">Biaya pengiriman</span>
                    <span class="font-mono text-[#1F1B16] tabular-nums">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                </div>
                <div class="py-2.5 px-3 rounded-[8px] bg-[#F7F4EE] border border-[#E6E0D6] flex items-center justify-between">
                    <span class="text-[14px] leading-[20px] font-medium text-[#1F1B16]">Total pembayaran</span>
                    <span class="font-mono text-[16px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">{{ $order->formatted_grand_total }}</span>
                </div>
            </div>
        </div>

        <!-- Footer: Verification Stamp + Hash -->
        <div class="pt-5 border-t border-[#E6E0D6] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[6px] bg-[#ECF7F0] border border-dashed border-[#15803D] text-[#15803D]">
                    <x-unslop-icon name="shield_check" :size="16" class="text-[#15803D]" />
                    <span class="font-mono text-[11px] leading-[16px] font-medium">Dokumen resmi terverifikasi</span>
                </div>
                <p class="text-[11px] leading-[16px] text-[#7B7266]">
                    Bukti transaksi sah yang diterbitkan otomatis oleh sistem Reloo
                </p>
            </div>

            <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                Hash {{ $hashId }}
            </span>
        </div>

    </div>
</body>
</html>
