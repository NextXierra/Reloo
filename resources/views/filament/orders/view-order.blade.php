@php
    use App\Enums\OrderStatus;
    use App\Enums\PaymentStatus;
    use App\Enums\ShippingStatus;
    use Illuminate\Support\Carbon;

    /** @var \App\Models\Order $record */
    $record = $this->getRecord();
    $record->loadMissing(['user', 'items.product', 'payment', 'shipment']);

    $payment = $record->payment;
    $shipment = $record->shipment;
    $proofUrl = $payment?->proofUrl();

    $totalWeight = (int) $record->items->sum('weight_grams');
    $addr = is_array($record->shipping_address) ? $record->shipping_address : [];

    $addressRegion = collect([
        $addr['district_name'] ?? null,
        $addr['city_name'] ?? null,
        trim(collect([$addr['province_name'] ?? null, $addr['postal_code'] ?? null])->filter()->implode(' ')),
    ])->filter()->implode(', ');

    $fullAddress = collect([
        $addr['address_line'] ?? null,
        $addressRegion !== '' ? $addressRegion : null,
    ])->filter()->implode(', ');

    $paymentMethodLabel = match (true) {
        $payment === null => '-',
        $payment->gateway === 'manual_transfer' => 'Transfer manual',
        default => $payment->methodLabel(),
    };

    $canVerifyPayment = $payment?->status === PaymentStatus::WaitingVerification;
    $canAdvanceTracking = $record->status === OrderStatus::Shipped
        && $shipment !== null
        && $shipment->status !== ShippingStatus::Delivered;
    $canCancelOrder = ! in_array($record->status, [OrderStatus::Completed, OrderStatus::Cancelled], true);

    $trackingHistory = is_array($shipment?->mock_tracking_history)
        ? array_reverse($shipment->mock_tracking_history)
        : [];
@endphp

