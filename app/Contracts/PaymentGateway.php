<?php

namespace App\Contracts;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Http\UploadedFile;

interface PaymentGateway
{
    /**
     * @return array<string, string>
     */
    public function supportedMethods(): array;

    public function initiatePayment(Order $order, string $method): OrderPayment;

    public function simulateSuccess(Order $order): Order;

    public function simulateFailure(Order $order, PaymentStatus $reason = PaymentStatus::Expired): Order;

    public function submitTransferProof(Order $order, UploadedFile $file): Order;

    public function verifyManualPayment(Order $order): Order;
}
