<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }} · Reloo</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #1F1B16;
            background-color: #FFFFFF;
            margin: 0;
            padding: 24px;
        }
        .sheet {
            border: 1px solid #E6E0D6;
            border-radius: 10px;
            padding: 24px;
            background-color: #FDFBF7;
        }
        .header-table, .meta-table, .items-table, .totals-table, .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table {
            border-bottom: 1px solid #E6E0D6;
            margin-bottom: 18px;
        }
        .header-table td {
            padding-bottom: 14px;
            vertical-align: top;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: -0.6px;
            color: #1F1B16;
            margin: 0 0 4px 0;
        }
        .brand-dot-violet {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background-color: #5B21E6;
            margin-left: 2px;
            vertical-align: middle;
        }
        .brand-dot-pink {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background-color: #FA26A0;
            margin-left: 2px;
            vertical-align: middle;
        }
        .muted {
            color: #7B7266;
            font-size: 10px;
        }
        .secondary {
            color: #5E554A;
        }
        .invoice-title {
            font-size: 20px;
            font-weight: normal;
            color: #1F1B16;
            margin: 0 0 4px 0;
        }
        .mono {
            font-family: DejaVu Sans Mono, monospace;
        }
        .meta-box {
            background-color: #F7F4EE;
            border: 1px solid #E6E0D6;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .meta-table td {
            width: 50%;
            padding: 12px 14px;
            vertical-align: top;
        }
        .meta-table td + td {
            border-left: 1px solid #E6E0D6;
        }
        .meta-label {
            font-size: 10px;
            font-weight: bold;
            color: #7B7266;
            margin-bottom: 4px;
        }
        .items-table {
            margin-bottom: 18px;
        }
        .items-table th {
            background-color: #F7F4EE;
            border-top: 1px solid #E6E0D6;
            border-bottom: 1px solid #E6E0D6;
            padding: 8px 10px;
            font-size: 10px;
            font-weight: bold;
            color: #7B7266;
            text-align: left;
        }
        .items-table td {
            border-bottom: 1px solid #E6E0D6;
            padding: 10px;
            vertical-align: top;
        }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .totals-wrap {
            width: 46%;
            margin-left: auto;
            margin-bottom: 18px;
        }
        .totals-table td {
            padding: 5px 8px;
            font-size: 11px;
        }
        .grand-total-row td {
            background-color: #F7F4EE;
            border: 1px solid #E6E0D6;
            font-weight: bold;
            font-size: 12px;
            padding: 9px 10px;
        }
        .footer-table {
            border-top: 1px solid #E6E0D6;
            padding-top: 12px;
        }
        .footer-table td {
            padding-top: 12px;
            vertical-align: bottom;
        }
        .stamp {
            display: inline-block;
            padding: 5px 10px;
            border: 1px dashed #15803D;
            background-color: #ECF7F0;
            color: #15803D;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
@php
    $address = $order->shipping_address ?? [];
    $paymentLabel = match ($order->payment?->payment_method) {
        'mock_qris', 'qris' => 'QRIS',
        'mock_bank_transfer', 'bca_transfer', 'mandiri_transfer' => 'Transfer Bank',
        default => $order->payment?->payment_method ?? '-',
    };
    $paymentStatusLabel = $order->payment?->status?->getLabel() ?? '-';
    $paymentStatusColor = $order->payment?->status?->textHex() ?? '#5E554A';
    $hashId = substr(md5($order->order_number . ($order->created_at?->toIso8601String() ?? '')), 0, 16);
@endphp

<div class="sheet">
    <table class="header-table">
        <tr>
            <td>
                <div class="brand">REL<span class="brand-dot-violet"></span><span class="brand-dot-pink"></span></div>
                <div class="muted">Marketplace preloved &middot; Indonesia</div>
                <div class="secondary">PT Reloo Marketplace Indonesia</div>
            </td>
            <td class="text-right">
                <div class="invoice-title">Invoice resmi</div>
                <div class="mono" style="font-weight: bold; font-size: 12px;">{{ $order->order_number }}</div>
                <div class="muted mono">Tanggal {{ $order->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td>
                    <div class="meta-label">Pengiriman ditujukan kepada</div>
                    <div style="font-weight: bold;">
                        {{ $address['recipient_name'] ?? ($order->user?->name ?? '-') }}
                        &middot;
                        <span class="mono">{{ $address['phone_number'] ?? ($order->user?->phone ?? '-') }}</span>
                    </div>
                    <div class="secondary">
                        {{ $address['address_line'] ?? '-' }}<br>
                        @if(!empty($address['district_name'])){{ $address['district_name'] }}, @endif{{ $address['city_name'] ?? '-' }}, {{ $address['province_name'] ?? '-' }} {{ $address['postal_code'] ?? '' }}
                    </div>
                </td>
                <td>
                    <div class="meta-label">Logistik dan status pembayaran</div>
                    <div>
                        Kurir: {{ $order->shipment?->courierLabel() ?? '-' }}
                    </div>
                    <div class="mono" style="font-weight: bold;">
                        Resi: {{ $order->shipment?->tracking_number ?: 'Menunggu input resi' }}
                    </div>
                    <div class="mono" style="font-weight: bold; color: {{ $paymentStatusColor }};">
                        Pembayaran: {{ $paymentLabel }} &middot; {{ $paymentStatusLabel }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>Rincian barang</th>
                <th class="text-right" style="width: 115px;">Harga satuan</th>
                <th class="text-center" style="width: 60px;">Jumlah</th>
                <th class="text-right" style="width: 115px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>
                        <div style="font-weight: bold;">{{ $item->product_name }}</div>
                        <div class="muted mono">
                            @if($item->product_sku)SKU {{ $item->product_sku }} &middot; @endif
                            Berat {{ number_format($item->weight_grams, 0, ',', '.') }} g
                        </div>
                    </td>
                    <td class="text-right mono">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-center mono">{{ $item->quantity }}</td>
                    <td class="text-right mono" style="font-weight: bold;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-wrap">
        <table class="totals-table">
            <tr>
                <td class="secondary">Subtotal produk</td>
                <td class="text-right mono">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="secondary">Biaya pengiriman</td>
                <td class="text-right mono">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
            </tr>
            <tr class="grand-total-row">
                <td>Total pembayaran</td>
                <td class="text-right mono">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <table class="footer-table">
        <tr>
            <td>
                <div class="stamp">Dokumen resmi terverifikasi</div>
                <div class="muted" style="margin-top: 6px;">
                    Bukti transaksi sah yang diterbitkan otomatis oleh sistem Reloo
                </div>
            </td>
            <td class="text-right muted mono">
                Hash {{ $hashId }}
            </td>
        </tr>
    </table>
</div>
</body>
</html>
