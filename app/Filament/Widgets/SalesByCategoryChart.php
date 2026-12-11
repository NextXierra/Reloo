<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Category;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class SalesByCategoryChart extends Widget
{
    protected static ?int $sort = 3;

    protected string $view = 'filament.widgets.sales-by-category-chart';

    /** @var int|string|array<string, ?int> */
    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 4,
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $now = CarbonImmutable::now();
        $monthStart = $now->startOfMonth();

        $salesByCategoryId = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereIn('orders.status', [
                OrderStatus::Paid->value,
                OrderStatus::Processing->value,
                OrderStatus::Shipped->value,
                OrderStatus::Completed->value,
            ])
            ->where('orders.created_at', '>=', $monthStart)
            ->groupBy('products.category_id')
            ->selectRaw('products.category_id, COALESCE(SUM(order_items.subtotal), 0) as total')
            ->pluck('total', 'products.category_id');

        $rawCategories = Category::query()
            ->orderBy('id')
            ->get(['id', 'name'])
            ->map(function (Category $category) use ($salesByCategoryId): array {
                $total = (int) ($salesByCategoryId[$category->id] ?? 0);

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'total' => $total,
                    'formatted_total' => 'Rp '.number_format($total, 0, ',', '.'),
                    'pct' => 0.0,
                ];
            })
            ->sort(function (array $a, array $b): int {
                if ($a['total'] === $b['total']) {
                    return $a['id'] <=> $b['id'];
                }

                return $b['total'] <=> $a['total'];
            })
            ->values();

        $topTotal = (int) ($rawCategories->first()['total'] ?? 0);

        $categorySales = $rawCategories->map(function (array $entry) use ($topTotal): array {
            $entry['pct'] = $topTotal > 0 ? round(($entry['total'] / $topTotal) * 100, 1) : 0.0;

            return $entry;
        });

        return [
            'categorySales' => $categorySales,
            'currentMonthLabel' => $now->locale('id')->translatedFormat('F Y'),
        ];
    }
}
