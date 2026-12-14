<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGateway;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShippingStatus;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Services\CheckoutService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class MockPaymentGateway implements PaymentGateway
{
    public function supportedMethods(): array
    {
        return [
            'qris' => 'QRIS',
            'va_bca' => 'BCA Virtual Account',
            'va_briva' => 'BRI Virtual Account (BRIVA)',
            'va_mandiri' => 'Mandiri Virtual Account',
            'va_bni' => 'BNI Virtual Account',
        ];
    }

    public function initiatePayment(Order $order, string $method): OrderPayment
    {
        $resolvedMethod = $this->resolveMethod($method);
        $expiresAt = $resolvedMethod === 'qris' ? now()->addHour() : now()->addHours(24);

        return OrderPayment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'gateway' => 'reloo_pay',
                'payment_method' => $resolvedMethod,
                'transaction_id' => 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'status' => PaymentStatus::Pending,
                'amount' => $order->total_amount,
                'expires_at' => $expiresAt,
                'payload' => $this->buildPayload($resolvedMethod),
            ]
        );
    }

    public function simulateSuccess(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedOrder->status, [OrderStatus::Cancelled, OrderStatus::Completed], true)) {
                throw new RuntimeException('Pesanan yang dibatalkan atau selesai tidak dapat ditandai lunas');
            }

            $payment = $lockedOrder->payment ?? $this->initiatePayment($lockedOrder, 'qris');
            if ($payment->status !== PaymentStatus::Paid) {
                $payment->update([
                    'status' => PaymentStatus::Paid,
                    'paid_at' => $payment->paid_at ?? now(),
                ]);
            }

            if (in_array($lockedOrder->status, [OrderStatus::PendingPayment, OrderStatus::Paid], true)) {
                $lockedOrder->update([
                    'status' => OrderStatus::Processing,
                ]);
            }

            $this->movePendingShipmentToPacking($lockedOrder);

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
        $updatedOrder = DB::transaction(function () use ($order): array {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== OrderStatus::PendingPayment) {
                throw new RuntimeException('Bukti transfer hanya dapat diunggah untuk pesanan yang menunggu pembayaran');
            }

            $payment = $lockedOrder->payment ?? $this->initiatePayment($lockedOrder, 'mock_bank_transfer');
            if (in_array($payment->status, [PaymentStatus::Paid, PaymentStatus::Expired, PaymentStatus::Failed], true)) {
                throw new RuntimeException('Status pembayaran pesanan ini sudah ditutup');
            }

            $payment->update([
                'status' => PaymentStatus::WaitingVerification,
            ]);

            $lockedOrder->update([
                'status' => OrderStatus::Processing,
            ]);

            return [$lockedOrder, $payment];
        });

        [$lockedOrder, $payment] = $updatedOrder;
        $payment->addMedia($file)->toMediaCollection('proof');

        return $lockedOrder->fresh(['items', 'payment', 'shipment']);
    }

    public function verifyManualPayment(Order $order): Order
    {
        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedOrder->status, [OrderStatus::Cancelled, OrderStatus::Completed], true)) {
                throw new RuntimeException('Pesanan yang dibatalkan atau selesai tidak dapat diverifikasi');
            }

            if ($lockedOrder->payment?->status !== PaymentStatus::WaitingVerification) {
                throw new RuntimeException('Pembayaran tidak berada pada status menunggu verifikasi');
            }

            $lockedOrder->payment->update([
                'status' => PaymentStatus::Paid,
                'paid_at' => $lockedOrder->payment->paid_at ?? now(),
            ]);

            $lockedOrder->update([
                'status' => OrderStatus::Processing,
            ]);

            $this->movePendingShipmentToPacking($lockedOrder);

            return $lockedOrder->fresh(['items', 'payment', 'shipment']);
        });
    }

    private function resolveMethod(string $method): string
    {
        if ($method === 'mock_qris') {
            return 'qris';
        }

        if ($method === 'mock_bank_transfer') {
            return 'mock_bank_transfer';
        }

        return array_key_exists($method, $this->supportedMethods())
            ? $method
            : 'qris';
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPayload(string $method): array
    {
        if ($method === 'qris') {
            return [
                'type' => 'qris',
                'merchant_name' => 'PT Reloo Marketplace Indonesia',
                'nmid' => 'ID1026384719204',
                'qr_string' => '00020101021226620014ID.CO.RELOO.WWW01189360050300000898245204599953033605802ID5922RELOO MARKETPLACE IDN6007JAKARTA61051219062070703A016304'.strtoupper(Str::random(4)),
            ];
        }

        if (str_starts_with($method, 'va_')) {
            [$bankCode, $bankName, $prefix] = match ($method) {
                'va_bca' => ['BCA', 'BCA Virtual Account', '39010'],
                'va_briva' => ['BRI', 'BRI Virtual Account (BRIVA)', '77777'],
                'va_mandiri' => ['MANDIRI', 'Mandiri Virtual Account', '88808'],
                'va_bni' => ['BNI', 'BNI Virtual Account', '82770'],
                default => ['VA', 'Virtual Account', '90001'],
            };

            $suffix = str_pad((string) random_int(10000000000, 99999999999), 11, '0', STR_PAD_LEFT);

            return [
                'type' => 'va',
                'bank_code' => $bankCode,
                'bank_name' => $bankName,
                'va_number' => $prefix.$suffix,
                'account_name' => 'PT Reloo Marketplace Indonesia',
            ];
        }

        return [
            'type' => 'manual',
            'bank_accounts' => [
                ['bank' => 'BCA', 'account' => '5200-8812-34', 'name' => 'PT Reloo Marketplace Indonesia'],
                ['bank' => 'Mandiri', 'account' => '1310-0045-8821-0', 'name' => 'PT Reloo Marketplace Indonesia'],
            ],
        ];
    }

    private function movePendingShipmentToPacking(Order $lockedOrder): void
    {
        $shipment = $lockedOrder->shipment()->first();
        if (! $shipment || $shipment->status !== ShippingStatus::Pending) {
            return;
        }

        $history = $shipment->mock_tracking_history ?? [];
        $history[] = [
            'status' => ShippingStatus::Packing->value,
            'label' => ShippingStatus::Packing->getLabel(),
            'note' => 'Pembayaran terkonfirmasi, pesanan sedang dikemas oleh tim Reloo',
            'at' => now()->toIso8601String(),
        ];

        $shipment->update([
            'status' => ShippingStatus::Packing,
            'mock_tracking_history' => $history,
        ]);
    }
}
