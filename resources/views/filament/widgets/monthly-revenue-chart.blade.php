<x-filament-widgets::widget>
    <section class="reloo-graphite-card" style="padding:24px;display:flex;flex-direction:column;justify-content:space-between;gap:24px;height:100%;box-sizing:border-box;">
        <div style="display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:12px;">
            <div>
                <h2 style="margin:0;font-size:15px;line-height:20px;font-weight:500;color:#171717;">Omset bulanan</h2>
                <p style="margin:4px 0 0;font-size:12px;line-height:16px;color:#737373;">{{ $rangeLabel }}</p>
            </div>

            <div style="display:flex;align-items:center;gap:16px;font-size:12px;line-height:16px;color:#737373;">
                <span style="display:inline-flex;align-items:center;gap:6px;">
                    <span style="width:10px;height:10px;border-radius:2px;background-color:#E4E4E7;display:inline-block;"></span>
                    <span>Bulan lalu</span>
                </span>
                <span style="display:inline-flex;align-items:center;gap:6px;color:#171717;font-weight:500;">
                    <span style="width:10px;height:10px;border-radius:2px;background-color:#5B21E6;display:inline-block;"></span>
                    <span>{{ $currentMonthName }}</span>
                </span>
            </div>
        </div>

        <div style="position:relative;padding-top:32px;">
            <div style="display:grid;grid-template-columns:52px 1fr;gap:16px;align-items:stretch;">
                <div class="reloo-mono" style="display:flex;flex-direction:column;justify-content:space-between;height:184px;text-align:right;font-size:11px;line-height:14px;color:#737373;">
                    @foreach($yTicks as $tick)
                        <span>{{ $tick }}</span>
                    @endforeach
                </div>

                <div style="position:relative;height:184px;">
                    <div style="position:absolute;inset:0;display:flex;flex-direction:column;justify-content:space-between;pointer-events:none;">
                        @for($line = 0; $line < 5; $line++)
                            <div style="width:100%;border-top:1px solid #E5E5E7;"></div>
                        @endfor
                    </div>

                    <div style="position:relative;z-index:10;height:100%;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px;align-items:end;padding:0 12px;">
                        @foreach($monthlyRevenue as $slot)
                            @php
                                $barPct = $slot['total'] > 0 ? max(6, $slot['pct']) : 3;
                            @endphp
                            <div style="height:100%;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;">
                                <div style="width:100%;max-width:44px;height:100%;display:flex;align-items:flex-end;justify-content:center;">
                                    <div
                                        class="{{ $slot['is_current'] ? '' : 'reloo-chart-bar-muted' }}"
                                        style="position:relative;width:100%;border-radius:6px 6px 0 0;height:{{ $barPct }}%;{{ $slot['is_current'] ? 'background-color:#5B21E6;' : '' }}"
                                        title="{{ $slot['full_label'] }}: Rp {{ number_format($slot['total'], 0, ',', '.') }}"
                                    >
                                        @if($slot['is_current'])
                                            <span
                                                class="reloo-mono"
                                                style="position:absolute;bottom:calc(100% + 8px);left:50%;transform:translateX(-50%);padding:2px 8px;border-radius:6px;background-color:#171717;color:#FFFFFF;font-size:11px;line-height:16px;font-weight:500;white-space:nowrap;pointer-events:none;z-index:20;"
                                            >
                                                {{ $slot['formatted_short'] }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:52px 1fr;gap:16px;margin-top:12px;">
                <div></div>
                <div style="display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px;padding:0 12px;text-align:center;">
                    @foreach($monthlyRevenue as $slot)
                        <span class="reloo-mono" style="font-size:11px;line-height:16px;{{ $slot['is_current'] ? 'font-weight:500;color:#171717;' : 'color:#737373;' }}">
                            {{ $slot['label'] }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-filament-widgets::widget>
