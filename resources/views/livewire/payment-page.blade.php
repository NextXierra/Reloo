<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E6E0D6] pb-6">
        <div>
            <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-2" aria-label="Breadcrumb">
                <a href="{{ route('orders.index') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Pesanan Saya</a>
                <span class="text-[#D5CEC2]">/</span>
                <a href="{{ route('orders.show', $order) }}" wire:navigate class="u-transition hover:text-[#1F1B16]">{{ $order->order_number }}</a>
                <span class="text-[#D5CEC2]">/</span>
                <span class="text-[#1F1B16] font-medium">Pembayaran</span>
            </nav>
            <h1 class="font-serif text-[34px] leading-[40px] text-[#1F1B16]">Pembayaran pesanan</h1>
            <p class="mt-1 font-mono text-[13px] text-[#5E554A]">{{ $order->order_number }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <x-status-dot :meta="$order->status->statusMeta()" :tag="true" :size="13" />
            @if($payment)
                <x-status-dot :meta="$payment->status->statusMeta()" :tag="true" :size="13" />
            @endif
        </div>
    </div>

    @if($feedback)
        <div class="rounded-[12px] border border-[#CFE5D5] bg-[#ECF7F0] px-4 py-3 text-[13px] text-[#15803D]">
            {{ $feedback }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left: Payment Summary & Instructions --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="u-card-warm p-6 space-y-4">
                <div class="flex items-baseline justify-between gap-4 border-b border-[#E6E0D6] pb-4">
                    <div>
                        <p class="text-[12px] text-[#7B7266]">Total pembayaran</p>
                        <p class="mt-1 font-mono tnum text-[26px] font-medium text-[#1F1B16]">
                            {{ $order->formattedTotal() }}
                        </p>
                    </div>
                    @if($payment?->expires_at)
                        <div class="text-right">
                            <p class="text-[12px] text-[#7B7266]">Batas waktu</p>
                            <p class="mt-1 font-mono tnum text-[12px] text-[#A16207]">
                                {{ $payment->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </p>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 text-[13px]">
                    <div>
                        <p class="text-[12px] text-[#7B7266]">Metode pembayaran</p>
                        <p class="mt-0.5 font-medium text-[#1F1B16]">
                            {{ $payment?->payment_method === 'mock_bank_transfer' ? 'Mock Bank Transfer' : 'Mock QRIS (Instant)' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[12px] text-[#7B7266]">ID transaksi</p>
                        <p class="mt-0.5 font-mono text-[#1F1B16]">
                            {{ $payment?->transaction_id ?? '-' }}
                        </p>
                    </div>
                </div>

                @if($payment?->payment_method === 'mock_bank_transfer')
                    <div class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 space-y-2.5">
                        <p class="text-[13px] font-medium text-[#1F1B16]">Rekening tujuan transfer</p>
                        @foreach(($payment->payload['bank_accounts'] ?? []) as $bank)
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 py-2 text-[13px]">
                                <span class="font-medium text-[#1F1B16]">{{ $bank['bank'] }} · {{ $bank['name'] }}</span>
                                <span class="font-mono font-medium text-[#5B21E6]">{{ $bank['account'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @elseif(! empty($payment?->payload['qr_string']))
                    <div class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 space-y-2">
                        <p class="text-[13px] font-medium text-[#1F1B16]">Kode muatan QRIS (Mock)</p>
                        <p class="break-all rounded-[8px] border border-[#D5CEC2] bg-[#FDFBF7] p-3 font-mono text-[11px] text-[#5E554A]">
                            {{ $payment->payload['qr_string'] }}
                        </p>
                    </div>
                @endif

                @if($payment?->proofUrl())
                    <div class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 space-y-2">
                        <p class="text-[13px] font-medium text-[#1F1B16]">Bukti transfer terunggah</p>
                        <a href="{{ $payment->proofUrl() }}" target="_blank" class="inline-block overflow-hidden rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7]">
                            <img src="{{ $payment->proofUrl() }}" alt="Bukti transfer {{ $order->order_number }}" class="max-h-64 w-auto object-contain" />
                        </a>
                    </div>
                @endif
            </div>

            {{-- Order Items Compact Summary --}}
            <div class="u-card-warm p-6 space-y-3">
                <h2 class="font-serif text-[20px] text-[#1F1B16]">Rincian item</h2>
                <div class="divide-y divide-[#E6E0D6] text-[13px]">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <div>
                                <p class="font-medium text-[#1F1B16]">{{ $item->product_name }}</p>
                                <p class="font-mono tnum text-[12px] text-[#7B7266]">{{ $item->quantity }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <span class="font-mono tnum font-medium text-[#1F1B16]">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between pt-2.5 text-[#5E554A]">
                        <span>Ongkos kirim ({{ $order->shipment?->courierLabel() ?? '-' }})</span>
                        <span class="font-mono tnum text-[#1F1B16]">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Mock Payment Simulator Panel --}}
        <div class="lg:col-span-5 space-y-4">
            @if($isMockDriver)
                <div class="u-card-warm p-6 space-y-5">
                    <div class="space-y-1">
                        <span class="inline-flex items-center gap-1.5 rounded-[6px] border border-[#D7C9FA] bg-[#EFEAFE] px-2.5 py-1 font-mono text-[11px] font-medium text-[#5B21E6]">
                            Simulator Pembayaran Mock
                        </span>
                        <h2 class="pt-1 font-serif text-[22px] text-[#1F1B16]">Uji alur pembayaran</h2>
                        <p class="text-[13px] text-[#5E554A]">
                            Gunakan panel ini untuk mensimulasikan pembayaran instan, kegagalan transaksi, atau unggah bukti transfer manual
                        </p>
                    </div>

                    @if($canSimulate)
                        <div class="space-y-2.5">
                            <button
                                type="button"
                                wire:click="simulateSuccess"
                                wire:loading.attr="disabled"
                                class="u-btn u-btn-warm-primary w-full min-h-[44px] px-4"
                            >
                                <x-unslop-icon name="check" size="15" />
                                <span>Simulasikan Bayar Sukses</span>
                            </button>

                            <button
                                type="button"
                                wire:click="simulateFailure"
                                wire:loading.attr="disabled"
                                class="u-btn u-btn-warm-danger w-full min-h-[44px] px-4"
                            >
                                <x-unslop-icon name="x" size="15" />
                                <span>Simulasikan Gagal / Kedaluwarsa</span>
                            </button>
                        </div>

                        <div class="border-t border-[#E6E0D6] pt-4">
                            <form wire:submit="uploadProof" class="space-y-3">
                                <label for="proof-upload" class="block text-[13px] font-medium text-[#1F1B16]">
                                    Upload Bukti Transfer
                                </label>
                                <input
                                    id="proof-upload"
                                    type="file"
                                    wire:model="proof"
                                    accept="image/*"
                                    class="block w-full rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 py-2 text-[12px] text-[#5E554A] file:mr-3 file:rounded-[6px] file:border-0 file:bg-[#EFE9DF] file:px-3 file:py-1.5 file:text-[12px] file:font-medium file:text-[#1F1B16]"
                                />
                                @error('proof')
                                    <p class="text-[12px] text-[#B91C1C]">{{ $message }}</p>
                                @enderror

                                <p class="text-[11px] text-[#7B7266]">Format JPG atau PNG, maksimal 2 MB</p>

                                <button
                                    type="submit"
                                    wire:loading.attr="disabled"
                                    class="u-btn u-btn-warm-secondary w-full min-h-[44px] px-4"
                                >
                                    <x-unslop-icon name="upload" size="15" />
                                    <span>Kirim bukti transfer</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 text-[13px] text-[#5E554A]">
                            Simulasi pembayaran sudah selesai atau tidak tersedia untuk status pesanan saat ini
                        </div>
                    @endif
                </div>
            @endif

            <div class="u-card-warm p-5 space-y-2.5">
                <a href="{{ route('orders.show', $order) }}" wire:navigate class="u-btn u-btn-warm-secondary w-full min-h-[44px] px-4">
                    <x-unslop-icon name="clipboard" size="15" />
                    <span>Lihat detail pesanan</span>
                </a>
                <a href="{{ route('orders.invoice', $order) }}" target="_blank" class="u-btn u-btn-warm-ghost w-full min-h-[44px] px-4 border border-[#E6E0D6]">
                    <x-unslop-icon name="download" size="15" />
                    <span>Unduh invoice PDF</span>
                </a>
            </div>
        </div>
    </div>
</div>
