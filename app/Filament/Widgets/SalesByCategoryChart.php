<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;

class SalesByCategoryChart extends ChartWidget
{
    protected ?string $heading = 'Penjualan per Kategori';

    protected ?string $description = 'Kontribusi omset per kategori produk';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $revenueStatuses = [
            OrderStatus::Paid->value,
            OrderStatus::Processing->value,
            OrderStatus::Shipped->value,
            OrderStatus::Completed->value,
        ];

        $rows = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->whereIn('orders.status', $revenueStatuses)
            ->selectRaw("COALESCE(categories.name, 'Lainnya') as category_name, SUM(order_items.subtotal) as total_sales")
            ->groupBy('category_name')
            ->orderByDesc('total_sales')
            ->get();

        $palette = ['#5B21E6', '#16A34A', '#B45309', '#525252', '#0284C7', '#737373'];

        return [
            'datasets' => [
                [
                    'label' => 'Penjualan (Rp)',
                    'data' => $rows->pluck('total_sales')->map(fn ($v): int => (int) $v)->all(),
                    'backgroundColor' => array_slice($palette, 0, max(1, $rows->count())),
                ],
            ],
            'labels' => $rows->pluck('category_name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
