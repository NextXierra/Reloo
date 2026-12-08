<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Filament\Widgets\ChartWidget;

class MonthlyRevenueChart extends ChartWidget
{
    protected ?string $heading = 'Omset Bulanan';

    protected ?string $description = 'Pendapatan 6 bulan terakhir (IDR)';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $revenueStatuses = [
            OrderStatus::Paid,
            OrderStatus::Processing,
            OrderStatus::Shipped,
            OrderStatus::Completed,
        ];

        $startMonth = CarbonImmutable::now()->startOfMonth()->subMonths(5);

        $orders = Order::query()
            ->whereIn('status', $revenueStatuses)
            ->where('created_at', '>=', $startMonth)
            ->get(['total_amount', 'created_at']);

        $totalsByMonth = $orders
            ->groupBy(fn (Order $order): string => $order->created_at->format('Y-m'))
            ->map(fn ($group): int => (int) $group->sum('total_amount'));

        $labels = [];
        $data = [];
        $colors = [];
        $currentMonthKey = CarbonImmutable::now()->format('Y-m');

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->addMonths($i);
            $key = $month->format('Y-m');

            $labels[] = $month->locale('id')->translatedFormat('M Y');
            $data[] = $totalsByMonth->get($key, 0);
            $colors[] = $key === $currentMonthKey ? '#5B21E6' : '#E4E4E7';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Omset (Rp)',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
