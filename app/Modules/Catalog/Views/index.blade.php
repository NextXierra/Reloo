@extends('layouts.store')

@section('title', 'Katalog Belanja · Reloo')

@section('content')
@php
    $activeCategory = request('category') ? $categories->firstWhere('slug', request('category')) : null;
@endphp
<div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <!-- Breadcrumb Bar -->
    <div class="pb-4 border-b border-[#E6E0D6] flex flex-wrap items-center justify-between gap-4">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[13px] leading-[20px]">
            <a href="{{ route('home') }}" class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Beranda</a>
            <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
            @if($activeCategory)
                <a href="{{ route('catalog.index') }}" class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Katalog</a>
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                <span class="font-medium text-[#1F1B16]">{{ $activeCategory->name }}</span>
            @else
                <span class="font-medium text-[#1F1B16]">Katalog</span>
            @endif
        </nav>

        <div class="flex items-center gap-4">
            <span class="font-mono text-[12px] leading-[16px] text-[#7B7266] tabular-nums">
                {{ $products->total() }} item tersedia
            </span>
            @if(request()->hasAny(['q', 'category', 'condition', 'min_price', 'max_price', 'sort']))
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1 text-[12px] leading-[16px] font-medium text-[#B91C1C] hover:underline">
                    <x-unslop-icon name="x" :size="14" />
                    <span>Reset filter</span>
                </a>
            @endif
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8 items-start">

        <!-- Filter Sidebar (280px) -->
        <aside class="w-full lg:w-[280px] shrink-0">
            <form action="{{ route('catalog.index') }}" method="GET" class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-5 space-y-5">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                <!-- Sorting -->
                <div>
                    <label for="catalog-sort" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                        Urutkan
                    </label>
                    <select id="catalog-sort" name="sort" onchange="this.form.submit()" class="w-full h-10 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] px-3 text-[13px] text-[#1F1B16] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru masuk</option>
                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Harga: terendah</option>
                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Harga: tertinggi</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama: A ke Z</option>
                    </select>
                </div>

                <div class="border-t border-[#E6E0D6]"></div>

                <!-- Category Radio List -->
                <div class="space-y-2">
                    <span class="block text-[12px] leading-[16px] font-medium text-[#5E554A]">Kategori</span>
                    <div class="space-y-1">
                        @php $isAllCat = !request('category'); @endphp
                        <label class="flex items-center justify-between p-2 rounded-[8px] cursor-pointer u-transition {{ $isAllCat ? 'bg-[#EFE9DF] text-[#1F1B16] font-medium' : 'text-[#5E554A] hover:bg-[#EFE9DF]/60' }}">
                            <div class="flex items-center gap-2">
                                <input type="radio" name="category" value="" onchange="this.form.submit()" {{ $isAllCat ? 'checked' : '' }} class="sr-only">
                                <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isAllCat ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                    @if($isAllCat)
                                        <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                    @endif
                                </span>
                                <span class="text-[13px] leading-[20px]">Semua kategori</span>
                            </div>
                        </label>

                        @foreach($categories as $category)
                            @php $isCat = request('category') === $category->slug; @endphp
                            <label class="flex items-center justify-between p-2 rounded-[8px] cursor-pointer u-transition {{ $isCat ? 'bg-[#EFE9DF] text-[#1F1B16] font-medium' : 'text-[#5E554A] hover:bg-[#EFE9DF]/60' }}">
                                <div class="flex items-center gap-2 min-w-0">
                                    <input type="radio" name="category" value="{{ $category->slug }}" onchange="this.form.submit()" {{ $isCat ? 'checked' : '' }} class="sr-only">
                                    <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isCat ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                        @if($isCat)
                                            <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                        @endif
                                    </span>
                                    <span class="text-[13px] leading-[20px] truncate">{{ $category->name }}</span>
                                </div>
                                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums shrink-0">{{ $category->products_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-[#E6E0D6]"></div>

                <!-- Condition Radio List -->
                <div class="space-y-2">
                    <span class="block text-[12px] leading-[16px] font-medium text-[#5E554A]">Kondisi</span>
                    <div class="space-y-1">
                        @php
                            $conditions = [
                                '' => 'Semua kondisi',
                                'new' => 'Grade S · Baru',
                                'like_new' => 'Grade A · Seperti baru',
                                'good' => 'Grade B+ · Bagus',
                                'fair' => 'Grade B · Cukup',
                            ];
                        @endphp
                        @foreach($conditions as $cKey => $cLabel)
                            @php $isCond = (string) request('condition', '') === (string) $cKey; @endphp
                            <label class="flex items-center gap-2 p-2 rounded-[8px] cursor-pointer u-transition {{ $isCond ? 'bg-[#EFE9DF] text-[#1F1B16] font-medium' : 'text-[#5E554A] hover:bg-[#EFE9DF]/60' }}">
                                <input type="radio" name="condition" value="{{ $cKey }}" onchange="this.form.submit()" {{ $isCond ? 'checked' : '' }} class="sr-only">
                                <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isCond ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                    @if($isCond)
                                        <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                    @endif
                                </span>
                                <span class="text-[13px] leading-[20px]">{{ $cLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-[#E6E0D6]"></div>

                <!-- Price Range -->
                <div class="space-y-2">
                    <span class="block text-[12px] leading-[16px] font-medium text-[#5E554A]">Rentang harga</span>
                    <input
                        type="number"
                        name="min_price"
                        value="{{ request('min_price') }}"
                        placeholder="Min Rp 0"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] font-mono text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                    >
                    <input
                        type="number"
                        name="max_price"
                        value="{{ request('max_price') }}"
                        placeholder="Maks Rp 10.000.000"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] font-mono text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                    >
                    <button type="submit" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                        Terapkan filter
                    </button>
                </div>
            </form>
        </aside>

        <!-- Product Grid -->
        <section class="flex-1 min-w-0 w-full space-y-6" aria-label="Daftar produk">
            @if($products->isEmpty())
                <div class="bg-[#FDFBF7] rounded-[16px] p-12 border border-[#E6E0D6] text-center space-y-4">
                    <h3 class="font-serif text-[24px] leading-[28px] text-[#1F1B16]">
                        Belum ada produk yang sesuai
                    </h3>
                    <p class="text-[13px] leading-[20px] text-[#5E554A] max-w-sm mx-auto">
                        Sesuaikan kata kunci pencarian, rentang harga, atau reset filter untuk melihat koleksi lainnya.
                    </p>
                    <div>
                        <a href="{{ route('catalog.index') }}" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                            Reset filter
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @include('catalog::partials.product-card', [
                            'product' => $product,
                            'imgHeight' => 'h-[260px]',
                            'showCta' => true,
                        ])
                    @endforeach
                </div>

                <div class="pt-6 border-t border-[#E6E0D6]">
                    {{ $products->links('catalog::partials.pagination-warm', ['itemLabel' => 'produk']) }}
                </div>
            @endif
        </section>

    </div>
</div>
@endsection
