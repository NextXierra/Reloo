@php
    $record = $getRecord();
    $createdAt = $record?->created_at;
@endphp

<div class="reloo-mono" style="white-space: nowrap; font-variant-numeric: tabular-nums;">
    @if ($createdAt)
        <span style="display: block; font-size: 12px; line-height: 16px; color: #525252;">
            {{ $createdAt->format('d/m/Y') }}
        </span>
        <span style="display: block; font-size: 11px; line-height: 16px; color: #737373;">
            {{ $createdAt->format('H:i') }} WIB
        </span>
    @else
        <span style="font-size: 12px; line-height: 16px; color: #737373;">-</span>
    @endif
</div>
