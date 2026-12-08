<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;

class MonthlyRevenueChart extends Widget
{
    protected static ?int $sort = 2;

    protected string $view = 'filament.widgets.monthly-revenue-chart';

    /** @var int|string|array<string, ?int> */
    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 8,
    ];

    private const SHORT_MONTHS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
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

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $now = CarbonImmutable::now();
        $sixMonthStart = $now->startOfMonth()->subMonthsNoOverflow(5);

        $paidOrders = Order::query()
            ->whereIn('status', [
                OrderStatus::Paid,
                OrderStatus::Processing,
                OrderStatus::Shipped,
                OrderStatus::Completed,
            ])
            ->where('created_at', '>=', $sixMonthStart)
            ->get(['total_amount', 'created_at']);

        $groupedTotals = $paidOrders
            ->groupBy(fn (Order $order): string => $order->created_at->format('Y-m'))
            ->map(fn ($group): int => (int) $group->sum('total_amount'));

        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $slotDate = $now->startOfMonth()->subMonthsNoOverflow($i);
            $key = $slotDate->format('Y-m');
            $monthTotal = (int) ($groupedTotals[$key] ?? 0);

            $monthlyRevenue[] = [
                'key' => $key,
                'label' => self::SHORT_MONTHS[$slotDate->month],
                'full_label' => self::FULL_MONTHS[$slotDate->month].' '.$slotDate->year,
                'total' => $monthTotal,
                'formatted_short' => self::formatShortRupiah($monthTotal),
                'is_current' => $i === 0,
                'pct' => 0.0,
            ];
        }

        $maxMonthTotal = max(array_column($monthlyRevenue, 'total') ?: [0]);
        $scaleMax = 0.0;
        if ($maxMonthTotal > 0) {
            $rawStep = $maxMonthTotal / 4;
            $magnitude = pow(10, floor(log10($rawStep)));
            $ratio = $rawStep / $magnitude;
            $niceMultiplier = match (true) {
                $ratio <= 1.0 => 1.0,
                $ratio <= 1.5 => 1.5,
                $ratio <= 2.0 => 2.0,
                $ratio <= 2.5 => 2.5,
                $ratio <= 5.0 => 5.0,
                default => 10.0,
            };
            $scaleMax = $niceMultiplier * $magnitude * 4;

            foreach ($monthlyRevenue as &$slot) {
                $slot['pct'] = min(100.0, round(($slot['total'] / $scaleMax) * 100, 1));
            }
            unset($slot);
        }

        $yTicks = $scaleMax > 0
            ? [
                self::formatAxisTick($scaleMax),
                self::formatAxisTick($scaleMax * 0.75),
                self::formatAxisTick($scaleMax * 0.5),
                self::formatAxisTick($scaleMax * 0.25),
                '0',
            ]
            : ['10 jt', '7,5 jt', '5 jt', '2,5 jt', '0'];

        $currentMonthName = self::FULL_MONTHS[$now->month];

        return [
            'monthlyRevenue' => $monthlyRevenue,
            'yTicks' => $yTicks,
            'rangeLabel' => $monthlyRevenue[0]['label'].' – '.$currentMonthName.' '.$now->year.' · transaksi lunas',
            'currentMonthName' => $currentMonthName,
        ];
    }

    private static function formatShortRupiah(int $amount): string
    {
        if ($amount <= 0) {
            return 'Rp 0';
        }
        if ($amount >= 1_000_000) {
            return 'Rp '.number_format($amount / 1_000_000, 2, ',', '.').' jt';
        }
        if ($amount >= 1_000) {
            return 'Rp '.number_format($amount / 1_000, 0, ',', '.').' rb';
        }

        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    private static function formatAxisTick(float $amount): string
    {
        if ($amount <= 0) {
            return '0';
        }
        if ($amount >= 1_000_000) {
            $millions = $amount / 1_000_000;
            $formatted = fmod($millions, 1.0) === 0.0
                ? number_format($millions, 0, ',', '.')
                : rtrim(rtrim(number_format($millions, 2, ',', '.'), '0'), ',');

            return $formatted.' jt';
        }
        if ($amount >= 1_000) {
            return number_format($amount / 1_000, 0, ',', '.').' rb';
        }

        return number_format($amount, 0, ',', '.');
    }
}
