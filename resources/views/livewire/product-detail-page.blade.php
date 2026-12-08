@php
    $activeUrl = $gallery[$activeImageIndex] ?? ($gallery[0] ?? null);
    $savings = $product->savingsPercent();
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- Breadcrumb --}}
    <nav class="flex flex-wrap items-center gap-2 text-[12px] text-[#7B7266] mb-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
        <span class="text-[#D5CEC2]">/</span>
        <a href="{{ route('catalog') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Katalog</a>
        @if($product->category)
            <span class="text-[#D5CEC2]">/</span>
            <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" wire:navigate class="u-transition hover:text-[#1F1B16]">
                {{ $product->category->name }}
            </a>
        @endif
        <span class="text-[#D5CEC2]">/</span>
        <span class="text-[#1F1B16] font-medium truncate max-w-[260px]">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        {{-- Left: Interactive Photo Gallery --}}
        <div class="lg:col-span-7 space-y-3">
            <div class="rounded-[16px] border border-[#E6E0D6] bg-[#FDFBF7] p-3">
                <div class="relative aspect-[4/3] w-full overflow-hidden rounded-[12px] bg-[#EFE9DF]">
                    @if($activeUrl)
                        <img
                            src="{{ $activeUrl }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover"
                        />
                    @else
                        <div class="flex h-full w-full items-center justify-center text-[#7B7266]">
                            <x-unslop-icon name="cube" size="36" />
                        </div>
                    @endif
                </div>
            </div>

            @if(count($gallery) > 1)
                <div class="grid grid-cols-4 sm:grid-cols-6 gap-2.5">
                    @foreach($gallery as $index => $url)
                        <button
                            type="button"
                            wire:click="selectImage({{ $index }})"
                            aria-label="Lihat foto {{ $index + 1 }}"
                            @class([
                                'u-transition aspect-square overflow-hidden rounded-[8px] bg-[#EFE9DF] p-0.5 cursor-pointer',
                                'border-[1.5px] border-[#5B21E6]' => $activeImageIndex === $index,
                                'border border-[#E6E0D6] hover:border-[#D5CEC2]' => $activeImageIndex !== $index,
                            ])
                        >
                            <img src="{{ $url }}" alt="{{ $product->name }} {{ $index + 1 }}" class="h-full w-full rounded-[6px] object-cover" />
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Right: Product Info & Actions --}}
        <div class="lg:col-span-5 space-y-5">
            <div class="rounded-[16px] border border-[#E6E0D6] bg-[#FDFBF7] p-6 space-y-5">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[12px] font-medium text-[#7B7266]">
                            {{ $product->category?->name ?? 'Koleksi' }}
                        </span>

                        @if($product->stock > 1)
                            <span class="inline-flex items-center gap-1.5 rounded-[6px] border border-[#CFE5D5] bg-[#ECF7F0] px-2.5 py-1 font-mono tnum text-[11px] font-medium text-[#15803D]">
                                <span class="u-dot bg-[#15803D]"></span>
                                Stok tersedia {{ $product->stock }} unit
                            </span>
                        @elseif($product->stock === 1)
                            <span class="inline-flex items-center gap-1.5 rounded-[6px] border border-[#EAD7B0] bg-[#FDF6E7] px-2.5 py-1 font-mono tnum text-[11px] font-medium text-[#A16207]">
                                <span class="u-dot bg-[#A16207]"></span>
                                Sisa 1 unit
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-[6px] border border-[#EACACA] bg-[#FDF0F0] px-2.5 py-1 font-mono tnum text-[11px] font-medium text-[#B91C1C]">
                                <span class="u-dot bg-[#B91C1C]"></span>
                                Stok habis
                            </span>
                        @endif
                    </div>

                    <h1 class="font-serif text-[32px] leading-[38px] text-[#1F1B16]">
                        {{ $product->name }}
                    </h1>
                </div>

                {{-- Price Surface --}}
                <div class="rounded-[12px] border border-[#E6E0D6] bg-[#EFE9DF]/70 p-4">
                    <div class="flex flex-wrap items-baseline gap-3">
                        <span class="font-mono tnum text-[24px] font-medium text-[#1F1B16]">
                            {{ $product->formattedPrice() }}
                        </span>

                        @if($savings)
                            <span class="rounded-[6px] border border-[#CFE5D5] bg-[#ECF7F0] px-2 py-0.5 font-mono tnum text-[12px] font-medium text-[#15803D]">
                                Hemat {{ $savings }}%
                            </span>
                        @endif
                    </div>

                    @if($product->formattedOriginalPrice())
                        <p class="mt-1 font-mono tnum text-[13px] text-[#7B7266] line-through">
                            Harga ritel baru {{ $product->formattedOriginalPrice() }}
                        </p>
                    @endif
                </div>

                {{-- Inline Grade Seal + Condition Note --}}
                <div class="rounded-[12px] border border-[#E6E0D6] bg-[#F7F4EE] p-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <x-grade-seal :condition="$product->condition" :sku="$product->sku" />
                        <span class="font-mono tnum text-[11px] text-[#7B7266]">
                            Berat {{ number_format($product->weight_grams, 0, ',', '.') }} g
                        </span>
                    </div>
                    <p class="text-[13px] text-[#5E554A]">
                        {{ $product->condition->conditionNote() }}
                    </p>
                </div>

                {{-- Quantity & Add to Cart --}}
                @if($product->stock > 0)
                    <div class="space-y-3 pt-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="inline-flex items-center rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE]">
                                <button
                                    type="button"
                                    wire:click="decrementQty"
                                    aria-label="Kurangi jumlah"
                                    class="u-transition inline-flex min-h-[44px] min-w-[44px] items-center justify-center text-[#1F1B16] hover:bg-[#EFE9DF] rounded-l-[8px] cursor-pointer"
                                >
                                    <x-unslop-icon name="minus" size="15" />
                                </button>
                                <span class="min-w-[40px] text-center font-mono tnum text-[14px] font-medium text-[#1F1B16]">
                                    {{ $quantity }}
                                </span>
                                <button
                                    type="button"
                                    wire:click="incrementQty"
                                    aria-label="Tambah jumlah"
                                    class="u-transition inline-flex min-h-[44px] min-w-[44px] items-center justify-center text-[#1F1B16] hover:bg-[#EFE9DF] rounded-r-[8px] cursor-pointer"
                                >
                                    <x-unslop-icon name="plus" size="15" />
                                </button>
                            </div>

                            <button
                                type="button"
                                wire:click="addToCart"
                                wire:loading.attr="disabled"
                                class="u-btn u-btn-warm-primary flex-1 min-h-[44px] px-5"
                            >
                                <x-unslop-icon name="bag" size="16" />
                                <span>Tambah ke keranjang</span>
                            </button>
                        </div>
                    </div>
                @else
                    <div class="rounded-[8px] border border-[#EACACA] bg-[#FDF0F0] px-4 py-3 text-[13px] text-[#B91C1C]">
                        Produk ini sedang habis dan belum dapat ditambahkan ke keranjang
                    </div>
                @endif

                @if($feedback)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-[8px] border border-[#CFE5D5] bg-[#ECF7F0] px-4 py-3 text-[13px] text-[#15803D]">
                        <span>{{ $feedback }}</span>
                        <a href="{{ route('cart') }}" wire:navigate class="font-medium underline underline-offset-2">
                            Lihat keranjang
                        </a>
                    </div>
                @endif

                @if($errorMessage)
                    <div class="rounded-[8px] border border-[#EACACA] bg-[#FDF0F0] px-4 py-3 text-[13px] text-[#B91C1C]">
                        {{ $errorMessage }}
                    </div>
                @endif

                {{-- Description --}}
                <div class="border-t border-[#E6E0D6] pt-4 space-y-2">
                    <h2 class="text-[13px] font-medium text-[#1F1B16]">Catatan kurasi</h2>
                    <div class="text-[14px] leading-relaxed text-[#5E554A] whitespace-pre-line">
                        {{ $product->description }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
        <section class="mt-14 border-t border-[#E6E0D6] pt-10">
            <div class="flex items-end justify-between gap-4 mb-6">
                <h2 class="font-serif text-[26px] leading-[32px] text-[#1F1B16]">Produk sejenis di kategori ini</h2>
                @if($product->category)
                    <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" wire:navigate class="text-[13px] font-medium text-[#5B21E6] hover:text-[#4C1AC4]">
                        Lihat semua
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" wire:key="related-product-{{ $related->id }}" />
                @endforeach
            </div>
        </section>
    @endif
</div>
