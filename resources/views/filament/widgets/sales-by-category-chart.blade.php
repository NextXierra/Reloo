<x-filament-widgets::widget>
    <section class="reloo-graphite-card" style="padding:24px;display:flex;flex-direction:column;gap:20px;height:100%;box-sizing:border-box;">
        <div>
            <h2 style="margin:0;font-size:15px;line-height:20px;font-weight:500;color:#171717;">Penjualan per kategori</h2>
            <p style="margin:4px 0 0;font-size:12px;line-height:16px;color:#737373;">Kontribusi omset {{ $currentMonthLabel }}</p>
        </div>

        <div style="display:flex;flex-direction:column;justify-content:center;gap:16px;flex:1;">
            @forelse($categorySales as $cat)
                @php
                    $isLeader = $loop->first && $cat['total'] > 0;
                    $fillPct = $cat['total'] > 0 ? max(5, $cat['pct']) : 0;
                @endphp
                <div style="display:flex;flex-direction:column;gap:6px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <span style="font-size:13px;line-height:20px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;{{ $isLeader ? 'font-weight:500;color:#171717;' : 'color:#525252;' }}">
                            {{ $cat['name'] }}
                        </span>
                        <span class="reloo-mono" style="font-size:12px;line-height:20px;flex-shrink:0;{{ $isLeader ? 'font-weight:500;color:#171717;' : 'color:#525252;' }}">
                            {{ $cat['formatted_total'] }}
                        </span>
                    </div>
                    <div style="width:100%;height:6px;border-radius:9999px;background-color:#F4F4F5;overflow:hidden;">
                        <div style="height:100%;border-radius:9999px;width:{{ $fillPct }}%;background-color:{{ $isLeader ? '#5B21E6' : '#D4D4D8' }};"></div>
                    </div>
                </div>
            @empty
                <p style="margin:0;font-size:13px;line-height:20px;color:#737373;">Belum ada kategori aktif</p>
            @endforelse
        </div>
    </section>
</x-filament-widgets::widget>
