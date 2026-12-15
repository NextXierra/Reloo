<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShippingStatus;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderShipment;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutService
{
    public function __construct(
        private readonly PaymentGateway $paymentGateway,
    ) {}

    /**
     * @param  array{courier_code: string, courier_service: string, cost: int}  $shippingOption
     */
    public function placeOrder(
        User $user,
        UserAddress $address,
        array $shippingOption,
        string $paymentMethod,
        ?string $customerNote = null
    ): Order {
        if ($address->user_id !== $user->id) {
            throw new RuntimeException('Alamat pengiriman tidak valid');
        }

        $shippingCost = max(0, (int) ($shippingOption['cost'] ?? 0));
        $courierCode = (string) ($shippingOption['courier_code'] ?? 'jne');
        $courierService = (string) ($shippingOption['courier_service'] ?? 'REG');

        return DB::transaction(function () use (
            $user,
            $address,
            $shippingCost,
            $courierCode,
            $courierService,
            $paymentMethod,
            $customerNote
        ): Order {
            $cartItems = CartItem::query()
                ->where('user_id', $user->id)
                ->orderBy('product_id')
                ->get();

            if ($cartItems->isEmpty()) {
                throw new RuntimeException('Keranjang belanja kosong');
            }

            $products = Product::query()
                ->whereIn('id', $cartItems->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $orderItemsPayload = [];

            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);

                if (! $product || ! $product->is_active) {
                    throw new RuntimeException('Salah satu produk tidak lagi tersedia');
                }

                if ($product->stock < 1) {
                    throw new RuntimeException("Stok {$product->name} sudah habis");
                }

                if ($product->stock < $cartItem->quantity) {
                    throw new RuntimeException("Stok {$product->name} tidak mencukupi");
                }

                $updated = Product::query()
                    ->whereKey($product->id)
                    ->where('is_active', true)
                    ->where('stock', '>=', $cartItem->quantity)
                    ->decrement('stock', $cartItem->quantity);

                if ($updated === 0) {
                    $freshStock = (int) (Product::query()->whereKey($product->id)->value('stock') ?? 0);
                    if ($freshStock < 1) {
                        throw new RuntimeException("Stok {$product->name} sudah habis");
                    }

                    throw new RuntimeException("Stok {$product->name} tidak mencukupi");
                }

                $lineSubtotal = $product->price * $cartItem->quantity;
                $subtotal += $lineSubtotal;

                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $cartItem->quantity,
                    'weight_grams' => $product->weight_grams * $cartItem->quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'status' => OrderStatus::PendingPayment,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $subtotal + $shippingCost,
                'shipping_address' => [
                    'recipient_name' => $address->recipient_name,
                    'phone_number' => $address->phone_number,
                    'address_line' => $address->address_line,
                    'district_name' => $address->district_name,
                    'city_name' => $address->city_name,
                    'province_name' => $address->province_name,
                    'postal_code' => $address->postal_code,
                ],
                'customer_note' => $customerNote,
            ]);

            foreach ($orderItemsPayload as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    ...$itemData,
                ]);
            }

            OrderShipment::create([
                'order_id' => $order->id,
                'courier_code' => $courierCode,
                'courier_service' => $courierService,
                'shipping_cost' => $shippingCost,
                'status' => ShippingStatus::Pending,
                'mock_tracking_history' => [
                    [
                        'status' => ShippingStatus::Pending->value,
                        'label' => ShippingStatus::Pending->getLabel(),
                        'note' => 'Pesanan dibuat, menunggu konfirmasi pembayaran',
                        'at' => now()->toIso8601String(),
                    ],
                ],
            ]);

            $this->paymentGateway->initiatePayment($order, $paymentMethod);

            CartItem::query()->where('user_id', $user->id)->delete();

            return $order->fresh(['items', 'payment', 'shipment']);
        });
    }

    public function cancelAndRestock(
        Order $order,
        ?string $reason = null,
        ?PaymentStatus $paymentStatus = null
    ): Order {
        return DB::transaction(function () use ($order, $reason, $paymentStatus): Order {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedOrder->status, [OrderStatus::Cancelled, OrderStatus::Completed], true)) {
                return $lockedOrder->fresh(['items', 'payment', 'shipment']);
            }

            $items = $lockedOrder->items()->whereNotNull('product_id')->orderBy('product_id')->get();
            if ($items->isNotEmpty()) {
                $products = Product::query()
                    ->whereIn('id', $items->pluck('product_id'))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $product = $products->get($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }

            $updates = ['status' => OrderStatus::Cancelled];
            if ($reason !== null && $reason !== '') {
                $updates['customer_note'] = $lockedOrder->customer_note
                    ? $lockedOrder->customer_note."\n".$reason
                    : $reason;
            }
            $lockedOrder->update($updates);

            if ($lockedOrder->payment) {
                $lockedOrder->payment->update([
                    'status' => $paymentStatus ?? PaymentStatus::Failed,
                ]);
            }

            return $lockedOrder->fresh(['items', 'payment', 'shipment']);
        });
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'INV/'.now()->format('Ymd').'/RLO-'.strtoupper(Str::random(4));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
