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
use RuntimeException;

/**
 * Customer payment instructions for QRIS, Virtual Account, and manual transfer verification.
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

    public function checkStatus(): void
    {
        $this->order = $this->order->fresh(['items.product.media', 'payment.media', 'shipment']);
        $payment = $this->order->payment;

        if ($payment?->status === PaymentStatus::Paid) {
            $this->feedback = 'Pembayaran telah terkonfirmasi dan pesanan sedang dikemas';

            return;
        }

        if ($this->order->status === OrderStatus::Cancelled || in_array($payment?->status, [PaymentStatus::Expired, PaymentStatus::Failed], true)) {
            $this->feedback = 'Batas waktu pembayaran telah berakhir atau transaksi dibatalkan';

            return;
        }

        $this->feedback = 'Pembayaran belum terdeteksi. Jika Anda baru saja melakukan pembayaran, tunggu beberapa saat lalu cek kembali';
    }

    public function uploadProof(PaymentGateway $gateway): void
    {
        $this->validate();

        $this->order = $this->order->fresh(['items.product.media', 'payment.media', 'shipment']);
        if ($this->order->status !== OrderStatus::PendingPayment || in_array($this->order->payment?->status, [PaymentStatus::Paid, PaymentStatus::Expired, PaymentStatus::Failed], true)) {
            $this->addError('proof', 'Bukti transfer hanya dapat diunggah untuk pesanan yang menunggu pembayaran');

            return;
        }

        try {
            $this->order = $gateway->submitTransferProof($this->order, $this->proof);
            $this->reset('proof');
            $this->feedback = 'Bukti transfer berhasil diunggah dan menunggu verifikasi admin';
        } catch (RuntimeException $e) {
            $this->addError('proof', $e->getMessage());
        }
    }

    public function render()
    {
        $this->order->loadMissing(['items.product.media', 'payment.media', 'shipment']);

        return view('livewire.payment-page', [
            'payment' => $this->order->payment,
        ]);
    }
}
