@props([
    'condition' => null,
    'sku' => null,
    'onPhoto' => false,
])

@php
    $normalized = $condition !== null ? trim((string) $condition) : '';
    $meta = class_exists(\App\Modules\Catalog\Models\Product::class)
        ? \App\Modules\Catalog\Models\Product::gradeMetaFor($condition)
        : match ($normalized) {
            'new' => ['label' => 'Grade S · 10/10', 'dot' => '#15803D'],
            'like_new' => ['label' => 'Grade A · 9.5/10', 'dot' => '#5B21E6'],
            'good' => ['label' => 'Grade B+ · 8.7/10', 'dot' => '#A16207'],
            'fair' => ['label' => 'Grade B · 7.8/10', 'dot' => '#7B7266'],
            '' => ['label' => 'Terverifikasi', 'dot' => '#7B7266'],
            default => ['label' => ucfirst(str_replace('_', ' ', $normalized)), 'dot' => '#7B7266'],
        };
@endphp

<span {{ $attributes->merge([
    'class' => 'u-grade-seal ' . ($onPhoto ? 'u-grade-seal--photo' : ''),
]) }}>
    <span class="u-dot" style="background-color: {{ $meta['dot'] }};"></span>
    <span class="font-mono text-[11px] font-medium leading-[16px] text-[#1F1B16] whitespace-nowrap">{{ $meta['label'] }}</span>
    @if($sku)
        <span class="font-mono text-[11px] font-normal leading-[16px] text-[#7B7266] whitespace-nowrap">&middot; {{ $sku }}</span>
    @endif
</span>
