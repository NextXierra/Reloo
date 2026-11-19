@extends('layouts.store')

@section('title', 'Reloo · Kurasi Barang Preloved Terverifikasi')

@section('content')
<div>
    <!-- Hero Scene (Full-bleed 1440 x 560) -->
    <section class="relative w-full bg-[#F7F4EE] border-b border-[#E6E0D6] overflow-hidden min-h-[440px] lg:h-[560px]">
        <img
            src="{{ asset('images/unslop_hero_scene.png') }}"
            alt="Kurasi barang preloved Reloo"
            class="hidden md:block absolute inset-0 w-full h-full object-cover object-center pointer-events-none select-none"
        >
        <div class="relative z-10 max-w-[1280px] mx-auto px-4 sm:px-8 h-full min-h-[440px] lg:min-h-[560px] flex items-center">
            <div class="w-full max-w-[540px] py-12 lg:py-0">
                <p class="font-mono text-[12px] leading-[16px] text-[#7B7266] pb-4">
                    Kurasi fisik 10 titik &middot; Jakarta
                </p>
                <h1 class="font-serif text-[36px] sm:text-[48px] lg:text-[56px] leading-[40px] sm:leading-[52px] lg:leading-[60px] tracking-[-1.4px] text-[#1F1B16] pb-4">
                    Barang pilihan yang teruji keasliannya
                </h1>
                <p class="text-[16px] sm:text-[18px] leading-[24px] sm:leading-[28px] text-[#5E554A] pb-8">
                    Sepatu, jam tangan mekanik, tas, dan audio preloved dengan laporan kondisi transparan sebelum dikirim.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('catalog.index') }}" class="u-btn u-btn-warm-primary h-11 px-5 text-[14px]">
                        Jelajahi katalog
                    </a>
                    <a href="#kurasi" class="u-btn u-btn-warm-secondary h-11 px-5 text-[14px]">
                        Cara kurasi
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-16 pb-24 space-y-16">
        <!-- Section 1: Kategori -->
        <section class="space-y-6">
            <div class="pb-4 border-b border-[#E6E0D6] flex items-end justify-between gap-4">
                <h2 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
                    Kategori
                </h2>
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1 text-[13px] leading-[20px] font-medium text-[#5E554A] hover:text-[#1F1B16] u-transition">
                    <span>Lihat semua</span>
                    <x-unslop-icon name="arrow_right" class="text-[#7B7266]" />
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categories as $cat)
                    <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="bg-[#FDFBF7] border border-[#E6E0D6] hover:border-[#D5CEC2] rounded-[16px] p-3 flex flex-col gap-3 u-transition">
                        <div class="h-[204px] rounded-[8px] border border-[#E6E0D6] bg-[#EFE9DF] overflow-hidden">
                            @if($cat->image_path)
                                <img src="{{ $cat->image_path }}" alt="{{ $cat->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center font-mono text-[12px] text-[#7B7266]">
                                    {{ mb_strtoupper(mb_substr($cat->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <div class="px-1 pb-1 flex items-center justify-between gap-2">
                            <span class="text-[14px] leading-[20px] font-medium text-[#1F1B16] truncate">{{ $cat->name }}</span>
                            <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums shrink-0">{{ $cat->products_count }} item</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Section 2: Koleksi terbaru di etalase -->
        <section id="kurasi" class="space-y-6">
            <div class="pb-4 border-b border-[#E6E0D6] flex items-end justify-between gap-4">
                <h2 class="font-serif text-[28px] leading-[32px] tracking-[-0.4px] text-[#1F1B16]">
                    Koleksi terbaru di etalase
                </h2>
                <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-1 text-[13px] leading-[20px] font-medium text-[#5E554A] hover:text-[#1F1B16] u-transition">
                    <span>Lihat semua produk</span>
                    <x-unslop-icon name="arrow_right" class="text-[#7B7266]" />
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $item)
                    @include('catalog::partials.product-card', [
                        'product' => $item,
                        'imgHeight' => 'h-[264px]',
                        'showCta' => true,
                    ])
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
