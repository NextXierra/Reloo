@php
    $record = $getRecord();
    $shipment = $record?->shipment;
@endphp

<div style="white-space: nowrap;">
    @if ($shipment && filled($shipment->tracking_number))
        <span class="reloo-mono" style="display: block; font-size: 11px; line-height: 16px; font-weight: 500; color: #171717; font-variant-numeric: tabular-nums;">
            {{ $shipment->tracking_number }}
        </span>
        <span style="display: block; font-size: 11px; line-height: 16px; color: #737373;">
            {{ $shipment->courierLabel() }}
        </span>
    @else
        <span style="font-size: 12px; line-height: 16px; color: #737373;">
            Belum ada resi
        </span>
    @endif
</div>
