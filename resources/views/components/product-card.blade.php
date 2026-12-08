@props([
    'product',
])

@php
    $imageUrl = $product->primaryImageUrl();
    $savings = $product->savingsPercent();
@endphp

<a
    href="{{ route('products.show', $product) }}"
    wire:navigate
    class="u-transition group flex flex-col rounded-[16px] border border-[#E6E0D6] bg-[#FDFBF7] p-3 hover:border-[#D5CEC2]"
>
    <div class="relative aspect-[4/3] w-full overflow-hidden rounded-[8px] bg-[#EFE9DF]">
        @if($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="u-transition h-full w-full object-cover group-hover:opacity-95"
            />
        @else
            <div class="flex h-full w-full items-center justify-center text-[#7B7266]">
                <x-unslop-icon name="cube" size="28" />
            </div>
        @endif

        <div class="absolute left-2.5 top-2.5">
            <x-grade-seal :condition="$product->condition" :onPhoto="true" />
        </div>

        @if($product->stock < 1)
            <span class="absolute bottom-2.5 right-2.5 rounded-[6px] border border-[#EACACA] bg-[#FDF0F0]/95 px-2 py-0.5 font-mono text-[11px] font-medium text-[#B91C1C]">
                Habis
            </span>
        @elseif($product->stock === 1)
            <span class="absolute bottom-2.5 right-2.5 rounded-[6px] border border-[#EAD7B0] bg-[#FDF6E7]/95 px-2 py-0.5 font-mono text-[11px] font-medium text-[#A16207]">
                Sisa 1 unit
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col justify-between pt-3 px-1 pb-1">
        <div>
            <p class="text-[12px] text-[#7B7266]">
                {{ $product->category?->name ?? 'Koleksi' }}
            </p>
            <h3 class="mt-1 font-serif text-[20px] leading-[25px] text-[#1F1B16] line-clamp-2">
                {{ $product->name }}
            </h3>
        </div>

        <div class="mt-3 pt-2 border-t border-[#E6E0D6]/70">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <span class="font-mono tnum text-[15px] font-medium text-[#1F1B16]">
                    {{ $product->formattedPrice() }}
                </span>

                @if($savings)
                    <span class="rounded-[6px] border border-[#CFE5D5] bg-[#ECF7F0] px-1.5 py-0.5 font-mono tnum text-[11px] font-medium text-[#15803D]">
                        Hemat {{ $savings }}%
                    </span>
                @endif
            </div>

            @if($product->formattedOriginalPrice())
                <p class="mt-0.5 font-mono tnum text-[12px] text-[#7B7266] line-through">
                    {{ $product->formattedOriginalPrice() }}
                </p>
            @endif
        </div>
    </div>
</a>
