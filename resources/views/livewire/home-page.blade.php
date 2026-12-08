<div>
    {{-- Hero Section --}}
    <section class="border-b border-[#E6E0D6] bg-[#FDFBF7]">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-4 py-10 sm:px-6 sm:py-14 lg:grid-cols-12 lg:gap-12 lg:px-8">
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 rounded-[6px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 py-1.5">
                    <span class="u-dot bg-[#5B21E6]"></span>
                    <span class="font-mono text-[11px] font-medium text-[#1F1B16]">Kurasi preloved dengan Grade Seal terverifikasi</span>
                </div>

                <h1 class="font-serif text-[40px] leading-[1.08] text-[#1F1B16] sm:text-[52px]">
                    Barang pilihan yang layak dipakai lebih lama
                </h1>

                <p class="max-w-xl text-[15px] leading-relaxed text-[#5E554A]">
                    Setiap sepatu, tas, jam tangan, elektronik, dan pakaian diperiksa menyeluruh sebelum dipajang dengan skor kondisi transparan dan harga jujur
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-primary min-h-[44px] px-5">
                        <span>Jelajahi katalog</span>
                        <x-unslop-icon name="arrow_right" size="15" />
                    </a>
                    <a href="{{ route('catalog', ['condition' => 'like_new']) }}" wire:navigate class="u-btn u-btn-warm-secondary min-h-[44px] px-5">
                        Lihat Grade A
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-4 border-t border-[#E6E0D6] pt-6">
                    <div>
                        <p class="font-mono tnum text-[18px] font-medium text-[#1F1B16]">4</p>
                        <p class="text-[12px] text-[#7B7266]">Tingkat Grade Seal</p>
                    </div>
                    <div>
                        <p class="font-mono tnum text-[18px] font-medium text-[#1F1B16]">5</p>
                        <p class="text-[12px] text-[#7B7266]">Kategori terkurasi</p>
                    </div>
                    <div>
                        <p class="font-mono tnum text-[18px] font-medium text-[#1F1B16]">100%</p>
                        <p class="text-[12px] text-[#7B7266]">Inspeksi fisik asli</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative overflow-hidden rounded-[16px] border border-[#E6E0D6] bg-[#EFE9DF] p-2">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[12px]">
                        <img
                            src="{{ asset('images/unslop_hero_scene.png') }}"
                            alt="Koleksi preloved terkurasi Reloo"
                            class="h-full w-full object-cover"
                        />
                        <div class="absolute bottom-3 left-3">
                            <x-grade-seal condition="like_new" :onPhoto="true" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories Grid (5 Categories) --}}
    <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div>
                <p class="font-mono text-[11px] font-medium text-[#7B7266]">01 · Kategori pilihan</p>
                <h2 class="mt-1 font-serif text-[28px] leading-[34px] text-[#1F1B16]">Telusuri sesuai kebutuhan</h2>
            </div>
            <a href="{{ route('catalog') }}" wire:navigate class="u-transition inline-flex items-center gap-1.5 text-[13px] font-medium text-[#5B21E6] hover:text-[#4C1AC4] whitespace-nowrap">
                <span>Semua produk</span>
                <x-unslop-icon name="arrow_right" size="14" />
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach($categories as $category)
                <a
                    href="{{ route('catalog', ['category' => $category->slug]) }}"
                    wire:navigate
                    class="u-transition group rounded-[16px] border border-[#E6E0D6] bg-[#FDFBF7] p-2.5 hover:border-[#D5CEC2]"
                >
                    <div class="aspect-[4/3] overflow-hidden rounded-[8px] bg-[#EFE9DF]">
                        @if($category->coverUrl())
                            <img
                                src="{{ $category->coverUrl() }}"
                                alt="{{ $category->name }}"
                                loading="lazy"
                                class="u-transition h-full w-full object-cover group-hover:opacity-95"
                            />
                        @else
                            <div class="flex h-full w-full items-center justify-center text-[#7B7266]">
                                <x-unslop-icon name="tag" size="22" />
                            </div>
                        @endif
                    </div>
                    <div class="pt-3 px-1 pb-1">
                        <h3 class="font-serif text-[19px] leading-[24px] text-[#1F1B16]">{{ $category->name }}</h3>
                        <p class="mt-0.5 font-mono tnum text-[12px] text-[#7B7266]">{{ $category->products_count }} produk</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Curated Latest Active Products --}}
    <section class="mx-auto max-w-7xl px-4 pt-14 pb-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div>
                <p class="font-mono text-[11px] font-medium text-[#7B7266]">02 · Kurasi terbaru</p>
                <h2 class="mt-1 font-serif text-[28px] leading-[34px] text-[#1F1B16]">Baru masuk etalase</h2>
            </div>
            <a href="{{ route('catalog') }}" wire:navigate class="u-btn u-btn-warm-secondary min-h-[44px] px-4">
                <span>Buka katalog lengkap</span>
                <x-unslop-icon name="arrow_right" size="14" />
            </a>
        </div>

        @if($featuredProducts->isEmpty())
            <div class="u-card-warm p-10 text-center">
                <p class="font-serif text-[22px] text-[#1F1B16]">Belum ada produk aktif saat ini</p>
                <p class="mt-1 text-[13px] text-[#7B7266]">Silakan periksa kembali beberapa saat lagi</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" wire:key="home-product-{{ $product->id }}" />
                @endforeach
            </div>
        @endif
    </section>
</div>
