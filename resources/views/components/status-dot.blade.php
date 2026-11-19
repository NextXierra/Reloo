@props([
    'meta' => null,
    'label' => null,
    'dot' => '#737373',
    'textColor' => '#525252',
    'bg' => null,
    'border' => null,
    'size' => 12,
    'tag' => false,
])

@php
    $resolvedLabel = $label ?? ($meta['label'] ?? '-');
    $resolvedDot = $meta['dot'] ?? $dot;
    $resolvedText = $meta['text_color'] ?? $meta['text'] ?? $textColor;
    $resolvedBg = $bg ?? ($meta['bg_color'] ?? null);
    $resolvedBorder = $border ?? ($meta['border_color'] ?? null);
    $isTag = (bool) ($tag || $bg || $border || ($tag && ($resolvedBg || $resolvedBorder)));
    $fontSizeClass = ((int) $size >= 13) ? 'text-[13px] leading-[20px]' : 'text-[12px] leading-[16px]';
@endphp

<span {{ $attributes->merge([
    'class' => 'u-status-dot ' . ($isTag ? 'u-status-dot--tag' : ''),
]) }} @if($isTag) style="background-color: {{ $resolvedBg ?? '#FFFFFF' }}; border-color: {{ $resolvedBorder ?? '#E5E5E7' }};" @endif>
    <span class="u-dot" style="background-color: {{ $resolvedDot }};"></span>
    <span class="font-sans font-medium whitespace-nowrap {{ $fontSizeClass }}" style="color: {{ $resolvedText }};">{{ $resolvedLabel }}</span>
</span>
