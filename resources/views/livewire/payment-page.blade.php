@php
    $isPaid = $payment?->status === \App\Enums\PaymentStatus::Paid;
    $isCancelled = $this->order->status === \App\Enums\OrderStatus::Cancelled
        || in_array($payment?->status, [\App\Enums\PaymentStatus::Expired, \App\Enums\PaymentStatus::Failed], true);
    $isManual = $payment?->payment_method === 'mock_bank_transfer';
    $statusMeta = $order->status === \App\Enums\OrderStatus::PendingPayment
        ? $order->status->statusMeta()
        : ($payment ? $payment->status->statusMeta() : $order->status->statusMeta());
    $seed = crc32((string) ($payment?->transaction_id ?? $order->order_number));
@endphp

<div class="max-w-[896px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <!-- Centered Header -->
    <div class="pb-6 border-b border-[#E6E0D6] flex flex-col items-center text-center gap-3">
        <x-status-dot :meta="$statusMeta" :tag="true" size="12" />
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            Selesaikan pembayaran
        </h1>
        <p class="font-mono text-[13px] leading-[20px] text-[#7B7266] tabular-nums">
            {{ $order->order_number }}
        </p>
    </div>

    @if($feedback)
        <div class="p-4 rounded-[12px] bg-[#ECF7F0] border border-[#CFE5D5] text-[13px] text-[#15803D]">
            {{ $feedback }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-[minmax(0,500px)_minmax(0,308px)] justify-between gap-6 items-start">

        <!-- Left: Payment Action Card (500px) -->
        <div class="u-card-warm p-7 space-y-5 text-center">
            <div class="pb-4 border-b border-[#E6E0D6] space-y-1">
                <h2 class="font-serif text-[22px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                    {{ $isManual ? 'Unggah bukti transfer' : 'Pindai kode QRIS' }}
                </h2>
                <p class="text-[13px] leading-[20px] text-[#7B7266]">
                    {{ $isManual ? 'Kirim foto atau tangkapan layar bukti transfer untuk verifikasi tim kami' : 'Buka aplikasi perbankan atau dompet digital untuk memindai' }}
                </p>
            </div>

            @if($isPaid)
                <div class="p-5 rounded-[12px] bg-[#ECF7F0] border border-[#CFE5D5] text-[#15803D] text-[13px] leading-[20px] space-y-1">
                    <p class="font-medium">Pembayaran berhasil dikonfirmasi</p>
                    <p class="text-[#5E554A]">Pesanan Anda telah diverifikasi dan sedang disiapkan untuk pengiriman.</p>
                </div>
            @elseif($isCancelled)
                <div class="p-5 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[#B91C1C] text-[13px] leading-[20px] space-y-1">
                    <p class="font-medium">Pembayaran kedaluwarsa atau dibatalkan</p>
                    <p class="text-[#5E554A]">Stok produk telah dikembalikan ke etalase. Silakan buat pesanan baru jika masih berminat.</p>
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
                            Bukti pembayaran telah diunggah dan sedang menunggu verifikasi admin.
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
                                Upload Bukti Transfer (JPG, PNG, maks 2 MB)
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

                    @if($canSimulate)
                        <div class="pt-3 border-t border-[#E6E0D6] flex flex-wrap gap-2">
                            <button type="button" wire:click="simulateSuccess" wire:loading.attr="disabled" class="u-btn u-btn-warm-secondary h-9 px-3 flex-1 text-[12px]">
                                Simulasikan Bayar Sukses
                            </button>
                            <button type="button" wire:click="simulateFailure" wire:loading.attr="disabled" class="u-btn u-btn-warm-danger h-9 px-3 flex-1 text-[12px]">
                                Simulasikan Gagal / Kedaluwarsa
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <!-- Deterministic QRIS Visual Mat -->
                <div class="flex justify-center">
                    <div class="inline-flex p-4 bg-white border border-[#D5CEC2] rounded-[12px]">
                        <svg viewBox="0 0 21 21" class="w-56 h-56" aria-label="QRIS Reloo" role="img">
                            <rect width="21" height="21" fill="#FFFFFF" />
                            @for($r = 0; $r < 21; $r++)
                                @for($c = 0; $c < 21; $c++)
                                    @php
                                        $inTL = $r < 7 && $c < 7;
                                        $inTR = $r < 7 && $c >= 14;
                                        $inBL = $r >= 14 && $c < 7;
                                        $inCenter = $r >= 9 && $r <= 11 && $c >= 8 && $c <= 12;
                                        $dark = false;
                                        if ($inTL || $inTR || $inBL) {
                                            $lr = $inBL ? $r - 14 : $r;
                                            $lc = $inTR ? $c - 14 : $c;
                                            $dark = $lr === 0 || $lr === 6 || $lc === 0 || $lc === 6 || ($lr >= 2 && $lr <= 4 && $lc >= 2 && $lc <= 4);
                                        } elseif (! $inCenter && (($r * 21 + $c + $seed) % 2 === 0 || (($r + $c) % 5 === 0))) {
                                            $dark = true;
                                        }
                                    @endphp
                                    @if($dark)
                                        <rect x="{{ $c }}" y="{{ $r }}" width="1" height="1" fill="#1F1B16" />
                                    @endif
                                @endfor
                            @endfor
                            <circle cx="9.7" cy="10.5" r="0.85" fill="#5B21E6" />
                            <circle cx="11.6" cy="10.5" r="0.85" fill="#FA26A0" />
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

                    <div class="font-mono text-[28px] leading-[36px] font-medium text-[#1F1B16] tabular-nums">
                        {{ $order->formattedTotal() }}
                    </div>

                    @if($payment?->expires_at)
                        <p class="font-mono text-[12px] leading-[16px] text-[#A16207] tabular-nums">
                            Berlaku hingga {{ $payment->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                        </p>
                    @endif
                </div>

                <div class="pt-4 border-t border-[#E6E0D6] flex flex-col items-center gap-3">
                    <div class="inline-flex items-center gap-2 text-[12px] leading-[16px] text-[#7B7266]">
                        <x-unslop-icon name="shield_check" :size="16" class="text-[#7B7266]" />
                        <span>Status diperbarui otomatis setelah pembayaran terkonfirmasi</span>
                    </div>

                    @if($canSimulate)
                        <div class="w-full space-y-2 pt-1">
                            <button
                                type="button"
                                wire:click="simulateSuccess"
                                wire:loading.attr="disabled"
                                class="u-btn u-btn-warm-primary h-10 w-full text-[13px]"
                            >
                                Simulasikan Bayar Sukses
                            </button>
                            <button
                                type="button"
                                wire:click="simulateFailure"
                                wire:loading.attr="disabled"
                                class="u-btn u-btn-warm-danger h-9 w-full text-[12px]"
                            >
                                Simulasikan Gagal / Kedaluwarsa
                            </button>
                        </div>

                        <details class="w-full text-left pt-2">
                            <summary class="text-[12px] text-[#7B7266] hover:text-[#1F1B16] cursor-pointer text-center">
                                Unggah bukti transfer secara manual
                            </summary>
                            <form wire:submit="uploadProof" class="mt-3 space-y-3 border-t border-[#E6E0D6] pt-3">
                                <label for="qris-proof-upload" class="block text-[12px] font-medium text-[#5E554A]">
                                    Upload Bukti Transfer (JPG, PNG, maks 2 MB)
                                </label>
                                <input
                                    id="qris-proof-upload"
                                    type="file"
                                    wire:model="proof"
                                    accept="image/*"
                                    class="w-full p-2 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] text-[12px] text-[#1F1B16]"
                                />
                                @error('proof') <p class="font-mono text-[11px] text-[#B91C1C]">{{ $message }}</p> @enderror
                                <button type="submit" wire:loading.attr="disabled" class="u-btn u-btn-warm-secondary h-9 w-full text-[12px]">
                                    Kirim bukti transfer
                                </button>
                            </form>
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