<div class="reloo-order-view" style="display: flex; flex-direction: column; gap: 24px;">
    <style>
        .reloo-order-view .reloo-order-split {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
            gap: 28px;
            align-items: start;
        }
        @media (max-width: 1023px) {
            .reloo-order-view .reloo-order-split {
                grid-template-columns: minmax(0, 1fr);
                gap: 20px;
            }
        }
        .reloo-order-view .reloo-tracking-input {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            font-family: 'Geist Mono', monospace;
            font-size: 13px;
            line-height: 20px;
            background-color: #F4F4F5;
            border: 1px solid #E5E5E7;
            border-radius: 8px;
            color: #171717;
            box-sizing: border-box;
            transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
        }
        .reloo-order-view .reloo-tracking-input::placeholder {
            color: #737373;
        }
        .reloo-order-view .reloo-tracking-input:focus {
            background-color: #FFFFFF;
            border-color: #5B21E6;
            box-shadow: 0 0 0 3px rgba(91, 33, 230, 0.14);
            outline: none;
        }
        .reloo-order-view .reloo-order-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            box-sizing: border-box;
            transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease, opacity 150ms ease;
        }
        .reloo-order-view .reloo-order-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .reloo-order-view .reloo-order-btn-dark {
            height: 40px;
            padding: 0 16px;
            font-size: 13px;
            line-height: 20px;
            background-color: #171717;
            color: #FFFFFF;
            border: 1px solid #171717;
        }
        .reloo-order-view .reloo-order-btn-dark:hover {
            background-color: #2B2B2E;
            border-color: #2B2B2E;
        }
        .reloo-order-view .reloo-order-btn-sec {
            height: 36px;
            padding: 0 14px;
            font-size: 12px;
            line-height: 16px;
            background-color: #F4F4F5;
            color: #171717;
            border: 1px solid #E5E5E7;
        }
        .reloo-order-view .reloo-order-btn-sec:hover {
            background-color: #EAEAEB;
        }
        .reloo-order-view .reloo-order-btn-danger {
            height: 36px;
            padding: 0 14px;
            font-size: 13px;
            line-height: 20px;
            background-color: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
        }
        .reloo-order-view .reloo-order-btn-danger:hover {
            background-color: #FEE2E2;
        }
        .reloo-order-view .u-status-dot {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            line-height: 16px;
            font-weight: 500;
            white-space: nowrap;
        }
        .reloo-order-view .u-status-dot--tag {
            padding: 4px 9px;
            border-radius: 6px;
            border-width: 1px;
            border-style: solid;
        }
        .reloo-order-view .u-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            flex-shrink: 0;
            display: inline-block;
        }
        .reloo-order-view .reloo-proof-link:hover {
            border-color: #D4D4D8 !important;
        }
    </style>

    {{-- Top Summary Strip Card --}}
    <section
        class="reloo-graphite-card"
        style="background: #FFFFFF; border: 1px solid #E5E5E7; border-radius: 16px; padding: 20px 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;"
    >
        <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px;">
                <span class="reloo-mono" style="font-size: 18px; line-height: 24px; font-weight: 500; color: #171717; font-variant-numeric: tabular-nums;">
                    {{ $record->order_number }}
                </span>
                <x-status-dot :meta="$record->status->statusMeta()" :tag="true" />
            </div>

            <p style="margin: 0; font-size: 13px; line-height: 20px; color: #737373;">
                Dipesan {{ $record->created_at?->timezone('Asia/Jakarta')->format('d M Y, H:i:s') ?? '-' }} WIB · {{ $record->user?->name ?? 'Pelanggan dihapus' }}@if($record->user?->email) ({{ $record->user->email }})@endif
            </p>
        </div>

        <div style="text-align: right; flex-shrink: 0;">
            <p style="margin: 0; font-size: 12px; line-height: 16px; color: #737373;">Total tagihan</p>
            <p class="reloo-mono" style="margin: 2px 0 0; font-size: 20px; line-height: 28px; font-weight: 500; color: #171717; font-variant-numeric: tabular-nums;">
                {{ $record->formattedTotal() }}
            </p>
        </div>
    </section>

    {{-- 2:1 Responsive Fulfillment Split --}}
    <div class="reloo-order-split">

        {{-- Left Column (2fr): Manifest + Destination --}}
        <div style="display: flex; flex-direction: column; gap: 24px; min-width: 0;">

            {{-- 1. Manifes barang --}}
            <section
                class="reloo-graphite-card"
                style="background: #FFFFFF; border: 1px solid #E5E5E7; border-radius: 16px; padding: 24px;"
            >
                <div style="padding-bottom: 12px; border-bottom: 1px solid #E5E5E7; display: flex; align-items: center; justify-content: space-between; gap: 16px;">
                    <h2 style="margin: 0; font-size: 15px; line-height: 20px; font-weight: 500; color: #171717;">
                        Manifes barang
                    </h2>
                    <span class="reloo-mono" style="font-size: 12px; line-height: 16px; color: #737373; white-space: nowrap; font-variant-numeric: tabular-nums;">
                        {{ $record->items->count() }} item · {{ $totalWeight }} g
                    </span>
                </div>

                <div>
                    @forelse ($record->items as $item)
                        @php
                            $thumbUrl = $item->product?->primaryImageUrl();
                        @endphp
                        <div style="padding: 14px 0; display: flex; align-items: center; justify-content: space-between; gap: 16px; @if (! $loop->first) border-top: 1px solid #E5E5E7; @endif">
                            <div style="display: flex; align-items: center; gap: 16px; min-width: 0;">
                                <div style="width: 56px; height: 56px; border-radius: 8px; background: #F4F4F5; border: 1px solid #E5E5E7; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                    @if ($thumbUrl)
                                        <img
                                            src="{{ $thumbUrl }}"
                                            alt="{{ $item->product_name }}"
                                            style="width: 100%; height: 100%; object-fit: cover; display: block;"
                                        >
                                    @else
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#737373" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
                                            <path d="m3.3 7 8.7 5 8.7-5"></path>
                                            <path d="M12 22V12"></path>
                                        </svg>
                                    @endif
                                </div>

                                <div style="min-width: 0;">
                                    <h3 style="margin: 0; font-size: 14px; line-height: 20px; font-weight: 500; color: #171717; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $item->product_name }}
                                    </h3>
                                    <p class="reloo-mono" style="margin: 4px 0 0; font-size: 12px; line-height: 16px; color: #737373; font-variant-numeric: tabular-nums;">
                                        {{ $item->quantity }} unit × Rp {{ number_format((int) $item->price, 0, ',', '.') }} · {{ (int) $item->weight_grams }} g
                                    </p>
                                </div>
                            </div>

                            <span class="reloo-mono" style="font-size: 14px; line-height: 20px; font-weight: 500; color: #171717; white-space: nowrap; font-variant-numeric: tabular-nums;">
                                Rp {{ number_format((int) $item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @empty
                        <p style="margin: 16px 0 0; font-size: 13px; line-height: 20px; color: #737373;">
                            Tidak ada item dalam pesanan ini.
                        </p>
                    @endforelse
                </div>

                <div style="margin-top: 4px; padding-top: 16px; border-top: 1px solid #E5E5E7; display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; font-size: 13px; line-height: 20px;">
                        <span style="color: #525252;">Subtotal produk</span>
                        <span class="reloo-mono" style="font-weight: 500; color: #171717; font-variant-numeric: tabular-nums;">
                            Rp {{ number_format((int) $record->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; font-size: 13px; line-height: 20px;">
                        <span style="color: #525252;">
                            Biaya pengiriman{{ $shipment ? ' ('.$shipment->courierLabel().')' : '' }}
                        </span>
                        <span class="reloo-mono" style="font-weight: 500; color: #171717; font-variant-numeric: tabular-nums;">
                            Rp {{ number_format((int) $record->shipping_cost, 0, ',', '.') }}
                        </span>
                    </div>

                    <div style="margin-top: 4px; padding-top: 12px; border-top: 1px solid #E5E5E7; display: flex; align-items: baseline; justify-content: space-between; gap: 16px;">
                        <span style="font-size: 14px; line-height: 20px; font-weight: 500; color: #171717;">
                            Total tagihan
                        </span>
                        <span class="reloo-mono" style="font-size: 18px; line-height: 24px; font-weight: 500; color: #171717; font-variant-numeric: tabular-nums;">
                            {{ $record->formattedTotal() }}
                        </span>
                    </div>
                </div>
            </section>

            {{-- 2. Alamat tujuan --}}
            <section
                class="reloo-graphite-card"
                style="background: #FFFFFF; border: 1px solid #E5E5E7; border-radius: 16px; padding: 24px;"
            >
                <div style="padding-bottom: 12px; border-bottom: 1px solid #E5E5E7; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px;">
                    <h2 style="margin: 0; font-size: 15px; line-height: 20px; font-weight: 500; color: #171717;">
                        Alamat tujuan
                    </h2>
                    @if ($shipment)
                        <span class="reloo-mono" style="font-size: 12px; line-height: 16px; color: #737373; white-space: nowrap;">
                            {{ strtoupper($shipment->courier_code) }} · {{ $shipment->courier_service }}
                        </span>
                    @endif
                </div>

                <div style="border-radius: 12px; background: #F4F4F5; border: 1px solid #E5E5E7; padding: 16px; display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                        <span style="font-size: 13px; line-height: 20px; font-weight: 500; color: #171717;">
                            {{ $addr['recipient_name'] ?? '-' }}
                        </span>
                        <span class="reloo-mono" style="font-size: 12px; line-height: 16px; color: #737373;">
                            {{ $addr['phone_number'] ?? '-' }}
                        </span>
                    </div>

                    <p style="margin: 0; font-size: 13px; line-height: 20px; color: #525252;">
                        {{ $fullAddress !== '' ? $fullAddress : '-' }}
                    </p>

                    @if (filled($record->customer_note))
                        <div style="padding-top: 12px; margin-top: 4px; border-top: 1px solid #E5E5E7; font-size: 12px; line-height: 18px; color: #737373;">
                            Catatan pembeli: "{{ rtrim((string) $record->customer_note, '.') }}"
                        </div>
                    @endif
                </div>
            </section>

        </div>

        {{-- Right Column (1fr): Payment Verification, Shipment & Cancellation --}}
        <div style="display: flex; flex-direction: column; gap: 20px; min-width: 0;">

            {{-- 1. Verifikasi pembayaran --}}
            <section
                class="reloo-graphite-card"
                style="background: #FFFFFF; border: 1px solid #E5E5E7; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; gap: 16px;"
            >
                <div style="padding-bottom: 12px; border-bottom: 1px solid #E5E5E7; display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <h2 style="margin: 0; font-size: 15px; line-height: 20px; font-weight: 500; color: #171717;">
                            Verifikasi pembayaran
                        </h2>
                        <span class="reloo-mono" style="font-size: 11px; line-height: 16px; color: #737373; white-space: nowrap;">
                            {{ $paymentMethodLabel }}
                        </span>
                    </div>

                    @if ($payment)
                        <div>
                            <x-status-dot :meta="$payment->status->statusMeta()" :tag="true" />
                        </div>
                    @endif
                </div>

                @if ($payment?->paid_at)
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 12px; line-height: 16px;">
                        <span style="color: #737373;">Waktu lunas</span>
                        <span class="reloo-mono" style="font-weight: 500; color: #171717; font-variant-numeric: tabular-nums;">
                            {{ $payment->paid_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                        </span>
                    </div>
                @endif

                @if ($proofUrl)
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <span style="font-size: 12px; line-height: 16px; font-weight: 500; color: #525252;">
                            Bukti transfer
                        </span>
                        <a
                            href="{{ $proofUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Buka foto ukuran penuh"
                            class="reloo-proof-link"
                            style="display: block; width: 100%; height: 176px; border-radius: 12px; overflow: hidden; border: 1px solid #E5E5E7; background: #F4F4F5; padding: 4px; box-sizing: border-box; transition: border-color 150ms ease;"
                        >
                            <img
                                src="{{ $proofUrl }}"
                                alt="Bukti transfer pembayaran"
                                style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; display: block;"
                            >
                        </a>
                    </div>
                @elseif ($payment && $payment->status !== PaymentStatus::Paid)
                    <p style="margin: 0; font-size: 12px; line-height: 18px; color: #737373;">
                        Belum ada bukti transfer yang diunggah oleh pelanggan
                    </p>
                @endif

                @if ($canVerifyPayment)
                    <button
                        type="button"
                        wire:click="mountAction('verify_payment')"
                        wire:loading.attr="disabled"
                        class="reloo-btn-primary reloo-order-btn reloo-order-btn-dark"
                    >
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                        <span>Konfirmasi lunas</span>
                    </button>
                @endif
            </section>

            {{-- 2. Pengiriman & resi --}}
            <section
                class="reloo-graphite-card"
                style="background: #FFFFFF; border: 1px solid #E5E5E7; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; gap: 16px;"
            >
                <div style="padding-bottom: 12px; border-bottom: 1px solid #E5E5E7; display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    <h2 style="margin: 0; font-size: 15px; line-height: 20px; font-weight: 500; color: #171717;">
                        Pengiriman &amp; resi
                    </h2>
                    @if ($shipment)
                        <x-status-dot :meta="$shipment->status->statusMeta()" />
                    @else
                        <x-status-dot label="Menunggu" dot="#737373" text-color="#737373" />
                    @endif
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12px; line-height: 16px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                        <span style="color: #737373;">Ekspedisi</span>
                        <span class="reloo-mono" style="font-weight: 500; color: #171717;">
                            {{ $shipment ? strtoupper($shipment->courier_code) : '-' }}
                        </span>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                        <span style="color: #737373;">Layanan</span>
                        <span class="reloo-mono" style="font-weight: 500; color: #171717;">
                            {{ $shipment?->courier_service ?? '-' }}
                        </span>
                    </div>
                </div>

                @if ($shipment && filled($shipment->tracking_number))
                    <div style="border-radius: 12px; background: #F4F4F5; border: 1px solid #E5E5E7; padding: 14px; display: flex; flex-direction: column; gap: 8px; font-size: 12px; line-height: 16px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                            <span style="color: #737373;">Nomor resi (AWB)</span>
                            <span class="reloo-mono" style="font-weight: 500; color: #16A34A; font-variant-numeric: tabular-nums;">
                                {{ $shipment->tracking_number }}
                            </span>
                        </div>

                        @if ($shipment->shipped_at)
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-top: 8px; border-top: 1px solid #E5E5E7;">
                                <span style="color: #737373;">Dikirim pada</span>
                                <span class="reloo-mono" style="color: #171717; font-variant-numeric: tabular-nums;">
                                    {{ $shipment->shipped_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                </span>
                            </div>
                        @endif

                        @if ($shipment->delivered_at)
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-top: 8px; border-top: 1px solid #E5E5E7;">
                                <span style="color: #737373;">Diterima pada</span>
                                <span class="reloo-mono" style="color: #15803D; font-weight: 500; font-variant-numeric: tabular-nums;">
                                    {{ $shipment->delivered_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                </span>
                            </div>
                        @endif
                    </div>
                @endif

                <div style="padding-top: 12px; border-top: 1px solid #E5E5E7; display: flex; flex-direction: column; gap: 12px;">
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <label for="order-tracking-number" style="font-size: 12px; line-height: 16px; font-weight: 500; color: #525252;">
                            Nomor resi ekspedisi
                        </label>
                        <input
                            id="order-tracking-number"
                            type="text"
                            wire:model="manualTrackingNumber"
                            placeholder="Contoh: JNE9988776655"
                            class="reloo-tracking-input"
                        >
                    </div>

                    <button
                        type="button"
                        wire:click="saveTrackingAndShip"
                        wire:loading.attr="disabled"
                        class="reloo-btn-primary reloo-order-btn reloo-order-btn-dark"
                    >
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"></path>
                            <path d="M15 18H9"></path>
                            <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"></path>
                            <circle cx="17" cy="18" r="2"></circle>
                            <circle cx="7" cy="18" r="2"></circle>
                        </svg>
                        <span>Simpan resi &amp; kirim</span>
                    </button>

                    @if ($canAdvanceTracking)
                        <button
                            type="button"
                            wire:click="mountAction('advance_tracking')"
                            wire:loading.attr="disabled"
                            class="reloo-btn-secondary reloo-order-btn reloo-order-btn-sec"
                        >
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"></path>
                                <path d="M21 3v5h-5"></path>
                            </svg>
                            <span>Perbarui status pengiriman</span>
                        </button>
                    @endif
                </div>

                @if ($trackingHistory !== [])
                    <div style="border-radius: 12px; background: #F4F4F5; border: 1px solid #E5E5E7; padding: 14px; display: flex; flex-direction: column; gap: 10px;">
                        <div style="padding-bottom: 8px; border-bottom: 1px solid #E5E5E7; font-size: 12px; line-height: 16px; font-weight: 500; color: #171717;">
                            Riwayat pelacakan resi
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            @foreach ($trackingHistory as $entry)
                                @php
                                    $timestamp = '-';
                                    if (! empty($entry['at'])) {
                                        try {
                                            $timestamp = Carbon::parse($entry['at'])->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB';
                                        } catch (\Throwable) {
                                            $timestamp = (string) $entry['at'];
                                        }
                                    }
                                @endphp
                                <div style="border-left: 2px solid {{ $loop->first ? '#171717' : '#D4D4D8' }}; padding-left: 10px;">
                                    <div class="reloo-mono" style="font-size: 11px; line-height: 15px; color: #737373; font-variant-numeric: tabular-nums;">
                                        {{ $timestamp }}
                                    </div>
                                    <div style="font-size: 12px; line-height: 16px; font-weight: 500; color: #171717; margin-top: 2px;">
                                        {{ $entry['label'] ?? '-' }}
                                    </div>
                                    @if (! empty($entry['note']))
                                        <div style="font-size: 12px; line-height: 16px; color: #525252; margin-top: 2px;">
                                            {{ $entry['note'] }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            {{-- 3. Quiet Danger Cancellation Card --}}
            @if ($canCancelOrder)
                <section
                    class="reloo-graphite-card"
                    style="background: #FFFFFF; border: 1px solid #E5E5E7; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; gap: 12px;"
                >
                    <p style="margin: 0; font-size: 12px; line-height: 18px; color: #737373;">
                        Pembatalan otomatis mengembalikan stok produk ke inventaris
                    </p>

                    <button
                        type="button"
                        wire:click="mountAction('cancel_and_restock')"
                        wire:loading.attr="disabled"
                        class="reloo-btn-danger reloo-order-btn reloo-order-btn-danger"
                    >
                        Batalkan pesanan
                    </button>
                </section>
            @endif

        </div>

    </div>
</div>
