@php
    $conditionOptions = [
        '' => 'Semua kondisi',
        'new' => 'Grade S · Baru',
        'like_new' => 'Grade A · Seperti baru',
        'good' => 'Grade B+ · Bagus',
        'fair' => 'Grade B · Cukup',
    ];
@endphp

<div class="max-w-[1280px] mx-auto px-4 sm:px-8 pt-10 pb-24 space-y-8">

    <!-- Breadcrumb Bar & Heading -->
    <div class="pb-4 border-b border-[#E6E0D6] space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[13px] leading-[20px]">
                <a href="{{ route('home') }}" wire:navigate class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Beranda</a>
                <span class="font-mono text-[12px] text-[#D5CEC2]">/</span>
                @if($activeCategory)
                    <a href="{{ route('catalog') }}" wire:navigate class="text-[#7B7266] hover:text-[#1F1B16] u-transition">Katalog</a>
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
                @if($hasActiveFilters)
                    <button type="button" wire:click="resetFilters" class="inline-flex items-center gap-1 text-[12px] leading-[16px] font-medium text-[#B91C1C] hover:underline cursor-pointer">
                        <x-unslop-icon name="x" :size="14" />
                        <span>Reset filter</span>
                    </button>
                @endif
            </div>
        </div>

        <h1 class="font-serif text-[32px] leading-[36px] tracking-[-0.5px] text-[#1F1B16]">
            {{ $activeCategory ? $activeCategory->name : 'Katalog Belanja' }}
        </h1>
    </div>

    <div x-data="{ filtersOpen: false }" class="flex flex-col lg:flex-row gap-8 items-start">

        <!-- Filter Sidebar (280px) -->
        <aside class="w-full lg:w-[280px] shrink-0 space-y-3">
            <button
                type="button"
                x-on:click="filtersOpen = !filtersOpen"
                :aria-expanded="filtersOpen.toString()"
                class="lg:hidden w-full h-10 px-4 rounded-[12px] bg-[#FDFBF7] border border-[#E6E0D6] flex items-center justify-between text-[13px] font-medium text-[#1F1B16] cursor-pointer"
            >
                <span>Filter &amp; Urutkan</span>
                <x-unslop-icon name="chevron_down" size="15" class="text-[#7B7266]" />
            </button>

            <form
                wire:submit="applyFilters"
                x-bind:class="filtersOpen ? 'block' : 'hidden lg:block'"
                class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[16px] p-5 space-y-5"
            >
                <!-- Sorting -->
                <div>
                    <label for="catalog-sort" class="block text-[12px] leading-[16px] font-medium text-[#5E554A] mb-2">
                        Urutkan
                    </label>
                    <select
                        id="catalog-sort"
                        wire:model.live="sort"
                        class="w-full h-10 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] px-3 text-[13px] text-[#1F1B16] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                    >
                        <option value="newest">Terbaru masuk</option>
                        <option value="price_asc">Harga: terendah</option>
                        <option value="price_desc">Harga: tertinggi</option>
                        <option value="name_asc">Nama: A ke Z</option>
                    </select>
                </div>

                <div class="border-t border-[#E6E0D6]"></div>

                <!-- Category Radio List -->
                <div class="space-y-2">
                    <span class="block text-[12px] leading-[16px] font-medium text-[#5E554A]">Kategori</span>
                    <div class="space-y-1">
                        @php $isAllCat = $category === ''; @endphp
                        <label class="flex items-center justify-between p-2 rounded-[8px] cursor-pointer u-transition {{ $isAllCat ? 'bg-[#EFE9DF] text-[#1F1B16] font-medium' : 'text-[#5E554A] hover:bg-[#EFE9DF]/60' }}">
                            <div class="flex items-center gap-2">
                                <input type="radio" wire:model.live="category" name="category" value="" class="sr-only" />
                                <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isAllCat ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                    @if($isAllCat)
                                        <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                    @endif
                                </span>
                                <span class="text-[13px] leading-[20px]">Semua kategori</span>
                            </div>
                        </label>

                        @foreach($categories as $cat)
                            @php $isCat = $category === $cat->slug; @endphp
                            <label wire:key="filter-cat-{{ $cat->id }}" class="flex items-center justify-between p-2 rounded-[8px] cursor-pointer u-transition {{ $isCat ? 'bg-[#EFE9DF] text-[#1F1B16] font-medium' : 'text-[#5E554A] hover:bg-[#EFE9DF]/60' }}">
                                <div class="flex items-center gap-2 min-w-0">
                                    <input type="radio" wire:model.live="category" name="category" value="{{ $cat->slug }}" class="sr-only" />
                                    <span class="w-4 h-4 rounded-full flex items-center justify-center shrink-0 {{ $isCat ? 'border-[1.5px] border-[#5B21E6] bg-[#FDFBF7]' : 'border border-[#D5CEC2] bg-[#FDFBF7]' }}">
                                        @if($isCat)
                                            <span class="w-2 h-2 rounded-full bg-[#5B21E6]"></span>
                                        @endif
                                    </span>
                                    <span class="text-[13px] leading-[20px] truncate">{{ $cat->name }}</span>
                                </div>
                                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums shrink-0">{{ $cat->products_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-[#E6E0D6]"></div>

                <!-- Condition Radio List -->
                <div class="space-y-2">
                    <span class="block text-[12px] leading-[16px] font-medium text-[#5E554A]">Kondisi</span>
                    <div class="space-y-1">
                        @foreach($conditionOptions as $cKey => $cLabel)
                            @php $isCond = $condition === $cKey; @endphp
                            <label wire:key="filter-cond-{{ $cKey !== '' ? $cKey : 'all' }}" class="flex items-center gap-2 p-2 rounded-[8px] cursor-pointer u-transition {{ $isCond ? 'bg-[#EFE9DF] text-[#1F1B16] font-medium' : 'text-[#5E554A] hover:bg-[#EFE9DF]/60' }}">
                                <input type="radio" wire:model.live="condition" name="condition" value="{{ $cKey }}" class="sr-only" />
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
                        wire:model="minPrice"
                        placeholder="Min Rp 0"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] font-mono text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                    />
                    <input
                        type="number"
                        wire:model="maxPrice"
                        placeholder="Maks Rp 10.000.000"
                        class="w-full h-10 px-3 bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] font-mono text-[13px] text-[#1F1B16] placeholder:text-[#7B7266] focus:bg-[#FDFBF7] focus:border-[#1F1B16] focus:outline-none u-transition"
                    />
                    <button type="submit" class="u-btn u-btn-warm-primary h-10 w-full text-[13px]">
                        Terapkan filter
                    </button>
                </div>
            </form>
        </aside>

        <!-- Product Grid -->
        <section wire:loading.class="opacity-60" class="flex-1 min-w-0 w-full space-y-6 u-transition" aria-label="Daftar produk">
            @if($products->isEmpty())
                <div class="bg-[#FDFBF7] rounded-[16px] p-12 border border-[#E6E0D6] text-center space-y-4">
                    <h3 class="font-serif text-[24px] leading-[28px] text-[#1F1B16]">
                        Belum ada produk yang sesuai
                    </h3>
                    <p class="text-[13px] leading-[20px] text-[#5E554A] max-w-sm mx-auto">
                        Sesuaikan kata kunci pencarian, rentang harga, atau reset filter untuk melihat koleksi lainnya.
                    </p>
                    <div>
                        <button type="button" wire:click="resetFilters" class="u-btn u-btn-warm-primary h-10 px-5 text-[13px]">
                            Reset filter
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <x-product-card
                            :product="$product"
                            imgHeight="h-[260px]"
                            :showCta="true"
                            wire:key="catalog-product-{{ $product->id }}"
                        />
                    @endforeach
                </div>

                <div class="pt-6 border-t border-[#E6E0D6]">
                    {{ $products->links('components.pagination-warm', ['itemLabel' => 'produk']) }}
                </div>
            @endif
        </section>

    </div>
</div>
