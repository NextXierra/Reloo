<a
    href="{{ route('cart') }}"
    wire:navigate
    aria-label="Keranjang belanja"
    class="u-transition inline-flex items-center gap-2 min-h-[44px] rounded-[8px] border border-[#E6E0D6] bg-[#FDFBF7] px-3 py-1.5 text-[13px] font-medium text-[#1F1B16] hover:border-[#D5CEC2] hover:bg-[#EFE9DF]/50 whitespace-nowrap"
>
    <x-unslop-icon name="bag" size="16" class="text-[#5E554A]" />
    <span class="hidden sm:inline">Keranjang</span>
    <span @class([
        'inline-flex min-w-[20px] h-5 items-center justify-center rounded-[6px] px-1.5 font-mono tnum text-[11px] font-medium',
        'bg-[#5B21E6] text-white' => $count > 0,
        'bg-[#EFE9DF] text-[#5E554A]' => $count === 0,
    ])>
        {{ $count }}
    </span>
</a>
