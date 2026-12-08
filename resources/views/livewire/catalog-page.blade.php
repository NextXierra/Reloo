<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- Page Heading & Breadcrumb --}}
    <div class="border-b border-[#E6E0D6] pb-6">
        <nav class="flex items-center gap-2 text-[12px] text-[#7B7266] mb-3" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" wire:navigate class="u-transition hover:text-[#1F1B16]">Beranda</a>
            <span class="text-[#D5CEC2]">/</span>
            <span class="text-[#1F1B16] font-medium">Katalog</span>
        </nav>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-serif text-[34px] leading-[40px] text-[#1F1B16]">Katalog produk preloved</h1>
                <p class="mt-1 text-[14px] text-[#5E554A]">Pilih berdasarkan kategori, skor Grade Seal, atau rentang harga</p>
            </div>
            <p class="font-mono tnum text-[12px] text-[#7B7266]">
                Menampilkan {{ $products->total() }} produk terkurasi
            </p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="mt-6 rounded-[16px] border border-[#E6E0D6] bg-[#FDFBF7] p-4">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
            {{-- Live Debounced Search --}}
            <div class="md:col-span-5">
                <label for="catalog-search" class="sr-only">Cari produk atau SKU</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-[#7B7266]">
                        <x-unslop-icon name="search" size="15" />
                    </span>
                    <input
                        id="catalog-search"
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama barang atau kode SKU"
                        class="u-transition w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] pl-9 pr-3 text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:border-[#5B21E6] focus:outline-none"
                    />
                </div>
            </div>

            {{-- Category Filter --}}
            <div class="md:col-span-3">
                <label for="catalog-category" class="sr-only">Kategori</label>
                <select
                    id="catalog-category"
                    wire:model.live="category"
                    class="u-transition w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none"
                >
                    <option value="">Semua kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Condition Filter --}}
            <div class="md:col-span-2">
                <label for="catalog-condition" class="sr-only">Grade kondisi</label>
                <select
                    id="catalog-condition"
                    wire:model.live="condition"
                    class="u-transition w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none"
                >
                    <option value="">Semua grade</option>
                    @foreach($conditions as $cond)
                        <option value="{{ $cond->value }}">{{ $cond->getLabel() }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Sort --}}
            <div class="md:col-span-2">
                <label for="catalog-sort" class="sr-only">Urutkan</label>
                <select
                    id="catalog-sort"
                    wire:model.live="sort"
                    class="u-transition w-full min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#F7F4EE] px-3 text-[13px] text-[#1F1B16] focus:border-[#5B21E6] focus:outline-none"
                >
                    <option value="newest">Terbaru</option>
                    <option value="price_asc">Harga terendah</option>
                    <option value="price_desc">Harga tertinggi</option>
                </select>
            </div>
        </div>

        @if($search !== '' || $category !== '' || $condition !== '' || $sort !== 'newest')
            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-[#E6E0D6] pt-3">
                <div class="flex flex-wrap items-center gap-2 text-[12px] text-[#5E554A]">
                    <span>Filter aktif:</span>
                    @if($search !== '')
                        <span class="rounded-[6px] border border-[#E6E0D6] bg-[#F7F4EE] px-2 py-0.5 font-mono">“{{ $search }}”</span>
                    @endif
                    @if($category !== '')
                        <span class="rounded-[6px] border border-[#E6E0D6] bg-[#F7F4EE] px-2 py-0.5">
                            {{ $categories->firstWhere('slug', $category)?->name ?? $category }}
                        </span>
                    @endif
                    @if($condition !== '' && \App\Enums\ProductCondition::tryFrom($condition))
                        <x-grade-seal :condition="$condition" />
                    @endif
                </div>

                <button
                    type="button"
                    wire:click="resetFilters"
                    class="u-transition text-[12px] font-medium text-[#5B21E6] hover:text-[#4C1AC4] cursor-pointer"
                >
                    Atur ulang filter
                </button>
            </div>
        @endif
    </div>

    {{-- Product Grid --}}
    <div wire:loading.class="opacity-60" class="u-transition mt-6">
        @if($products->isEmpty())
            <div class="u-card-warm p-12 text-center space-y-3">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-[12px] border border-[#E6E0D6] bg-[#EFE9DF] text-[#7B7266]">
                    <x-unslop-icon name="search" size="20" />
                </div>
                <h2 class="font-serif text-[24px] text-[#1F1B16]">Tidak ada produk yang cocok</h2>
                <p class="text-[13px] text-[#5E554A]">Coba ubah kata kunci pencarian atau pilih kategori lain</p>
                <div class="pt-2">
                    <button type="button" wire:click="resetFilters" class="u-btn u-btn-warm-secondary min-h-[44px] px-4">
                        Tampilkan semua produk
                    </button>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($products as $product)
                    <x-product-card :product="$product" wire:key="catalog-product-{{ $product->id }}" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
