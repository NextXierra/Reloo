<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        $revenueStatuses = [
            OrderStatus::Paid,
            OrderStatus::Processing,
            OrderStatus::Shipped,
            OrderStatus::Completed,
        ];

        $totalOmset = (int) Order::query()
            ->whereIn('status', $revenueStatuses)
            ->sum('total_amount');

        $totalOrders = Order::query()->count();
        $activeProducts = Product::query()->where('is_active', true)->count();
        $lowStockCount = Product::query()->where('stock', '<=', 1)->count();

        return [
            Stat::make('Total Omset', 'Rp '.number_format($totalOmset, 0, ',', '.'))
                ->description('Pesanan terbayar hingga selesai')
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('primary'),

            Stat::make('Total Pesanan', number_format($totalOrders, 0, ',', '.'))
                ->description('Semua status pesanan')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('gray'),

            Stat::make('Produk Aktif', number_format($activeProducts, 0, ',', '.'))
                ->description('Siap tayang di katalog')
                ->icon(Heroicon::OutlinedShoppingBag)
                ->color('success'),

            Stat::make('Stok Menipis', number_format($lowStockCount, 0, ',', '.'))
                ->description('Produk dengan stok <= 1 unit')
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->color($lowStockCount > 0 ? 'danger' : 'success'),
        ];
    }
}
