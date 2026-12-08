@php
    $stock = (int) ($getState() ?? $getRecord()?->stock ?? 0);

    if ($stock > 1) {
        $label = "{$stock} unit";
        $color = '#16A34A';
    } elseif ($stock === 1) {
        $label = '1 unit';
        $color = '#DC2626';
    } else {
        $label = 'Habis';
        $color = '#DC2626';
    }
@endphp

<span
    class="reloo-mono"
    style="font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;font-feature-settings:'tnum' 1;font-size:12px;line-height:16px;font-weight:500;color:{{ $color }};white-space:nowrap;"
>{{ $label }}</span>
