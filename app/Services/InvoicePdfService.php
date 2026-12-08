<?php

namespace App\Services;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfDocument;
use Symfony\Component\HttpFoundation\Response;

class InvoicePdfService
{
    public function render(Order $order): DomPdfDocument
    {
        $order->loadMissing(['items', 'payment', 'shipment', 'user']);

        return Pdf::loadView('pdf.invoice', [
            'order' => $order,
        ])->setPaper('a4', 'portrait');
    }

    public function download(Order $order): Response
    {
        $filename = 'invoice-'.str_replace(['/', '\\'], '-', $order->order_number).'.pdf';

        return $this->render($order)->download($filename);
    }

    public function stream(Order $order): Response
    {
        $filename = 'invoice-'.str_replace(['/', '\\'], '-', $order->order_number).'.pdf';

        return $this->render($order)->stream($filename);
    }
}
