@php
    $activeUrl = $gallery[$activeImageIndex] ?? ($gallery[0] ?? null);
    $discount = $product->savingsPercent();
    $conditionLabel = match ($product->condition->value) {
        'new' => 'Baru',
        'like_new' => 'Seperti baru',
        'good' => 'Bagus',
        'fair' => 'Cukup',
        default => $product->condition->getLabel(),
    };
@endphp

<div wire:poll.visible.10s="refreshStock" class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    @if($errorMessage)
        <div class="p-4 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[13px] text-[#B91C1C]">
            {{ $errorMessage }}
        </div>
    @endif

    @if($feedback)
        <div class="flex flex-wrap items-center justify-between gap-2 p-4 rounded-[12px] bg-[#ECF7F0] border border-[#CFE5D5] text-[13px] text-[#15803D]">
            <span class="font-medium">{{ $feedback }}</span>
            <a href="{{ route('cart') }}" wire:navigate class="font-medium underline underline-offset-2">
                Lihat keranjang
            </a>
        </div>
    @endif

    <!-- Breadcrumb Bar -->
    <div class="pb-4 border-b border-[#E6E0D6]">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[13px] leading-[20px]">
            <a href="{{ route('home') }}" wire:navigate class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Beranda</a>
            <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
            <a href="{{ route('catalog') }}" wire:navigate class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Katalog</a>
            @if($product->category)
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" wire:navigate class="text-[#7B7266] hover:text-[#1F1B16] u-transition">
                    {{ $product->category->name }}
                </a>
            @endif
            <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
            <span class="font-medium text-[#1F1B16] truncate max-w-md">{{ $product->name }}</span>
        </nav>
    </div>

    <!-- Product Split: 520px Gallery + 48px gap + 648px Info -->
    <div
        wire:key="product-split-{{ $product->id }}-{{ $product->stock }}"
        x-data="{
            activeIndex: @entangle('activeImageIndex'),
            quantity: @entangle('quantity'),
            maxStock: {{ max(1, (int) $product->stock) }},
            gallery: @js($gallery),
            setImage(index) {
                if (index >= 0 && index < this.gallery.length) {
                    this.activeIndex = index;
                }
            },
            decQty() {
                if (this.quantity > 1) {
                    this.quantity--;
                }
            },
            incQty() {
                if (this.quantity < this.maxStock) {
                    this.quantity++;
                }
            }
        }"
        class="flex flex-col lg:flex-row gap-12 pb-4 items-start"
    >

        <!-- Left Gallery (520px) -->
        <div class="w-full lg:w-[520px] shrink-0 space-y-4">
            <div class="w-full aspect-square max-h-[520px] bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-3">
                <div class="w-full h-full rounded-[8px] border border-[#E6E0D6] bg-[#EFE9DF] overflow-hidden">
                    @if($activeUrl)
                        <img
                            src="{{ $activeUrl }}"
                            x-bind:src="gallery[activeIndex] ?? gallery[0] ?? '{{ $activeUrl }}'"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover"
                        />
                    @else
                        <div class="w-full h-full flex items-center justify-center font-mono text-[12px] text-[#7B7266]">
                            Foto belum tersedia
                        </div>
                    @endif
                </div>
            </div>

            @if(count($gallery) > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-1">
                    @foreach($gallery as $index => $url)
                        <button
                            type="button"
                            x-on:click="setImage({{ $index }})"
                            wire:key="product-thumb-{{ $index }}"
                            aria-label="Lihat foto {{ $loop->iteration }}"
                            x-bind:class="activeIndex === {{ $index }} ? 'border-[1.5px] border-[#5B21E6]' : 'border border-[#E6E0D6] hover:border-[#D5CEC2]'"
                            class="w-16 h-16 rounded-[8px] p-1 bg-[#FDFBF7] shrink-0 cursor-pointer u-transition {{ $activeImageIndex === $index ? 'border-[1.5px] border-[#5B21E6]' : 'border border-[#E6E0D6] hover:border-[#D5CEC2]' }}"
                        >
                            <img src="{{ $url }}" alt="{{ $product->name }} {{ $index + 1 }}" class="w-full h-full object-cover rounded-[4px]" />
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right Info (648px) -->
        <div class="flex-1 min-w-0 w-full space-y-6">

            <!-- Title Block -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-[12px] leading-[16px] text-[#7B7266]">
                        {{ $product->category?->name ?? 'Katalog' }} &middot; {{ $product->sku }}
                    </span>
                    <x-grade-seal :condition="$product->condition" />
                </div>

                <h1 class="font-serif text-[32px] sm:text-[36px] leading-[40px] tracking-[-0.6px] text-[#1F1B16]">
                    {{ $product->name }}
                </h1>
            </div>

            <!-- Calm #EFE9DF Price Surface -->
            <div class="bg-[#EFE9DF] border border-[#E6E0D6] rounded-[12px] p-5 space-y-2">
                <div class="flex items-baseline gap-3 flex-wrap">
                    <span class="font-mono text-[28px] leading-[32px] font-medium text-[#1F1B16] tabular-nums">
                        {{ $product->formattedPrice() }}
                    </span>
                    @if($product->formattedOriginalPrice())
                        <span class="font-mono text-[14px] leading-[20px] text-[#7B7266] line-through tabular-nums">
                            {{ $product->formattedOriginalPrice() }}
                        </span>
                    @endif
                    @if($discount && $discount > 0)
                        <span class="font-mono text-[12px] leading-[16px] font-medium text-[#15803D] tabular-nums">
                            Hemat {{ $discount }}%
                        </span>
                    @endif
                </div>
                <p class="text-[12px] leading-[16px] text-[#7B7266]">
                    Harga nett &middot; {{ $product->condition->conditionNote() }} ({{ $product->condition->getLabel() }})
                </p>
            </div>

            <!-- Specifications -->
            <div class="border-y border-[#E6E0D6] divide-y divide-[#E6E0D6]">
                <div class="py-3 flex items-center gap-4">
                    <span class="w-[160px] sm:w-[180px] shrink-0 text-[13px] leading-[20px] text-[#7B7266]">Kondisi fisik</span>
                    <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">
                        {{ $conditionLabel }} ({{ $product->condition->getLabel() }})
                    </span>
                </div>
                <div class="py-3 flex items-center gap-4">
                    <span class="w-[160px] sm:w-[180px] shrink-0 text-[13px] leading-[20px] text-[#7B7266]">Ketersediaan</span>
                    @if($product->stock > 0)
                        <span class="font-mono text-[13px] leading-[20px] font-medium text-[#15803D] tabular-nums">
                            Tersedia &middot; {{ $product->stock }} unit
                        </span>
                    @else
                        <span class="font-mono text-[13px] leading-[20px] font-medium text-[#B91C1C]">
                            Stok habis
                        </span>
                    @endif
                </div>
                <div class="py-3 flex items-center gap-4">
                    <span class="w-[160px] sm:w-[180px] shrink-0 text-[13px] leading-[20px] text-[#7B7266]">Berat paket</span>
                    <span class="font-mono text-[13px] leading-[20px] text-[#1F1B16] tabular-nums">
                        {{ number_format($product->weight_grams, 0, ',', '.') }} gram
                    </span>
                </div>
            </div>

            <!-- Purchase Controls -->
            @if($product->stock > 0)
                <div class="space-y-4">
                    <div>
                        <label for="qty-input" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                            Jumlah
                        </label>
                        <div class="flex items-center gap-3">
                            <div class="h-10 bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] inline-flex items-center overflow-hidden">
                                <button type="button" x-on:click="decQty()" aria-label="Kurangi jumlah" class="w-10 h-10 bg-[#EFE9DF] hover:bg-[#E5DDD1] inline-flex items-center justify-center text-[#5E554A] u-transition cursor-pointer">
                                    <x-unslop-icon name="minus" :size="16" />
                                </button>
                                <input
                                    type="number"
                                    id="qty-input"
                                    x-model.number="quantity"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    class="w-11 h-10 bg-[#FDFBF7] border-x border-[#E6E0D6] text-center font-mono text-[13px] font-medium text-[#1F1B16] focus:outline-none tabular-nums"
                                />
                                <button type="button" x-on:click="incQty()" aria-label="Tambah jumlah" class="w-10 h-10 bg-[#EFE9DF] hover:bg-[#E5DDD1] inline-flex items-center justify-center text-[#1F1B16] u-transition cursor-pointer">
                                    <x-unslop-icon name="plus" :size="16" />
                                </button>
                            </div>
                            <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">
                                Maksimal {{ $product->stock }} unit
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="button" wire:click="buyNow" wire:loading.attr="disabled" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
                            Beli sekarang
                        </button>
                        <button type="button" wire:click="addToCart" wire:loading.attr="disabled" class="u-btn u-btn-warm-secondary h-11 w-full text-[14px]">
                            <x-unslop-icon name="bag" :size="16" />
                            <span>Tambah ke keranjang</span>
                        </button>
                    </div>
                </div>
            @else
                <div class="bg-[#FDF0F0] border border-[#EACACA] rounded-[12px] p-4 text-[13px] leading-[20px] text-[#B91C1C]">
                    <p class="font-medium">Stok habis</p>
                    <p class="mt-0.5 text-[#5E554A]">Produk ini sudah terjual, jelajahi katalog untuk melihat barang preloved lainnya</p>
                </div>
            @endif

            <!-- Description -->
            <div class="space-y-2">
                <h2 class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">
                    Deskripsi produk
                </h2>
                <div class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[12px] p-5 text-[13px] leading-[22px] text-[#5E554A] whitespace-pre-line">
                    {{ $product->description }}
                </div>
            </div>

        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <section class="pt-12 border-t border-[#E6E0D6] space-y-6">
            <div class="flex items-end justify-between gap-4">
                <h2 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
                    Produk serupa di kategori {{ mb_strtolower($product->category?->name ?? 'terkait') }}
                </h2>
                @if($product->category)
                    <a href="{{ route('catalog', ['category' => $product->category->slug]) }}" wire:navigate class="inline-flex items-center gap-1 text-[13px] leading-[20px] font-medium text-[#5E554A] hover:text-[#1F1B16] u-transition shrink-0">
                        <span>Lihat semua</span>
                        <x-unslop-icon name="arrow_right" class="text-[#7B7266]" />
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <x-product-card
                        :product="$related"
                        imgHeight="h-[264px]"
                        :showCta="false"
                        wire:key="related-product-{{ $related->id }}"
                    />
                @endforeach
            </div>
        </section>
    @endif

</div>
