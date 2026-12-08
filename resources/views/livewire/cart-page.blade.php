<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E6E0D6] pb-6">
        <div>
            <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-2" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
                <span class="text-[#D5CEC2]">/</span>
                <span class="text-[#1F1B16] font-medium">Keranjang</span>
            </nav>
            <h1 class="font-serif text-[34px] leading-[40px] text-[#1F1B16]">Keranjang belanja</h1>
        </div>

        @if($items->isNotEmpty())
            <button
                type="button"
                wire:click="clearCart"
                class="u-btn u-btn-warm-danger min-h-[44px] px-4"
            >
                <x-unslop-icon name="trash" size="15" />
                <span>Kosongkan</span>
            </button>
        @endif
    </div>

    @if($errorMessage)
        <div class="mt-6 rounded-[8px] border border-[#EACACA] bg-[#FDF0F0] px-4 py-3 text-[13px] text-[#B91C1C]">
            {{ $errorMessage }}
        </div>
    @endif

    @if($items->isEmpty())
        <div class="mt-8 u-card-warm p-12 text-center space-y-4">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-[12px] border border-[#E6E0D6] bg-[#EFE9DF] text-[#7B7266]">
                <x-unslop-icon name="bag" size="22" />
            </div>
            <h2 class="font-serif text-[26px] text-[#1F1B16]">Keranjang belanja masih kosong</h2>
            <p class="mx-auto max-w-md text-[14px] text-[#5E554A]">
                Telusuri katalog barang preloved terkurasi dan tambahkan item pilihan Anda
            </p>
            <div class="pt-2">
                <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-primary min-h-[44px] px-5">
                    <span>Jelajahi katalog</span>
                    <x-unslop-icon name="arrow_right" size="15" />
                </a>
            </div>
        </div>
    @else
        <div class="mt-6 grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Left: Cart Items --}}
            <div class="lg:col-span-8 space-y-4">
                @foreach($items as $item)
                    @php
                        $product = $item->product;
                    @endphp
                    @if($product)
                        <div wire:key="cart-item-{{ $item->id }}" class="u-card-warm p-4 sm:p-5">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <a href="{{ route('products.show', $product) }}" wire:navigate class="h-24 w-24 shrink-0 overflow-hidden rounded-[8px] border border-[#E6E0D6] bg-[#EFE9DF]">
                                    @if($product->primaryImageUrl())
                                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                                    @endif
                                </a>

                                <div class="flex-1 min-w-0 space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-grade-seal :condition="$product->condition" />
                                        <span class="font-mono text-[11px] text-[#7B7266]">{{ $product->sku }}</span>
                                    </div>
                                    <a href="{{ route('products.show', $product) }}" wire:navigate class="block font-serif text-[21px] leading-[26px] text-[#1F1B16] hover:underline">
                                        {{ $product->name }}
                                    </a>
                                    <p class="font-mono tnum text-[14px] font-medium text-[#1F1B16]">
                                        {{ $product->formattedPrice() }}
                                    </p>
                                </div>

                                <div class="flex items-center justify-between gap-4 sm:flex-col sm:items-end">
                                    <div class="inline-flex items-center rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE]">
                                        <button
                                            type="button"
                                            wire:click="decrement({{ $item->id }})"
                                            aria-label="Kurangi jumlah {{ $product->name }}"
                                            class="u-transition inline-flex min-h-[44px] min-w-[44px] items-center justify-center text-[#1F1B16] hover:bg-[#EFE9DF] rounded-l-[8px] cursor-pointer"
                                        >
                                            <x-unslop-icon name="minus" size="14" />
                                        </button>
                                        <span class="min-w-[36px] text-center font-mono tnum text-[13px] font-medium text-[#1F1B16]">
                                            {{ $item->quantity }}
                                        </span>
                                        <button
                                            type="button"
                                            wire:click="increment({{ $item->id }})"
                                            aria-label="Tambah jumlah {{ $product->name }}"
                                            class="u-transition inline-flex min-h-[44px] min-w-[44px] items-center justify-center text-[#1F1B16] hover:bg-[#EFE9DF] rounded-r-[8px] cursor-pointer"
                                        >
                                            <x-unslop-icon name="plus" size="14" />
                                        </button>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <span class="font-mono tnum text-[14px] font-medium text-[#1F1B16]">
                                            Rp {{ number_format($product->price * $item->quantity, 0, ',', '.') }}
                                        </span>
                                        <button
                                            type="button"
                                            wire:click="removeItem({{ $item->id }})"
                                            aria-label="Hapus {{ $product->name }}"
                                            class="u-transition inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-[8px] text-[#7B7266] hover:bg-[#FDF0F0] hover:text-[#B91C1C] cursor-pointer"
                                        >
                                            <x-unslop-icon name="trash" size="16" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Right: Order Summary --}}
            <div class="lg:col-span-4">
                <div class="u-card-warm p-6 space-y-4 sticky top-24">
                    <h2 class="font-serif text-[24px] leading-[30px] text-[#1F1B16]">Ringkasan belanja</h2>

                    <div class="space-y-2.5 border-y border-[#E6E0D6] py-4 text-[13px]">
                        <div class="flex items-center justify-between text-[#5E554A]">
                            <span>Total item</span>
                            <span class="font-mono tnum text-[#1F1B16]">{{ $items->sum('quantity') }} unit</span>
                        </div>
                        <div class="flex items-center justify-between text-[#5E554A]">
                            <span>Estimasi berat</span>
                            <span class="font-mono tnum text-[#1F1B16]">{{ number_format($totalWeightGrams, 0, ',', '.') }} g</span>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-[#E6E0D6]/70">
                            <span class="font-medium text-[#1F1B16]">Subtotal produk</span>
                            <span class="font-mono tnum text-[16px] font-medium text-[#1F1B16]">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" wire:navigate class="u-btn u-btn-warm-primary w-full min-h-[44px] px-5">
                        <span>Lanjut ke checkout</span>
                        <x-unslop-icon name="arrow_right" size="15" />
                    </a>

                    @guest
                        <p class="text-[12px] text-[#7B7266]">
                            Anda akan diminta masuk terlebih dahulu saat checkout dan isi keranjang tetap tersimpan otomatis
                        </p>
                    @endguest
                </div>
            </div>
        </div>
    @endif
</div>
