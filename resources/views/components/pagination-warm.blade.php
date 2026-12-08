@php
    $itemLabel = $itemLabel ?? 'produk';
@endphp

<div class="flex flex-col sm:flex-row items-center justify-between gap-4">
    <p class="text-[13px] leading-[20px] text-[#7B7266] tabular-nums">
        Menampilkan {{ $paginator->firstItem() ?? 0 }}&ndash;{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} {{ $itemLabel }}
    </p>

    @if ($paginator->hasPages())
        <nav aria-label="Navigasi halaman" class="bg-[#FDFBF7] border border-[#E6E0D6] rounded-[8px] p-1 inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#D5CEC2] cursor-not-allowed">
                    <x-unslop-icon name="chevron_left" :size="16" />
                </span>
            @else
                <button type="button" wire:click="previousPage" rel="prev" aria-label="Halaman sebelumnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16] u-transition cursor-pointer">
                    <x-unslop-icon name="chevron_left" :size="16" />
                </button>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center font-mono text-[12px] text-[#7B7266]">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center font-mono text-[12px] font-medium bg-[#1F1B16] text-white tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }})" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center font-mono text-[12px] font-medium text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16] u-transition tabular-nums cursor-pointer">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage" rel="next" aria-label="Halaman berikutnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#5E554A] hover:bg-[#EFE9DF] hover:text-[#1F1B16] u-transition cursor-pointer">
                    <x-unslop-icon name="chevron_right" :size="16" />
                </button>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#D5CEC2] cursor-not-allowed">
                    <x-unslop-icon name="chevron_right" :size="16" />
                </span>
            @endif
        </nav>
    @endif
</div>
