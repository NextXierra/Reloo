<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\InvoicePdfService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Streams or downloads PDF invoices for authorized order owners and admins.
 */
class InvoiceController extends Controller
{
    public function download(Request $request, Order $order, InvoicePdfService $invoicePdfService): Response
    {
        $user = $request->user();

        if (! $user || ($order->user_id !== $user->id && ! $user->hasRole('admin'))) {
            abort(403);
        }

        return $invoicePdfService->download($order);
    }
}
