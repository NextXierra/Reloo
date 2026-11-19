@php
    $itemLabel = $itemLabel ?? 'item';
@endphp

<div class="flex flex-col sm:flex-row items-center justify-between gap-4">
    <p class="text-[12px] leading-[16px] text-[#737373] tnum">
        Menampilkan {{ $paginator->firstItem() ?? 0 }}&ndash;{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} {{ $itemLabel }}
    </p>

    @if ($paginator->hasPages())
        <nav aria-label="Navigasi halaman" class="bg-[#FFFFFF] border border-[#E5E5E7] rounded-[8px] p-1 inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#D4D4D8] cursor-not-allowed">
                    <x-unslop-icon name="chevron_left" :size="16" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#525252] hover:bg-[#F4F4F5] hover:text-[#171717] u-transition">
                    <x-unslop-icon name="chevron_left" :size="16" />
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center font-mono text-[12px] text-[#737373]">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center font-mono text-[12px] font-medium bg-[#171717] text-white tnum">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center font-mono text-[12px] font-medium text-[#525252] hover:bg-[#F4F4F5] hover:text-[#171717] u-transition tnum">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#525252] hover:bg-[#F4F4F5] hover:text-[#171717] u-transition">
                    <x-unslop-icon name="chevron_right" :size="16" />
                </a>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya" class="w-8 h-8 rounded-[4px] inline-flex items-center justify-center text-[#D4D4D8] cursor-not-allowed">
                    <x-unslop-icon name="chevron_right" :size="16" />
                </span>
            @endif
        </nav>
    @endif
</div>
