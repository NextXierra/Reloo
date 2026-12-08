<x-filament-widgets::widget>
    <div class="reloo-stats-grid">
        @foreach($cards as $card)
            @if($card['url'])
                <a href="{{ $card['url'] }}" class="reloo-graphite-card reloo-stat-card">
            @else
                <div class="reloo-graphite-card reloo-stat-card">
            @endif
                    <p style="margin:0;font-size:13px;line-height:20px;color:#737373;">
                        {{ $card['label'] }}
                    </p>
                    <p class="reloo-tnum" style="margin:0;font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif;font-size:28px;line-height:36px;font-weight:500;letter-spacing:-0.015em;color:#171717;">
                        {{ $card['value'] }}
                    </p>
                    <p class="{{ $card['tnum_delta'] ? 'reloo-tnum' : '' }}" style="margin:0;font-size:12px;line-height:16px;{{ $card['positive'] ? 'font-weight:500;color:#16A34A;' : 'color:#737373;' }}">
                        {{ $card['delta'] }}
                    </p>
            @if($card['url'])
                </a>
            @else
                </div>
            @endif
        @endforeach
    </div>
</x-filament-widgets::widget>
