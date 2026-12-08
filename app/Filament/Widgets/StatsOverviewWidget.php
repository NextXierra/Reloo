<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Carbon\CarbonImmutable;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    /** @var int|array<string, ?int>|null */
    protected int|array|null $columns = [
        'default' => 1,
        'sm' => 2,
        'xl' => 4,
    ];

    private const FULL_MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    protected function getStats(): array
    {
        $now = CarbonImmutable::now();
        $currentMonthStart = $now->startOfMonth();
        $prevMonthStart = $now->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $prevMonthStart->endOfMonth();
        $prevMonthName = self::FULL_MONTHS[$prevMonthStart->month];

        $revenueStatuses = [
            OrderStatus::Paid,
            OrderStatus::Processing,
            OrderStatus::Shipped,
            OrderStatus::Completed,
        ];

        $totalOmset = (int) Order::query()
            ->whereIn('status', $revenueStatuses)
            ->sum('total_amount');

        $currentSales = (int) Order::query()
            ->whereIn('status', $revenueStatuses)
            ->where('created_at', '>=', $currentMonthStart)
            ->sum('total_amount');

        $prevSales = (int) Order::query()
            ->whereIn('status', $revenueStatuses)
            ->whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])
            ->sum('total_amount');

        if ($prevSales > 0) {
            $pctChange = (int) round((($currentSales - $prevSales) / $prevSales) * 100);
            $salesDeltaLabel = ($pctChange >= 0 ? '+' : '')."{$pctChange}% vs {$prevMonthName}";
            $salesDeltaColor = $currentSales >= $prevSales ? 'success' : 'gray';
        } elseif ($currentSales > 0) {
            $salesDeltaLabel = "Baru bulan ini vs {$prevMonthName}";
            $salesDeltaColor = 'success';
        } else {
            $salesDeltaLabel = 'Belum ada omset bulan ini';
            $salesDeltaColor = 'gray';
        }

        $totalOrders = Order::query()->count();
        $currentMonthOrders = Order::query()->where('created_at', '>=', $currentMonthStart)->count();
        $prevMonthOrders = Order::query()->whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->count();

        if ($prevMonthOrders > 0) {
            $orderDiff = $currentMonthOrders - $prevMonthOrders;
            $ordersDeltaLabel = match (true) {
                $orderDiff > 0 => "+{$orderDiff} pesanan vs {$prevMonthName}",
                $orderDiff < 0 => "{$orderDiff} pesanan vs {$prevMonthName}",
                default => "Sama dengan {$prevMonthName}",
            };
            $ordersDeltaColor = $orderDiff >= 0 ? 'success' : 'gray';
        } elseif ($currentMonthOrders > 0) {
            $ordersDeltaLabel = "+{$currentMonthOrders} pesanan bulan ini";
            $ordersDeltaColor = 'success';
        } else {
            $ordersDeltaLabel = 'Belum ada pesanan bulan ini';
            $ordersDeltaColor = 'gray';
        }

        $pendingOrders = Order::query()->where('status', OrderStatus::PendingPayment)->count();
        $currentPending = Order::query()
            ->where('status', OrderStatus::PendingPayment)
            ->where('created_at', '>=', $currentMonthStart)
            ->count();
        $prevPending = Order::query()
            ->where('status', OrderStatus::PendingPayment)
            ->whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])
            ->count();

        if ($prevPending > 0) {
            $pendingDiff = $prevPending - $currentPending;
            $pendingDeltaLabel = match (true) {
                $pendingDiff > 0 => "{$pendingDiff} lebih sedikit vs bulan lalu",
                $pendingDiff < 0 => abs($pendingDiff).' lebih banyak vs bulan lalu',
                default => 'Sama dengan bulan lalu',
            };
        } elseif ($pendingOrders > 0) {
            $pendingDeltaLabel = "{$pendingOrders} menunggu pembayaran";
        } else {
            $pendingDeltaLabel = 'Semua transaksi terbayar';
        }

        $activeProducts = Product::query()->where('is_active', true)->count();
        $categoriesCount = Category::query()->count();
        $lowStockCount = Product::query()->where('stock', '<=', 1)->count();
        $productMeta = $lowStockCount > 0
            ? "{$categoriesCount} kategori · {$lowStockCount} stok menipis"
            : "{$categoriesCount} kategori aktif";

        return [
            Stat::make('Total omset', 'Rp '.number_format($totalOmset, 0, ',', '.'))
                ->description($salesDeltaLabel)
                ->color($salesDeltaColor),

            Stat::make('Total pesanan', number_format($totalOrders, 0, ',', '.'))
                ->description($ordersDeltaLabel)
                ->color($ordersDeltaColor),

            Stat::make('Menunggu pembayaran', number_format($pendingOrders, 0, ',', '.'))
                ->description($pendingDeltaLabel)
                ->color('gray')
                ->url(OrderResource::getUrl('index')),

            Stat::make('Produk aktif', number_format($activeProducts, 0, ',', '.'))
                ->description($productMeta)
                ->color($lowStockCount > 0 ? 'warning' : 'gray')
                ->url(ProductResource::getUrl('index')),
        ];
    }
}
