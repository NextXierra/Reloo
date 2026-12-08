@php
    $record = $getRecord();
    $meta = $record?->payment?->status?->statusMeta();
@endphp

@if ($meta)
    <span style="display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;">
        <span style="width: 6px; height: 6px; border-radius: 9999px; flex-shrink: 0; background-color: {{ $meta['dot'] }};"></span>
        <span style="font-size: 12px; line-height: 16px; font-weight: 500; color: {{ $meta['text_color'] }};">
            {{ $meta['label'] }}
        </span>
    </span>
@else
    <span style="font-size: 12px; line-height: 16px; color: #737373;">-</span>
@endif
