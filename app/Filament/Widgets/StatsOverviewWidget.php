<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;

class StatsOverviewWidget extends Widget
{
    protected static ?int $sort = 1;

    protected string $view = 'filament.widgets.stats-overview-widget';

    protected int|string|array $columnSpan = 'full';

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

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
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
            $salesDeltaPositive = $currentSales >= $prevSales;
        } elseif ($currentSales > 0) {
            $salesDeltaLabel = "Baru bulan ini vs {$prevMonthName}";
            $salesDeltaPositive = true;
        } else {
            $salesDeltaLabel = 'Belum ada omset bulan ini';
            $salesDeltaPositive = false;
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
            $ordersDeltaPositive = $orderDiff >= 0;
        } elseif ($currentMonthOrders > 0) {
            $ordersDeltaLabel = "+{$currentMonthOrders} pesanan bulan ini";
            $ordersDeltaPositive = true;
        } else {
            $ordersDeltaLabel = 'Belum ada pesanan bulan ini';
            $ordersDeltaPositive = false;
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
            'cards' => [
                [
                    'label' => 'Total omset',
                    'value' => 'Rp '.number_format($totalOmset, 0, ',', '.'),
                    'delta' => $salesDeltaLabel,
                    'positive' => $salesDeltaPositive,
                    'tnum_delta' => false,
                    'url' => null,
                ],
                [
                    'label' => 'Total pesanan',
                    'value' => number_format($totalOrders, 0, ',', '.'),
                    'delta' => $ordersDeltaLabel,
                    'positive' => $ordersDeltaPositive,
                    'tnum_delta' => false,
                    'url' => null,
                ],
                [
                    'label' => 'Menunggu pembayaran',
                    'value' => number_format($pendingOrders, 0, ',', '.'),
                    'delta' => $pendingDeltaLabel,
                    'positive' => false,
                    'tnum_delta' => false,
                    'url' => OrderResource::getUrl('index'),
                ],
                [
                    'label' => 'Produk aktif',
                    'value' => number_format($activeProducts, 0, ',', '.'),
                    'delta' => $productMeta,
                    'positive' => false,
                    'tnum_delta' => true,
                    'url' => ProductResource::getUrl('index'),
                ],
            ],
        ];
    }
}
