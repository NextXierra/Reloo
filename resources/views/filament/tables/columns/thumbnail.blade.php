@php
    $record = $getRecord();
    $url = $getState();

    if (blank($url) && $record) {
        if (method_exists($record, 'coverUrl')) {
            $url = $record->coverUrl();
        } elseif (method_exists($record, 'primaryImageUrl')) {
            $url = $record->primaryImageUrl();
        }
    }

    $name = (string) ($record?->name ?? '');
    $initials = mb_strtoupper(mb_substr(trim($name), 0, 2));
@endphp

<div style="width:40px;height:40px;border-radius:8px;background-color:#F4F4F5;border:1px solid #E5E5E7;overflow:hidden;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
    @if (filled($url))
        <img
            src="{{ $url }}"
            alt="{{ $name }}"
            style="width:100%;height:100%;object-fit:cover;display:block;"
        />
    @elseif ($initials !== '')
        <span
            class="reloo-mono"
            style="font-family:'Geist Mono',monospace;font-size:11px;line-height:16px;font-weight:500;color:#737373;letter-spacing:0.02em;"
        >{{ $initials }}</span>
    @endif
</div>
