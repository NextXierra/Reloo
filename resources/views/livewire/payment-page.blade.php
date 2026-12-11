@php
    $isPaid = $payment?->status === \App\Enums\PaymentStatus::Paid;
    $isCancelled = $this->order->status === \App\Enums\OrderStatus::Cancelled
        || in_array($payment?->status, [\App\Enums\PaymentStatus::Expired, \App\Enums\PaymentStatus::Failed], true);
    $isQris = $payment?->isQris() ?? true;
    $isVa = $payment?->isVirtualAccount() ?? false;
    $isManual = ! $isQris && ! $isVa;
    $isExpired = $payment?->expires_at?->isPast() ?? false;
    $isPending = ! $isPaid && ! $isCancelled;

    $statusMeta = $order->status === \App\Enums\OrderStatus::PendingPayment
        ? $order->status->statusMeta()
        : ($payment ? $payment->status->statusMeta() : $order->status->statusMeta());

    $heading = match (true) {
        $isPaid => 'Pembayaran terkonfirmasi',
        $isCancelled => 'Pembayaran berakhir',
        $isVa => $payment->bankName(),
        $isManual => 'Transfer bank manual',
        default => 'Pindai kode QRIS',
    };

    $subheading = match (true) {
        $isPaid => 'Dana telah diterima dan pesanan Anda sedang diproses untuk pengiriman',
        $isCancelled => 'Transaksi ini tidak lagi aktif karena melewati batas waktu atau dibatalkan',
        $isVa => 'Transfer tepat sesuai nominal tagihan ke nomor Virtual Account di bawah ini',
        $isManual => 'Lakukan transfer ke rekening tujuan lalu unggah bukti transfer Anda',
        default => 'Buka aplikasi mobile banking atau dompet digital untuk memindai QRIS',
    };

    $qrData = (string) ($payment?->payload['qr_string'] ?? $payment?->transaction_id ?? $order->order_number);
    $qrSize = 29;
    $instructions = $payment?->paymentInstructions() ?? [];
    $vaRaw = $payment?->vaNumber() ?? '';
    $vaFormatted = $payment?->formattedVaNumber() ?? '-';
@endphp

