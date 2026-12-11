<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use Carbon\CarbonImmutable;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class MonthlyRevenueChart extends Widget
{
    protected static ?int $sort = 2;

    protected string $view = 'filament.widgets.monthly-revenue-chart';

    /** @var int|string|array<string, ?int> */
    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 8,
    ];

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $now = CarbonImmutable::now();
        $sixMonthStart = $now->startOfMonth()->subMonthsNoOverflow(5);

        $driver = DB::getDriverName();
        $monthExpr = match ($driver) {
            'pgsql' => "TO_CHAR(created_at, 'YYYY-MM')",
            'sqlite' => "strftime('%Y-%m', created_at)",
            default => "DATE_FORMAT(created_at, '%Y-%m')",
        };

        $groupedTotals = DB::table('orders')
            ->whereIn('status', [
                OrderStatus::Paid->value,
                OrderStatus::Processing->value,
                OrderStatus::Shipped->value,
                OrderStatus::Completed->value,
            ])
            ->where('created_at', '>=', $sixMonthStart)
            ->groupByRaw($monthExpr)
            ->selectRaw("{$monthExpr} as month_key, COALESCE(SUM(total_amount), 0) as total")
            ->pluck('total', 'month_key');

        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $slotDate = $now->startOfMonth()->subMonthsNoOverflow($i);
            $key = $slotDate->format('Y-m');
            $monthTotal = (int) ($groupedTotals[$key] ?? 0);
            $localized = $slotDate->locale('id');

            $monthlyRevenue[] = [
                'key' => $key,
                'label' => $localized->translatedFormat('M'),
                'full_label' => $localized->translatedFormat('F Y'),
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

        $currentMonthName = $now->locale('id')->translatedFormat('F');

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
