<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Products\ProductResource;
use App\Models\Category;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class StatsOverviewWidget extends Widget
{
    protected static ?int $sort = 1;

    protected string $view = 'filament.widgets.stats-overview-widget';

    protected int|string|array $columnSpan = 'full';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $now = CarbonImmutable::now();
        $currentMonthStart = $now->startOfMonth();
        $prevMonthStart = $now->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $prevMonthStart->endOfMonth();
        $prevMonthName = $prevMonthStart->locale('id')->translatedFormat('F');

        $revenueValues = [
            OrderStatus::Paid->value,
            OrderStatus::Processing->value,
            OrderStatus::Shipped->value,
            OrderStatus::Completed->value,
        ];
        $placeholders = implode(', ', array_fill(0, count($revenueValues), '?'));

        $orderStats = DB::table('orders')->selectRaw(
            "COALESCE(SUM(CASE WHEN status IN ({$placeholders}) THEN total_amount ELSE 0 END), 0) as total_omset,
            COALESCE(SUM(CASE WHEN status IN ({$placeholders}) AND created_at >= ? THEN total_amount ELSE 0 END), 0) as current_sales,
            COALESCE(SUM(CASE WHEN status IN ({$placeholders}) AND created_at BETWEEN ? AND ? THEN total_amount ELSE 0 END), 0) as prev_sales,
            COUNT(*) as total_orders,
            SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as current_month_orders,
            SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as prev_month_orders,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as pending_orders,
            SUM(CASE WHEN status = ? AND created_at >= ? THEN 1 ELSE 0 END) as current_pending,
            SUM(CASE WHEN status = ? AND created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as prev_pending",
            [
                ...$revenueValues,
                ...$revenueValues,
                $currentMonthStart->toDateTimeString(),
                ...$revenueValues,
                $prevMonthStart->toDateTimeString(),
                $prevMonthEnd->toDateTimeString(),
                $currentMonthStart->toDateTimeString(),
                $prevMonthStart->toDateTimeString(),
                $prevMonthEnd->toDateTimeString(),
                OrderStatus::PendingPayment->value,
                OrderStatus::PendingPayment->value,
                $currentMonthStart->toDateTimeString(),
                OrderStatus::PendingPayment->value,
                $prevMonthStart->toDateTimeString(),
                $prevMonthEnd->toDateTimeString(),
            ]
        )->first();

        $totalOmset = (int) ($orderStats->total_omset ?? 0);
        $currentSales = (int) ($orderStats->current_sales ?? 0);
        $prevSales = (int) ($orderStats->prev_sales ?? 0);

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

        $totalOrders = (int) ($orderStats->total_orders ?? 0);
        $currentMonthOrders = (int) ($orderStats->current_month_orders ?? 0);
        $prevMonthOrders = (int) ($orderStats->prev_month_orders ?? 0);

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

        $pendingOrders = (int) ($orderStats->pending_orders ?? 0);
        $currentPending = (int) ($orderStats->current_pending ?? 0);
        $prevPending = (int) ($orderStats->prev_pending ?? 0);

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

        $productStats = DB::table('products')->selectRaw(
            'SUM(CASE WHEN is_active THEN 1 ELSE 0 END) as active_products,
            SUM(CASE WHEN stock <= 1 THEN 1 ELSE 0 END) as low_stock_count'
        )->first();

        $activeProducts = (int) ($productStats->active_products ?? 0);
        $categoriesCount = Category::query()->count();
        $lowStockCount = (int) ($productStats->low_stock_count ?? 0);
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