<div @if($isPending && ! $isExpired) wire:poll.5s @endif class="max-w-[896px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <!-- Centered Header -->
    <div class="pb-6 border-b border-[#E6E0D6] flex flex-col items-center text-center gap-3">
        <x-status-dot :meta="$statusMeta" :tag="true" size="12" />
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            {{ $isPaid ? 'Pembayaran berhasil' : 'Selesaikan pembayaran' }}
        </h1>
        <p class="font-mono text-[13px] leading-[20px] text-[#7B7266] tabular-nums">
            {{ $order->order_number }}
        </p>
    </div>

    @if($feedback)
        @php
            $feedbackIsPositive = $isPaid;
            $feedbackIsNegative = $isCancelled;
        @endphp
        <div class="p-4 rounded-[12px] text-[13px] border {{ $feedbackIsPositive ? 'bg-[#ECF7F0] border-[#CFE5D5] text-[#15803D]' : ($feedbackIsNegative ? 'bg-[#FDF0F0] border-[#EACACA] text-[#B91C1C]' : 'bg-[#FDF6E7] border-[#EAD7B0] text-[#A16207]') }}">
            {{ $feedback }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-[minmax(0,500px)_minmax(0,308px)] justify-between gap-6 items-start">

        <!-- Left: Payment Action Card (500px) -->
        <div class="u-card-warm p-7 space-y-5 text-center">
            <div class="pb-4 border-b border-[#E6E0D6] space-y-1">
                <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                    {{ $heading }}
                </h2>
                <p class="text-[13px] leading-[20px] text-[#7B7266]">
                    {{ $subheading }}
                </p>
            </div>

            @if($isPaid)
                <div class="p-5 rounded-[12px] bg-[#ECF7F0] border border-[#CFE5D5] text-[#15803D] text-[13px] leading-[20px] space-y-2 text-left">
                    <p class="font-medium">Pembayaran sebesar {{ $order->formattedTotal() }} telah diterima</p>
                    <p class="text-[#5E554A]">
                        Metode: {{ $payment?->methodLabel() ?? 'QRIS' }}
                        @if($payment?->paid_at)
                            &middot; {{ $payment->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                        @endif
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-2 pt-1">
                    <a href="{{ route('orders.show', $order) }}" wire:navigate class="u-btn u-btn-warm-primary h-10 flex-1 text-[13px]">
                        Pantau status pesanan
                    </a>
                    <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="u-btn u-btn-warm-secondary h-10 px-4 text-[13px]">
                        Unduh invoice
                    </a>
                </div>
            @elseif($isCancelled)
                <div class="p-5 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[#B91C1C] text-[13px] leading-[20px] space-y-1 text-left">
                    <p class="font-medium">Pembayaran kedaluwarsa atau dibatalkan</p>
                    <p class="text-[#5E554A]">Stok produk telah dikembalikan ke etalase. Silakan buat pesanan baru jika masih berminat</p>
                </div>

                <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                    Kembali ke katalog
                </a>
            @elseif($isVa)
                <div x-data="{ copiedVa: false, copiedAmount: false }" class="space-y-4 text-left">
                    <div class="rounded-[12px] bg-[#F7F4EE] border border-[#E6E0D6] p-4 flex items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <span class="text-[12px] text-[#7B7266] block">Bank tujuan</span>
                            <span class="text-[14px] font-medium text-[#1F1B16] block">{{ $payment->bankName() }}</span>
                            <span class="text-[12px] text-[#5E554A] block">{{ $payment->payload['account_name'] ?? 'PT Reloo Marketplace Indonesia' }}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-[6px] bg-[#EFE9DF] border border-[#E6E0D6] font-mono text-[12px] font-medium text-[#1F1B16] shrink-0">
                            {{ $payment->bankCode() }}
                        </span>
                    </div>

                    <div class="rounded-[12px] bg-[#EFE9DF] border border-[#E6E0D6] p-4 space-y-2">
                        <span class="text-[12px] text-[#7B7266] block">Nomor Virtual Account</span>
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-mono text-[20px] sm:text-[22px] leading-[28px] font-medium text-[#1F1B16] tabular-nums tracking-[0.02em] break-all">
                                {{ $vaFormatted }}
                            </span>
                            <button
                                type="button"
                                x-on:click="navigator.clipboard?.writeText('{{ $vaRaw }}'); copiedVa = true; setTimeout(() => copiedVa = false, 2000)"
                                class="u-btn u-btn-warm-secondary h-8 px-3 rounded-[6px] text-[12px] bg-[#FDFBF7] shrink-0"
                            >
                                <x-unslop-icon name="copy" :size="14" />
                                <span x-text="copiedVa ? 'Tersalin' : 'Salin'">Salin</span>
                            </button>
                        </div>
                    </div>

                    <div class="rounded-[12px] bg-[#F7F4EE] border border-[#E6E0D6] p-4 space-y-1">
                        <span class="text-[12px] text-[#7B7266] block">Total pembayaran</span>
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-mono text-[22px] leading-[28px] font-medium text-[#1F1B16] tabular-nums">
                                {{ $order->formattedTotal() }}
                            </span>
                            <button
                                type="button"
                                x-on:click="navigator.clipboard?.writeText('{{ $order->total_amount }}'); copiedAmount = true; setTimeout(() => copiedAmount = false, 2000)"
                                class="u-btn u-btn-warm-secondary h-8 px-3 rounded-[6px] text-[12px] bg-[#FDFBF7] shrink-0"
                            >
                                <x-unslop-icon name="copy" :size="14" />
                                <span x-text="copiedAmount ? 'Tersalin' : 'Salin nominal'">Salin nominal</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[12px] px-1">
                        <span class="font-mono text-[#7B7266] tabular-nums">Ref {{ $payment?->transaction_id ?? '-' }}</span>
                        @if($payment?->expires_at)
                            <span class="font-mono text-[#A16207] tabular-nums">
                                Batas bayar {{ $payment->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </span>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-[#E6E0D6] space-y-3">
                        <button type="button" wire:click="checkStatus" wire:loading.attr="disabled" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                            Cek status pembayaran
                        </button>
                        <div class="flex items-center justify-center gap-2 text-[12px] leading-[16px] text-[#7B7266]">
                            <x-unslop-icon name="shield_check" :size="15" class="text-[#7B7266]" />
                            <span>Verifikasi otomatis setelah dana diterima</span>
                        </div>
                    </div>

                    @if($instructions !== [])
                        <details class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 text-left">
                            <summary class="text-[13px] font-medium text-[#1F1B16] cursor-pointer">
                                Cara pembayaran {{ $payment->bankName() }}
                            </summary>
                            <div class="mt-3 pt-3 border-t border-[#E6E0D6] space-y-4">
                                @foreach($instructions as $guide)
                                    <div class="space-y-1.5">
                                        <p class="text-[12px] font-medium text-[#1F1B16]">{{ $guide['title'] }}</p>
                                        <ol class="list-decimal list-inside space-y-1 text-[12px] leading-[18px] text-[#5E554A]">
                                            @foreach($guide['steps'] as $step)
                                                <li>{{ $step }}</li>
                                            @endforeach
                                        </ol>
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @endif
                </div>
            @elseif($isManual)
                <div class="space-y-4 text-left">
                    <div class="rounded-[12px] bg-[#EFE9DF] border border-[#E6E0D6] p-4 space-y-1 text-[13px]">
                        <span class="text-[12px] text-[#7B7266] block">Total nominal transfer</span>
                        <span class="font-mono text-[22px] leading-[28px] font-medium text-[#1F1B16] tabular-nums block">
                            {{ $order->formattedTotal() }}
                        </span>
                    </div>

                    @if(! empty($payment?->payload['bank_accounts']))
                        <div class="space-y-2">
                            @foreach($payment->payload['bank_accounts'] as $bank)
                                <div class="flex items-center justify-between gap-2 rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 py-2 text-[12px]">
                                    <span class="font-medium text-[#1F1B16]">{{ $bank['bank'] }} &middot; {{ $bank['name'] }}</span>
                                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">{{ $bank['account'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($payment?->status === \App\Enums\PaymentStatus::WaitingVerification)
                        <div class="p-4 rounded-[12px] bg-[#EFEAFE] border border-[#D7C9FA] text-[#5B21E6] text-[13px] leading-[20px]">
                            Bukti pembayaran telah diunggah dan sedang menunggu verifikasi admin
                        </div>
                    @endif

                    @if($payment?->proofUrl())
                        <a href="{{ $payment->proofUrl() }}" target="_blank" class="block overflow-hidden rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] p-2">
                            <img src="{{ $payment->proofUrl() }}" alt="Bukti transfer {{ $order->order_number }}" class="max-h-48 w-auto mx-auto rounded-[6px] object-contain" />
                        </a>
                    @endif

                    <form wire:submit="uploadProof" class="space-y-4">
                        <div>
                            <label for="payment_proof" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                                Upload bukti transfer (JPG, PNG, maks 2 MB)
                            </label>
                            <input
                                type="file"
                                id="payment_proof"
                                wire:model="proof"
                                accept="image/*"
                                class="w-full p-2.5 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[13px] text-[#1F1B16] file:mr-3 file:rounded-[6px] file:border-0 file:bg-[#FDFBF7] file:px-3 file:py-1 file:text-[12px] file:font-medium"
                            />
                            @error('proof')
                                <p class="mt-1 font-mono text-[11px] text-[#B91C1C]">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" wire:loading.attr="disabled" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                            Kirim bukti pembayaran
                        </button>
                    </form>
                </div>
            @else
                <!-- Realistic Version-3 QRIS Card -->
                <div x-data="{ copiedAmount: false }" class="space-y-4">
                    <div class="mx-auto max-w-[290px] rounded-[12px] border border-[#D5CEC2] bg-white p-4 space-y-3 text-center">
                        <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#E6E0D6] text-left">
                            <div>
                                <span class="font-mono text-[12px] font-semibold tracking-wide text-[#1F1B16] block">QRIS</span>
                                <span class="text-[11px] text-[#5E554A] block">{{ $payment?->payload['merchant_name'] ?? 'PT Reloo Marketplace Indonesia' }}</span>
                            </div>
                            <span class="font-mono text-[10px] text-[#7B7266] tabular-nums">
                                NMID {{ $payment?->payload['nmid'] ?? 'ID1026384719204' }}
                            </span>
                        </div>

                        <div class="flex justify-center">
                            <svg viewBox="-2 -2 {{ $qrSize + 4 }} {{ $qrSize + 4 }}" class="w-56 h-56" aria-label="Kode QRIS Reloo" role="img">
                                <rect x="-2" y="-2" width="{{ $qrSize + 4 }}" height="{{ $qrSize + 4 }}" fill="#FFFFFF" />
                                @for($r = 0; $r < $qrSize; $r++)
                                    @for($c = 0; $c < $qrSize; $c++)
                                        @php
                                            $inTL = $r < 7 && $c < 7;
                                            $inTR = $r < 7 && $c >= $qrSize - 7;
                                            $inBL = $r >= $qrSize - 7 && $c < 7;
                                            $inSepTL = ($r < 8 && $c === 7) || ($r === 7 && $c < 8);
                                            $inSepTR = ($r < 8 && $c === $qrSize - 8) || ($r === 7 && $c >= $qrSize - 8);
                                            $inSepBL = ($r >= $qrSize - 8 && $c === 7) || ($r === $qrSize - 8 && $c < 8);
                                            $inAlign = $r >= 20 && $r <= 24 && $c >= 20 && $c <= 24;
                                            $inTiming = ($r === 6 && $c >= 8 && $c <= $qrSize - 9) || ($c === 6 && $r >= 8 && $r <= $qrSize - 9);
                                            $inCenter = $r >= 13 && $r <= 15 && $c >= 13 && $c <= 15;

                                            $dark = false;
                                            if ($inTL || $inTR || $inBL) {
                                                $lr = $inBL ? $r - ($qrSize - 7) : $r;
                                                $lc = $inTR ? $c - ($qrSize - 7) : $c;
                                                $dark = $lr === 0 || $lr === 6 || $lc === 0 || $lc === 6 || ($lr >= 2 && $lr <= 4 && $lc >= 2 && $lc <= 4);
                                            } elseif ($inSepTL || $inSepTR || $inSepBL || $inCenter) {
                                                $dark = false;
                                            } elseif ($inAlign) {
                                                $ar = $r - 20;
                                                $ac = $c - 20;
                                                $dark = $ar === 0 || $ar === 4 || $ac === 0 || $ac === 4 || ($ar === 2 && $ac === 2);
                                            } elseif ($inTiming) {
                                                $dark = (($r + $c) % 2) === 0;
                                            } else {
                                                $hash = hash('sha256', $qrData.':'.$r.':'.$c);
                                                $dark = (hexdec(substr($hash, 0, 2)) % 2) === 0;
                                            }
                                        @endphp
                                        @if($dark)
                                            <rect x="{{ $c }}" y="{{ $r }}" width="1" height="1" fill="#1F1B16" />
                                        @endif
                                    @endfor
                                @endfor
                                <circle cx="14.0" cy="14.5" r="0.9" fill="#5B21E6" />
                                <circle cx="15.7" cy="14.5" r="0.9" fill="#FA26A0" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex flex-col items-center gap-2">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-[6px] bg-[#EFE9DF] border border-[#E6E0D6]">
                            <span class="text-[12px] leading-[16px] text-[#7B7266]">Referensi</span>
                            <span class="font-mono text-[12px] leading-[16px] font-medium text-[#1F1B16] tabular-nums">
                                {{ $payment?->transaction_id ?? '-' }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="font-mono text-[28px] leading-[36px] font-medium text-[#1F1B16] tabular-nums">
                                {{ $order->formattedTotal() }}
                            </span>
                            <button
                                type="button"
                                x-on:click="navigator.clipboard?.writeText('{{ $order->total_amount }}'); copiedAmount = true; setTimeout(() => copiedAmount = false, 2000)"
                                class="u-btn u-btn-warm-secondary h-7 px-2.5 rounded-[6px] text-[11px]"
                            >
                                <span x-text="copiedAmount ? 'Tersalin' : 'Salin'">Salin</span>
                            </button>
                        </div>

                        @if($payment?->expires_at)
                            <p class="font-mono text-[12px] leading-[16px] text-[#A16207] tabular-nums">
                                Berlaku hingga {{ $payment->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </p>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-[#E6E0D6] space-y-3">
                        <button type="button" wire:click="checkStatus" wire:loading.attr="disabled" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                            Cek status pembayaran
                        </button>
                        <div class="inline-flex items-center gap-2 text-[12px] leading-[16px] text-[#7B7266]">
                            <x-unslop-icon name="shield_check" :size="16" class="text-[#7B7266]" />
                            <span>Status diperbarui otomatis setelah pembayaran terkonfirmasi</span>
                        </div>
                    </div>

                    @if($instructions !== [])
                        <details class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 text-left">
                            <summary class="text-[13px] font-medium text-[#1F1B16] cursor-pointer">
                                Cara pembayaran QRIS
                            </summary>
                            <div class="mt-3 pt-3 border-t border-[#E6E0D6] space-y-2">
                                @foreach($instructions as $guide)
                                    <p class="text-[12px] font-medium text-[#1F1B16]">{{ $guide['title'] }}</p>
                                    <ol class="list-decimal list-inside space-y-1 text-[12px] leading-[18px] text-[#5E554A]">
                                        @foreach($guide['steps'] as $step)
                                            <li>{{ $step }}</li>
                                        @endforeach
                                    </ol>
                                @endforeach
                            </div>
                        </details>
                    @endif
                </div>
            @endif
        </div>

        <!-- Right: Rincian tagihan (308px) -->
        <div class="u-card-warm p-5 space-y-5 md:sticky md:top-24">
            <div class="pb-3 border-b border-[#E6E0D6]">
                <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                    Rincian tagihan
                </h2>
            </div>

            @if($order->items->isNotEmpty())
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        @php $thumbUrl = $item->product?->primaryImageUrl(); @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden">
                                @if($thumbUrl)
                                    <img src="{{ $thumbUrl }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover rounded-[4px]" />
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-[12px] leading-[16px] font-medium text-[#1F1B16] line-clamp-2">{{ $item->product_name }}</p>
                                <p class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums">
                                    {{ $item->quantity }}&times; Rp {{ number_format($item->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="pt-4 border-t border-[#E6E0D6] space-y-2 text-[12px] leading-[16px]">
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Metode</span>
                    <span class="font-medium text-[#1F1B16] text-right">{{ $payment?->methodLabel() ?? 'QRIS' }}</span>
                </div>
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Subtotal</span>
                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between gap-2 text-[#5E554A]">
                    <span>Ongkos kirim ({{ $order->shipment?->courierLabel() ?? 'Kurir' }})</span>
                    <span class="font-mono font-medium text-[#1F1B16] tabular-nums">
                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </span>
                </div>
                <div class="pt-3 border-t border-[#E6E0D6] flex justify-between items-baseline gap-2">
                    <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Total tagihan</span>
                    <span class="font-mono text-[16px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                        {{ $order->formattedTotal() }}
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-[#E6E0D6]">
                <a href="{{ route('orders.show', $order) }}" wire:navigate class="u-btn u-btn-warm-secondary h-10 w-full text-[13px]">
                    Lihat detail pesanan
                </a>
            </div>
        </div>

    </div>
</div>
