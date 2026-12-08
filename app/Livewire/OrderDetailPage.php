<?php

namespace App\Livewire;

use App\Enums\OrderStatus;
use App\Enums\ShippingStatus;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Authenticated customer order detail, tracking timeline, delivery confirmation, and invoice link.
 */
#[Layout('layouts.store')]
#[Title('Detail Pesanan')]
class OrderDetailPage extends Component
{
    public Order $order;

    public ?string $feedback = null;

    public function mount(Order $order): void
    {
        if ($order->user_id !== Auth::id() && ! Auth::user()?->hasRole('admin')) {
            abort(403);
        }

        $this->order = $order->loadMissing(['items.product.media', 'payment.media', 'shipment']);
    }

    public function confirmReceived(): void
    {
        if ($this->order->status !== OrderStatus::Shipped) {
            return;
        }

        $this->order = DB::transaction(function (): Order {
            $lockedOrder = Order::whereKey($this->order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status === OrderStatus::Shipped) {
                $lockedOrder->update(['status' => OrderStatus::Completed]);

                $shipment = $lockedOrder->shipment()->first();
                if ($shipment && $shipment->status !== ShippingStatus::Delivered) {
                    $history = $shipment->mock_tracking_history ?? [];
                    $history[] = [
                        'status' => ShippingStatus::Delivered->value,
                        'label' => ShippingStatus::Delivered->getLabel(),
                        'note' => 'Pesanan dikonfirmasi telah diterima oleh pembeli',
                        'at' => now()->toIso8601String(),
                    ];

                    $shipment->update([
                        'status' => ShippingStatus::Delivered,
                        'delivered_at' => $shipment->delivered_at ?? now(),
                        'mock_tracking_history' => $history,
                    ]);
                }
            }

            return $lockedOrder->fresh(['items.product.media', 'payment.media', 'shipment']);
        });

        $this->feedback = 'Pesanan telah dikonfirmasi selesai';
    }

    public function render()
    {
        $this->order->loadMissing(['items.product.media', 'payment.media', 'shipment']);

        return view('livewire.order-detail-page');
    }
}
