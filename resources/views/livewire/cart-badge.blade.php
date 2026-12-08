<a
    href="{{ route('cart') }}"
    wire:navigate
    title="Keranjang belanja"
    aria-label="Keranjang belanja"
    class="h-9 px-3 bg-[#FDFBF7] border border-[#E6E0D6] hover:bg-[#EFE9DF] rounded-[8px] inline-flex items-center gap-2 u-transition"
>
    <x-unslop-icon name="bag" class="text-[#1F1B16]" />
    <span class="font-mono text-[12px] font-medium leading-[16px] {{ $count > 0 ? 'text-[#5B21E6]' : 'text-[#7B7266]' }}">
        {{ $count }}
    </span>
</a>
