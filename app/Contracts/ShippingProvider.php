<?php

namespace App\Contracts;

use App\Models\Order;
use App\Models\OrderShipment;

interface ShippingProvider
{
    /**
     * @return list<array{
     *     courier_code: string,
     *     courier_service: string,
     *     label: string,
     *     cost: int,
     *     etd: string,
     *     formatted_cost: string
     * }>
     */
    public function getRates(int $weightGrams, string $destinationCity): array;

    public function generateWaybill(Order $order): OrderShipment;

    public function advanceTracking(Order $order): OrderShipment;
}
