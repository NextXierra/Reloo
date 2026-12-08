<x-filament-widgets::widget>
    <section class="reloo-graphite-card" style="overflow:hidden;">
        <div style="padding:20px 24px;border-bottom:1px solid #E5E5E7;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;">
            <div>
                <h2 style="margin:0;font-size:15px;line-height:20px;font-weight:500;color:#171717;">Pesanan terbaru</h2>
                <p style="margin:4px 0 0;font-size:12px;line-height:16px;color:#737373;">5 transaksi terakhir masuk ke Reloo</p>
            </div>

            <a
                href="{{ $ordersIndexUrl }}"
                class="reloo-btn-ghost"
                style="height:36px;padding:0 12px;gap:6px;"
            >
                <span>Semua pesanan</span>
                <x-unslop-icon name="arrow_right" size="15" style="color:#737373;" />
            </a>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;text-align:left;border-collapse:collapse;">
                <thead>
                    <tr style="background-color:#F4F4F5;border-bottom:1px solid #E5E5E7;font-size:12px;line-height:16px;color:#737373;">
                        <th style="padding:12px 24px;font-weight:500;">Invoice</th>
                        <th style="padding:12px 24px;font-weight:500;">Pelanggan</th>
                        <th style="padding:12px 24px;font-weight:500;">Total</th>
                        <th style="padding:12px 24px;font-weight:500;">Status pesanan</th>
                        <th style="padding:12px 24px;font-weight:500;">Pembayaran</th>
                        <th style="padding:12px 24px;font-weight:500;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr class="reloo-recent-row" style="border-top:1px solid #E5E5E7;">
                            <td class="reloo-mono" style="padding:16px 24px;font-size:12px;line-height:16px;font-weight:500;color:#171717;white-space:nowrap;vertical-align:middle;">
                                {{ $order->order_number }}
                            </td>
                            <td style="padding:16px 24px;vertical-align:middle;">
                                <span style="display:block;font-size:13px;line-height:20px;font-weight:500;color:#171717;">
                                    {{ $order->user?->name ?? '-' }}
                                </span>
                                <span class="reloo-mono" style="display:block;font-size:11px;line-height:16px;color:#737373;">
                                    {{ $order->user?->email ?? '' }}
                                </span>
                            </td>
                            <td class="reloo-mono" style="padding:16px 24px;font-size:12px;line-height:16px;font-weight:500;color:#171717;white-space:nowrap;vertical-align:middle;">
                                {{ $order->formattedTotal() }}
                            </td>
                            <td style="padding:16px 24px;white-space:nowrap;vertical-align:middle;">
                                <x-status-dot :meta="$order->status->statusMeta()" />
                            </td>
                            <td style="padding:16px 24px;white-space:nowrap;vertical-align:middle;">
                                @if($order->payment)
                                    <x-status-dot :meta="$order->payment->status->statusMeta()" />
                                @else
                                    <span style="font-size:12px;line-height:16px;color:#737373;">-</span>
                                @endif
                            </td>
                            <td style="padding:16px 24px;text-align:right;white-space:nowrap;vertical-align:middle;">
                                <a
                                    href="{{ \App\Filament\Resources\Orders\OrderResource::getUrl('view', ['record' => $order]) }}"
                                    class="reloo-btn-secondary"
                                    style="height:32px;padding:0 12px;font-size:12px;line-height:16px;"
                                >
                                    Rincian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:48px 24px;text-align:center;font-size:13px;line-height:20px;color:#737373;">
                                Belum ada transaksi pesanan masuk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-filament-widgets::widget>
