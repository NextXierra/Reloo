@extends('layouts.store')

@section('title', $product->name . ' · Reloo')

@section('content')
@php
    $primary = $product->primaryImage ?? $product->images->first();
    $discount = ($product->original_price && $product->original_price > $product->price)
        ? round((($product->original_price - $product->price) / $product->original_price) * 100)
        : null;
@endphp

<div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    @if($errors->any())
        <div class="p-4 rounded-[12px] bg-[#FDF0F0] border border-[#EACACA] text-[13px] text-[#B91C1C]">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Breadcrumb Bar -->
    <div class="pb-4 border-b border-[#E6E0D6]">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[13px] leading-[20px]">
            <a href="{{ route('home') }}" class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Beranda</a>
            <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
            <a href="{{ route('catalog.index') }}" class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Katalog</a>
            @if($product->category)
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="text-[#7B7266] hover:text-[#1F1B16] u-transition">
                    {{ $product->category->name }}
                </a>
            @endif
            <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
            <span class="font-medium text-[#1F1B16] truncate max-w-md">{{ $product->name }}</span>
        </nav>
    </div>

    <!-- Product Split: 520px Gallery + 48px gap + 648px Info -->
    <div class="flex flex-col lg:flex-row gap-12 pb-4 items-start">

        <!-- Left Gallery (520px) -->
        <div class="w-full lg:w-[520px] shrink-0 space-y-4">
            <div class="w-full aspect-square bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-3">
                <div class="w-full h-full rounded-[8px] border border-[#E6E0D6] bg-[#EFE9DF] overflow-hidden">
                    @if($primary)
                        <img id="main-image" src="{{ $primary->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center font-mono text-[12px] text-[#7B7266]">
                            Foto belum tersedia
                        </div>
                    @endif
                </div>
            </div>

            @if($product->images->count() > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-1">
                    @foreach($product->images as $img)
                        <button
                            type="button"
                            data-thumb-url="{{ $img->url }}"
                            aria-label="Lihat foto {{ $loop->iteration }}"
                            class="product-thumb-btn w-16 h-16 rounded-[8px] p-1 bg-[#FDFBF7] shrink-0 cursor-pointer u-transition {{ $loop->first ? 'border-[1.5px] border-[#5B21E6]' : 'border border-[#E6E0D6] hover:border-[#D5CEC2]' }}"
                        >
                            <img src="{{ $img->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-[4px]">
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
                        {{ $product->formatted_price }}
                    </span>
                    @if($product->formatted_original_price)
                        <span class="font-mono text-[14px] leading-[20px] text-[#7B7266] line-through tabular-nums">
                            {{ $product->formatted_original_price }}
                        </span>
                    @endif
                    @if($discount && $discount > 0)
                        <span class="font-mono text-[12px] leading-[16px] font-medium text-[#15803D] tabular-nums">
                            Hemat {{ $discount }}%
                        </span>
                    @endif
                </div>
                <p class="text-[12px] leading-[16px] text-[#7B7266]">
                    Harga nett · kondisi {{ $product->grade_meta['condition_label'] }} ({{ $product->grade_meta['label'] }})
                </p>
            </div>

            <!-- Specifications -->
            <div class="border-y border-[#E6E0D6] divide-y divide-[#E6E0D6]">
                <div class="py-3 flex items-center gap-4">
                    <span class="w-[160px] sm:w-[180px] shrink-0 text-[13px] leading-[20px] text-[#7B7266]">Kondisi fisik</span>
                    <span class="text-[13px] leading-[20px] font-medium text-[#1F1B16]">
                        {{ $product->grade_meta['condition_label'] }} ({{ $product->grade_meta['label'] }})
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
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <label for="qty-input" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                            Jumlah
                        </label>
                        <div class="flex items-center gap-3">
                            <div class="h-10 bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] inline-flex items-center overflow-hidden">
                                <button type="button" id="qty-minus-btn" aria-label="Kurangi jumlah" class="w-10 h-10 bg-[#EFE9DF] hover:bg-[#E5DDD1] inline-flex items-center justify-center text-[#5E554A] u-transition cursor-pointer">
                                    <x-unslop-icon name="minus" :size="16" />
                                </button>
                                <input
                                    type="number"
                                    id="qty-input"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    required
                                    class="w-11 h-10 bg-[#FDFBF7] border-x border-[#E6E0D6] text-center font-mono text-[13px] font-medium text-[#1F1B16] focus:outline-none tabular-nums"
                                >
                                <button type="button" id="qty-plus-btn" aria-label="Tambah jumlah" class="w-10 h-10 bg-[#EFE9DF] hover:bg-[#E5DDD1] inline-flex items-center justify-center text-[#1F1B16] u-transition cursor-pointer">
                                    <x-unslop-icon name="plus" :size="16" />
                                </button>
                            </div>
                            <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">
                                Maksimal {{ $product->stock }} unit
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="submit" name="buy_now" value="1" class="u-btn u-btn-warm-primary h-11 w-full text-[14px]">
                            Beli sekarang
                        </button>
                        <button type="submit" class="u-btn u-btn-warm-secondary h-11 w-full text-[14px]">
                            <x-unslop-icon name="bag" :size="16" />
                            <span>Tambah ke keranjang</span>
                        </button>
                    </div>
                </form>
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
                    <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="inline-flex items-center gap-1 text-[13px] leading-[20px] font-medium text-[#5E554A] hover:text-[#1F1B16] u-transition shrink-0">
                        <span>Lihat semua</span>
                        <x-unslop-icon name="arrow_right" class="text-[#7B7266]" />
                    </a>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    @include('catalog::partials.product-card', [
                        'product' => $related,
                        'imgHeight' => 'h-[264px]',
                        'showCta' => false,
                    ])
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mainImg = document.getElementById('main-image');
        const thumbBtns = document.querySelectorAll('.product-thumb-btn');
        thumbBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const url = this.getAttribute('data-thumb-url');
                if (mainImg && url) {
                    mainImg.src = url;
                }
                thumbBtns.forEach(b => {
                    b.classList.remove('border-[1.5px]', 'border-[#5B21E6]');
                    b.classList.add('border', 'border-[#E6E0D6]', 'hover:border-[#D5CEC2]');
                });
                this.classList.remove('border', 'border-[#E6E0D6]', 'hover:border-[#D5CEC2]');
                this.classList.add('border-[1.5px]', 'border-[#5B21E6]');
            });
        });

        const qtyInput = document.getElementById('qty-input');
        const minusBtn = document.getElementById('qty-minus-btn');
        const plusBtn = document.getElementById('qty-plus-btn');
        if (qtyInput && minusBtn && plusBtn) {
            const minQty = parseInt(qtyInput.getAttribute('min') || '1', 10);
            const maxQty = parseInt(qtyInput.getAttribute('max') || '1', 10);

            minusBtn.addEventListener('click', function () {
                const current = parseInt(qtyInput.value || '1', 10);
                qtyInput.value = Math.max(minQty, current - 1);
            });

            plusBtn.addEventListener('click', function () {
                const current = parseInt(qtyInput.value || '1', 10);
                qtyInput.value = Math.min(maxQty, current + 1);
            });
        }
    });
</script>
@endpush
