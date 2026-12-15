@php
    $badgeTitle = $issueCount > 0
        ? "Keranjang belanja · {$issueCount} barang perlu diperhatikan"
        : 'Keranjang belanja';
@endphp

<a
    href="{{ route('cart') }}"
    wire:navigate
    wire:poll.visible.15s="refreshCount"
    title="{{ $badgeTitle }}"
    aria-label="{{ $badgeTitle }}"
    class="h-9 px-3 bg-[#FDFBF7] border border-[#E6E0D6] hover:bg-[#EFE9DF] rounded-[8px] inline-flex items-center gap-2 u-transition"
>
    <x-unslop-icon name="bag" class="text-[#1F1B16]" />
    <span class="font-mono text-[12px] font-medium leading-[16px] {{ $count > 0 ? 'text-[#5B21E6]' : 'text-[#7B7266]' }}">
        {{ $count }}
    </span>
    @if($issueCount > 0)
        <span class="w-1.5 h-1.5 rounded-full bg-[#B91C1C]" aria-hidden="true"></span>
    @endif
</a>
