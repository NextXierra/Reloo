@props([
    'condition' => null,
    'sku' => null,
    'onPhoto' => false,
])

@php
    $meta = null;

    if ($condition instanceof \BackedEnum) {
        if (method_exists($condition, 'gradeMeta')) {
            $meta = $condition->gradeMeta();
        } elseif (method_exists($condition, 'gradeLabel') && method_exists($condition, 'dotColor')) {
            $meta = ['label' => $condition->gradeLabel(), 'dot' => $condition->dotColor()];
        }
        $normalized = trim((string) $condition->value);
    } else {
        $normalized = $condition !== null ? trim((string) $condition) : '';
        if ($normalized !== '' && enum_exists(\App\Enums\ProductCondition::class)) {
            $enumCase = \App\Enums\ProductCondition::tryFrom($normalized);
            if ($enumCase !== null) {
                if (method_exists($enumCase, 'gradeMeta')) {
                    $meta = $enumCase->gradeMeta();
                } elseif (method_exists($enumCase, 'gradeLabel') && method_exists($enumCase, 'dotColor')) {
                    $meta = ['label' => $enumCase->gradeLabel(), 'dot' => $enumCase->dotColor()];
                }
            }
        }
    }

    $meta ??= match ($normalized) {
        'new' => ['label' => 'Grade S · 10/10', 'dot' => '#15803D'],
        'like_new' => ['label' => 'Grade A · 9.5/10', 'dot' => '#5B21E6'],
        'good' => ['label' => 'Grade B+ · 8.7/10', 'dot' => '#A16207'],
        'fair' => ['label' => 'Grade B · 7.8/10', 'dot' => '#7B7266'],
        '' => ['label' => 'Preloved', 'dot' => '#7B7266'],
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
