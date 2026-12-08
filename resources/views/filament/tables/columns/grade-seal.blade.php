@php
    $condition = $getState() ?? $getRecord()?->condition;

    $meta = null;

    if ($condition instanceof \App\Enums\ProductCondition) {
        $meta = $condition->gradeMeta();
    } elseif ($condition instanceof \BackedEnum) {
        $enumCase = \App\Enums\ProductCondition::tryFrom((string) $condition->value);
        $meta = $enumCase?->gradeMeta();
    } else {
        $normalized = $condition !== null ? trim((string) $condition) : '';
        $enumCase = $normalized !== '' ? \App\Enums\ProductCondition::tryFrom($normalized) : null;
        $meta = $enumCase?->gradeMeta();
    }

    $meta ??= [
        'label' => 'Preloved',
        'dot' => '#7B7266',
    ];
@endphp

<span
    class="u-grade-seal"
    style="display:inline-flex;align-items:center;gap:6px;padding:4px 8px;border-radius:6px;border:1px solid #E5E5E7;background-color:#FFFFFF;white-space:nowrap;line-height:1;"
>
    <span
        class="u-dot"
        style="width:6px;height:6px;border-radius:9999px;background-color:{{ $meta['dot'] }};flex-shrink:0;display:inline-block;"
    ></span>
    <span
        class="reloo-mono"
        style="font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;font-feature-settings:'tnum' 1;font-size:11px;line-height:16px;font-weight:500;color:#171717;white-space:nowrap;"
    >{{ $meta['label'] }}</span>
</span>
