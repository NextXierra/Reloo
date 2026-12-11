<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('orders:expire-unpaid', function (CheckoutService $checkoutService): void {
    $expiredCount = 0;

    Order::query()
        ->where('status', OrderStatus::PendingPayment)
        ->whereHas('payment', function ($query): void {
            $query->where('status', PaymentStatus::Pending)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now());
        })
        ->orderBy('id')
        ->chunkById(50, function ($orders) use ($checkoutService, &$expiredCount): void {
            foreach ($orders as $order) {
                $checkoutService->cancelAndRestock(
                    $order,
                    'Batas waktu pembayaran telah berakhir',
                    PaymentStatus::Expired
                );
                $expiredCount++;
            }
        });

    $this->info("Expired {$expiredCount} unpaid order(s).");
})->purpose('Cancel unpaid orders past their payment expiration timestamp and restock items');

Schedule::command('orders:expire-unpaid')->everyFiveMinutes();
