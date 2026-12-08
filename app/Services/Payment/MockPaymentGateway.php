<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGateway;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\CheckoutService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MockPaymentGateway implements PaymentGateway
{
    public function supportedMethods(): array
    {
        return [
            'mock_qris' => 'Mock QRIS (Instant)',
            'mock_bank_transfer' => 'Mock Bank Transfer',
        ];
    }

    public function initiatePayment(Order $order, string $method): OrderPayment
    {
        $resolvedMethod = array_key_exists($method, $this->supportedMethods())
            ? $method
            : 'mock_qris';

        return OrderPayment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'gateway' => 'mock',
                'payment_method' => $resolvedMethod,
                'transaction_id' => 'MOCK-PAY-'.strtoupper(Str::random(8)),
                'status' => PaymentStatus::Pending,
                'amount' => $order->total_amount,
                'expires_at' => now()->addHours(24),
                'payload' => [
                    'qr_string' => '00020101021226620014ID.RELOO.MOCK5204599953033605802ID5905RELOO6007JAKARTA6304'.strtoupper(Str::random(4)),
                    'bank_accounts' => [
                        ['bank' => 'BCA', 'account' => '5200-8812-34', 'name' => 'PT Reloo Marketplace Indonesia'],
                        ['bank' => 'Mandiri', 'account' => '1310-0045-8821-0', 'name' => 'PT Reloo Marketplace Indonesia'],
                    ],
                ],
            ]
        );
    }

    public function simulateSuccess(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $payment = $lockedOrder->payment ?? $this->initiatePayment($lockedOrder, 'mock_qris');
            $payment->update([
                'status' => PaymentStatus::Paid,
                'paid_at' => now(),
            ]);

            $lockedOrder->update([
                'status' => OrderStatus::Processing,
            ]);

            return $lockedOrder->fresh(['items', 'payment', 'shipment']);
        });
    }

    public function simulateFailure(Order $order, PaymentStatus $reason = PaymentStatus::Expired): Order
    {
        return app(CheckoutService::class)->cancelAndRestock(
            $order,
            'Pembayaran '.strtolower($reason->getLabel()),
            $reason
        );
    }

    public function submitTransferProof(Order $order, UploadedFile $file): Order
    {
        $payment = $order->payment ?? $this->initiatePayment($order, 'mock_bank_transfer');
        $payment->addMedia($file)->toMediaCollection('proof');

        return DB::transaction(function () use ($order, $payment): Order {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $payment->update([
                'status' => PaymentStatus::WaitingVerification,
            ]);

            if ($lockedOrder->status === OrderStatus::PendingPayment) {
                $lockedOrder->update([
                    'status' => OrderStatus::Paid,
                ]);
            }

            return $lockedOrder->fresh(['items', 'payment', 'shipment']);
        });
    }

    public function verifyManualPayment(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->payment) {
                $lockedOrder->payment->update([
                    'status' => PaymentStatus::Paid,
                    'paid_at' => now(),
                ]);
            }

            $lockedOrder->update([
                'status' => OrderStatus::Processing,
            ]);

            return $lockedOrder->fresh(['items', 'payment', 'shipment']);
        });
    }
}
