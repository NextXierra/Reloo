<?php

namespace App\Livewire;

use App\Contracts\PaymentGateway;
use App\Contracts\ShippingProvider;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShippingStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.control')]
#[Title('Control Center')]
class MockControlPage extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public ?string $feedback = null;

    public string $feedbackType = 'success';

    /** @var array<int, string> */
    public array $customNotes = [];

    public function mount(): void
    {
        if (! config('services.mock_control.enabled', false) && ! Auth::user()?->hasRole('admin')) {
            abort(404);
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setStatusFilter(string $status): void
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    public function markPaymentPaid(int $orderId, PaymentGateway $gateway): void
    {
        $order = Order::findOrFail($orderId);
        $updated = $gateway->simulateSuccess($order);

        $this->feedbackType = 'success';
        $this->feedback = "Pembayaran {$updated->order_number} ditandai Lunas dan masuk tahap pengemasan";
    }

    public function markPaymentExpired(int $orderId, PaymentGateway $gateway): void
    {
        $order = Order::findOrFail($orderId);
        $updated = $gateway->simulateFailure($order, PaymentStatus::Expired);

        $this->feedbackType = 'warning';
        $this->feedback = "Pembayaran {$updated->order_number} ditandai Kedaluwarsa dan stok dikembalikan";
    }

    public function markPaymentFailed(int $orderId, PaymentGateway $gateway): void
    {
        $order = Order::findOrFail($orderId);
        $updated = $gateway->simulateFailure($order, PaymentStatus::Failed);

        $this->feedbackType = 'warning';
        $this->feedback = "Pembayaran {$updated->order_number} ditandai Gagal dan stok dikembalikan";
    }

    public function verifyManualPayment(int $orderId, PaymentGateway $gateway): void
    {
        $order = Order::findOrFail($orderId);
        $updated = $gateway->verifyManualPayment($order);

        $this->feedbackType = 'success';
        $this->feedback = "Pembayaran manual {$updated->order_number} berhasil diverifikasi";
    }

    public function setShippingStatus(int $orderId, string $statusValue, ShippingProvider $shipping): void
    {
        $order = Order::with(['payment', 'shipment'])->findOrFail($orderId);

        if (in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Cancelled], true)) {
            $this->feedbackType = 'error';
            $this->feedback = "Selesaikan pembayaran {$order->order_number} terlebih dahulu sebelum mengubah status pengiriman";

            return;
        }

        $targetStatus = ShippingStatus::from($statusValue);
        $shipment = $shipping->setTrackingStatus($order, $targetStatus);

        $this->feedbackType = 'success';
        $this->feedback = "Pengiriman {$order->order_number} diperbarui ke {$shipment->status->getLabel()}";
    }

    public function advanceShipping(int $orderId, ShippingProvider $shipping): void
    {
        $order = Order::with(['payment', 'shipment'])->findOrFail($orderId);

        if (in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Cancelled], true)) {
            $this->feedbackType = 'error';
            $this->feedback = "Selesaikan pembayaran {$order->order_number} terlebih dahulu sebelum memajukan pengiriman";

            return;
        }

        $shipment = $shipping->advanceTracking($order);

        $this->feedbackType = 'success';
        $this->feedback = "Pengiriman {$order->order_number} maju ke {$shipment->status->getLabel()}";
    }

    public function addTrackingNote(int $orderId, ShippingProvider $shipping): void
    {
        $note = trim((string) ($this->customNotes[$orderId] ?? ''));
        if ($note === '') {
            $this->feedbackType = 'error';
            $this->feedback = 'Catatan checkpoint tracking tidak boleh kosong';

            return;
        }

        $order = Order::with('shipment')->findOrFail($orderId);
        $shipping->addTrackingCheckpoint($order, $note);
        unset($this->customNotes[$orderId]);

        $this->feedbackType = 'success';
        $this->feedback = "Checkpoint tracking ditambahkan ke {$order->order_number}";
    }

    public function render()
    {
        $search = trim($this->search);

        $query = Order::query()
            ->with(['user', 'items', 'payment', 'shipment'])
            ->latest('id');

        if ($this->statusFilter !== '' && OrderStatus::tryFrom($this->statusFilter) !== null) {
            $query->where('status', $this->statusFilter);
        }

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function (Builder $userQuery) use ($search): void {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('shipment', function (Builder $shipmentQuery) use ($search): void {
                        $shipmentQuery->where('tracking_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('payment', function (Builder $paymentQuery) use ($search): void {
                        $paymentQuery->where('transaction_id', 'like', "%{$search}%")
                            ->orWhere('payload->va_number', 'like', "%{$search}%");
                    });
            });
        }

        $counts = [
            'total' => Order::count(),
            'pending_payment' => Order::where('status', OrderStatus::PendingPayment)->count(),
            'processing' => Order::where('status', OrderStatus::Processing)->count(),
            'shipped' => Order::where('status', OrderStatus::Shipped)->count(),
            'completed' => Order::where('status', OrderStatus::Completed)->count(),
        ];

        return view('livewire.mock-control-page', [
            'orders' => $query->paginate(10),
            'counts' => $counts,
        ]);
    }
}
