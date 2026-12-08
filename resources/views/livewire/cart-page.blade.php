<div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <div class="pb-4 border-b border-[#E6E0D6]">
        <h1 class="font-serif text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
            Keranjang belanja
        </h1>
    </div>

    @if($errorMessage)
        <div class="p-4 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[13px] text-[#B91C1C]">
            {{ $errorMessage }}
        </div>
    @endif

    @if($items->isEmpty())
        <div class="bg-[#FDFBF7] rounded-[16px] p-12 border border-[#E6E0D6] text-center max-w-lg mx-auto space-y-4">
            <h2 class="font-serif text-[24px] leading-[28px] text-[#1F1B16]">
                Keranjang belanja masih kosong
            </h2>
            <p class="text-[13px] leading-[20px] text-[#5E554A]">
                Telusuri katalog kami untuk menemukan barang preloved yang sesuai kebutuhan Anda
            </p>
            <div>
                <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                    Mulai belanja
                </a>
            </div>
        </div>
    @else
        @php
            $totalQty = $items->sum('quantity');
            $weightKg = max(1, (int) ceil($totalWeightGrams / 1000));
        @endphp
        <div class="flex flex-col lg:flex-row gap-8 items-start">

            <!-- Left: Cart Items Card (800px) -->
            <div class="w-full lg:w-[800px] shrink-0 bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-6">
                <div class="pb-4 border-b border-[#E6E0D6] flex items-center justify-between gap-4">
                    <span class="text-[14px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                        Daftar item &middot; {{ $totalQty }} unit
                    </span>
                    <button type="button" wire:click="clearCart" class="text-[12px] leading-[16px] font-medium text-[#B91C1C] hover:underline cursor-pointer">
                        Kosongkan
                    </button>
                </div>

                <div class="divide-y divide-[#E6E0D6]">
                    @foreach($items as $item)
                        @php $product = $item->product; @endphp
                        @if($product)
                            <div wire:key="cart-item-{{ $item->id }}" class="py-5 last:pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-4 min-w-0 flex-1">
                                    <a href="{{ route('products.show', $product) }}" wire:navigate class="w-[76px] h-[76px] rounded-[8px] bg-[#EFE9DF] border border-[#E6E0D6] p-1 shrink-0 overflow-hidden block">
                                        @if($product->primaryImageUrl())
                                            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-[4px]" />
                                        @else
                                            <div class="w-full h-full flex items-center justify-center font-mono text-[10px] text-[#7B7266] rounded-[4px]">
                                                Foto
                                            </div>
                                        @endif
                                    </a>

                                    <div class="space-y-1 min-w-0">
                                        <x-grade-seal :condition="$product->condition" />
                                        <h3 class="text-[14px] leading-[20px] font-medium text-[#1F1B16]">
                                            <a href="{{ route('products.show', $product) }}" wire:navigate class="hover:text-[#5B21E6] u-transition">
                                                {{ $product->name }}
                                            </a>
                                        </h3>
                                        <p class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">
                                            {{ $product->formattedPrice() }} &middot; Berat {{ number_format($product->weight_grams, 0, ',', '.') }} g
                                        </p>
                                    </div>
                                </div>

                                <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0">
                                    <div class="h-8 bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] inline-flex items-center overflow-hidden">
                                        <button
                                            type="button"
                                            wire:click="decrement({{ $item->id }})"
                                            aria-label="Kurangi jumlah {{ $product->name }}"
                                            class="w-8 h-8 bg-[#EFE9DF] hover:bg-[#E5DDD1] inline-flex items-center justify-center text-[#5E554A] u-transition cursor-pointer"
                                        >
                                            <x-unslop-icon name="minus" :size="16" />
                                        </button>
                                        <span class="w-9 h-8 bg-[#FDFBF7] border-x border-[#E6E0D6] inline-flex items-center justify-center font-mono text-[13px] font-medium text-[#1F1B16] tabular-nums">
                                            {{ $item->quantity }}
                                        </span>
                                        <button
                                            type="button"
                                            wire:click="increment({{ $item->id }})"
                                            aria-label="Tambah jumlah {{ $product->name }}"
                                            class="w-8 h-8 bg-[#EFE9DF] hover:bg-[#E5DDD1] inline-flex items-center justify-center text-[#1F1B16] u-transition cursor-pointer"
                                        >
                                            <x-unslop-icon name="plus" :size="16" />
                                        </button>
                                    </div>

                                    <div class="text-right space-y-1">
                                        <p class="font-mono text-[15px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                                            Rp {{ number_format($product->price * $item->quantity, 0, ',', '.') }}
                                        </p>
                                        <button
                                            type="button"
                                            wire:click="removeItem({{ $item->id }})"
                                            class="text-[12px] leading-[16px] text-[#7B7266] hover:text-[#B91C1C] hover:underline cursor-pointer u-transition"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Right: Sticky Order Summary -->
            <div class="flex-1 w-full bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-6 space-y-5 lg:sticky lg:top-24">
                <div class="pb-3 border-b border-[#E6E0D6]">
                    <h2 class="font-serif text-[24px] leading-[28px] tracking-[-0.3px] text-[#1F1B16]">
                        Ringkasan belanja
                    </h2>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between text-[13px] leading-[20px]">
                        <span class="text-[#5E554A]">Jumlah barang</span>
                        <span class="font-mono font-medium text-[#1F1B16] tabular-nums">{{ $totalQty }} unit</span>
                    </div>
                    <div class="flex items-center justify-between text-[13px] leading-[20px]">
                        <span class="text-[#5E554A]">Estimasi berat</span>
                        <span class="font-mono font-medium text-[#1F1B16] tabular-nums">{{ number_format($totalWeightGrams, 0, ',', '.') }} g ({{ $weightKg }} kg)</span>
                    </div>

                    <div class="pt-4 border-t border-[#E6E0D6] flex items-baseline justify-between gap-2">
                        <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">Subtotal produk</span>
                        <span class="font-mono text-[22px] leading-[28px] font-medium text-[#1F1B16] tabular-nums">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('checkout') }}" wire:navigate class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
                    Lanjut ke checkout
                </a>

                <p class="text-[12px] leading-[16px] text-[#7B7266] text-center">
                    Ongkos kirim dihitung pada tahap checkout
                </p>
            </div>

        </div>
    @endif
</div>
