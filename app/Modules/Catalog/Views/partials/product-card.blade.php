@php
    $imgHeight = $imgHeight ?? 'h-[264px]';
    $showCta = $showCta ?? true;
    $showGrade = $showGrade ?? true;
@endphp

<article class="bg-[#FDFBF7] border border-[#E6E0D6] hover:border-[#D5CEC2] rounded-[16px] p-3 flex flex-col gap-3 u-transition">
    <a href="{{ route('catalog.show', $product->slug) }}" class="relative block w-full {{ $imgHeight }} bg-[#EFE9DF] border border-[#E6E0D6] rounded-[8px] overflow-hidden shrink-0">
        @if($product->primaryImage)
            <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center font-mono text-[12px] text-[#7B7266]">
                Foto belum tersedia
            </div>
        @endif

        @if($showGrade)
            <x-grade-seal :condition="$product->condition" :on-photo="true" class="absolute left-3 bottom-3 z-10 pointer-events-none" />
        @endif
    </a>

    <div class="px-1 flex flex-col gap-1 flex-1">
        <div class="flex items-center justify-between gap-2">
            <span class="text-[12px] leading-[16px] text-[#7B7266] truncate">
                {{ $product->category?->name ?? 'Katalog' }}
            </span>
            @if($product->stock > 0 && $product->stock <= 2)
                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] tabular-nums shrink-0">
                    Tersisa {{ $product->stock }}
                </span>
            @endif
        </div>

        <div class="min-h-[40px]">
            <h3 class="text-[14px] leading-[20px] font-medium text-[#1F1B16] line-clamp-2">
                <a href="{{ route('catalog.show', $product->slug) }}" class="hover:text-[#5B21E6] u-transition">
                    {{ $product->name }}
                </a>
            </h3>
        </div>
    </div>

    <div class="mt-auto pt-3 px-1 pb-1 border-t border-[#E6E0D6] flex flex-col gap-3">
        <div class="flex items-baseline justify-between gap-2">
            <span class="font-mono text-[15px] leading-[20px] font-medium text-[#1F1B16] tabular-nums">
                {{ $product->formatted_price }}
            </span>
            @if($product->formatted_original_price)
                <span class="font-mono text-[11px] leading-[16px] text-[#7B7266] line-through tabular-nums">
                    {{ $product->formatted_original_price }}
                </span>
            @endif
        </div>

        @if($showCta)
            <a href="{{ route('catalog.show', $product->slug) }}" class="u-btn u-btn-warm-secondary h-9 px-4 w-full text-[13px]">
                Lihat rincian
            </a>
        @endif
    </div>
</article>
