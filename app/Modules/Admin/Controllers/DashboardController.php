<?php

namespace App\Modules\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Catalog\Models\Category;
use App\Modules\Catalog\Models\Product;
use App\Modules\Order\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const PAID_STATUSES = ['paid', 'processing', 'shipped', 'completed'];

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

    public function index(): View
    {
        $now = Carbon::now();
        $currentMonthStart = $now->copy()->startOfMonth();
        $prevMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $prevMonthStart->copy()->endOfMonth();
        $sixMonthStart = $now->copy()->subMonthsNoOverflow(5)->startOfMonth();

        $totalSales = (float) Order::whereIn('status', self::PAID_STATUSES)->sum('grand_total');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending_payment')->count();
        $totalProducts = Product::where('is_active', true)->count();
        $totalUsers = User::count();
        $activeCategoriesCount = Category::where('is_active', true)->count();

        // 6-month revenue series (SQLite & MySQL compatible via Carbon + Collection grouping)
        $paidOrders = Order::whereIn('status', self::PAID_STATUSES)
            ->where('created_at', '>=', $sixMonthStart)
            ->get(['id', 'grand_total', 'created_at']);

        $groupedTotals = $paidOrders
            ->groupBy(fn (Order $order) => $order->created_at->format('Y-m'))
            ->map(fn ($group) => (float) $group->sum('grand_total'));

        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $slotDate = $now->copy()->startOfMonth()->subMonthsNoOverflow($i);
            $key = $slotDate->format('Y-m');
            $monthTotal = (float) ($groupedTotals[$key] ?? 0.0);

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

        $maxMonthTotal = max(array_column($monthlyRevenue, 'total') ?: [0.0]);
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
            $step = $niceMultiplier * $magnitude;
            $scaleMax = $step * 4;

            foreach ($monthlyRevenue as &$monthSlot) {
                $monthSlot['pct'] = min(100.0, round(($monthSlot['total'] / $scaleMax) * 100, 1));
            }
            unset($monthSlot);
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
        $prevMonthName = self::FULL_MONTHS[$prevMonthStart->month];

        $chartMeta = [
            'range_label' => $monthlyRevenue[0]['label'].' – '.$currentMonthName.' '.$now->year.' · transaksi lunas',
            'current_month_name' => $currentMonthName,
            'prev_month_label' => 'Bulan lalu',
            'scale_max' => $scaleMax,
            'y_ticks' => $yTicks,
        ];

        // KPI delta computations with zero-division guards
        $currentSales = (float) ($groupedTotals[$now->format('Y-m')] ?? 0.0);
        $prevSales = (float) ($groupedTotals[$prevMonthStart->format('Y-m')] ?? 0.0);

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

        $currentMonthOrders = Order::where('created_at', '>=', $currentMonthStart)->count();
        $prevMonthOrders = Order::whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])->count();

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

        $currentMonthPending = Order::where('status', 'pending_payment')
            ->where('created_at', '>=', $currentMonthStart)
            ->count();
        $prevMonthPending = Order::where('status', 'pending_payment')
            ->whereBetween('created_at', [$prevMonthStart, $prevMonthEnd])
            ->count();

        if ($prevMonthPending > 0) {
            $pendingDiff = $prevMonthPending - $currentMonthPending;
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

        // Ranked category sales breakdown (ANSI SQL JOIN/GROUP BY)
        $salesByCategoryId = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->whereIn('orders.status', self::PAID_STATUSES)
            ->groupBy('products.category_id')
            ->selectRaw('products.category_id, COALESCE(SUM(order_items.subtotal), 0) as total')
            ->pluck('total', 'products.category_id');

        $rawCategories = Category::where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'name', 'slug'])
            ->map(function (Category $category) use ($salesByCategoryId) {
                $total = (float) ($salesByCategoryId[$category->id] ?? 0.0);

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'total' => $total,
                    'formatted_total' => 'Rp '.number_format($total, 0, ',', '.'),
                    'pct' => 0.0,
                ];
            })
            ->sort(function (array $a, array $b) {
                if ($a['total'] === $b['total']) {
                    return $a['id'] <=> $b['id'];
                }

                return $b['total'] <=> $a['total'];
            })
            ->values();

        $topCategoryTotal = (float) ($rawCategories->first()['total'] ?? 0.0);
        $categorySales = $rawCategories->map(function (array $entry) use ($topCategoryTotal) {
            $entry['pct'] = $topCategoryTotal > 0
                ? round(($entry['total'] / $topCategoryTotal) * 100, 1)
                : 0.0;
            unset($entry['id']);

            return $entry;
        });

        $stats = [
            'total_sales' => $totalSales,
            'formatted_total_sales' => 'Rp '.number_format($totalSales, 0, ',', '.'),
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'total_products' => $totalProducts,
            'total_users' => $totalUsers,
            'active_categories_count' => $activeCategoriesCount,
            'current_month_label' => $currentMonthName.' '.$now->year,
            'sales_delta_label' => $salesDeltaLabel,
            'sales_delta_positive' => $salesDeltaPositive,
            'orders_delta_label' => $ordersDeltaLabel,
            'orders_delta_positive' => $ordersDeltaPositive,
            'pending_delta_label' => $pendingDeltaLabel,
        ];

        $recentOrders = Order::with(['user', 'payment', 'shipment', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin::dashboard', compact(
            'stats',
            'recentOrders',
            'monthlyRevenue',
            'categorySales',
            'chartMeta'
        ));
    }

    private static function formatShortRupiah(float $amount): string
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
