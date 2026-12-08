<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Widgets\Widget;

class RecentOrdersWidget extends Widget
{
    protected static ?int $sort = 4;

    protected string $view = 'filament.widgets.recent-orders-widget';

    /** @var int|string|array<string, ?int> */
    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 12,
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'recentOrders' => Order::query()
                ->with(['user', 'payment', 'shipment'])
                ->latest()
                ->take(5)
                ->get(),
            'ordersIndexUrl' => OrderResource::getUrl('index'),
        ];
    }
}
