<?php

namespace App\Livewire;

use App\Contracts\PaymentGateway;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * Customer payment instructions and Mock Payment Gateway simulator panel.
 */
#[Layout('layouts.store')]
#[Title('Pembayaran')]
class PaymentPage extends Component
{
    use WithFileUploads;

    public Order $order;

    #[Validate('required|image|max:2048')]
    public $proof = null;

    public ?string $feedback = null;

    public function mount(Order $order): void
    {
        if ($order->user_id !== Auth::id() && ! Auth::user()?->hasRole('admin')) {
            abort(403);
        }

        $this->order = $order->loadMissing(['items.product.media', 'payment.media', 'shipment']);
    }

    public function simulateSuccess(PaymentGateway $gateway): void
    {
        $this->order = $gateway->simulateSuccess($this->order);
        $this->feedback = 'Pembayaran berhasil disimulasikan dan pesanan sedang diproses';
    }

    public function simulateFailure(PaymentGateway $gateway): void
    {
        $this->order = $gateway->simulateFailure($this->order, PaymentStatus::Expired);
        $this->feedback = 'Pembayaran ditandai kedaluwarsa dan stok produk telah dikembalikan';
    }

    public function uploadProof(PaymentGateway $gateway): void
    {
        $this->validate();

        $this->order = $gateway->submitTransferProof($this->order, $this->proof);
        $this->reset('proof');
        $this->feedback = 'Bukti transfer berhasil diunggah dan menunggu verifikasi admin';
    }

    public function render()
    {
        $this->order->loadMissing(['items.product.media', 'payment.media', 'shipment']);
        $payment = $this->order->payment;

        $isMockDriver = config('services.payment.driver', 'mock') === 'mock';
        $canSimulate = $isMockDriver
            && $this->order->status === OrderStatus::PendingPayment
            && $payment?->status === PaymentStatus::Pending;

        return view('livewire.payment-page', [
            'payment' => $payment,
            'isMockDriver' => $isMockDriver,
            'canSimulate' => $canSimulate,
        ]);
    }
}
