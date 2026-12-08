<?php

namespace App\Contracts;

use App\Enums\ShippingStatus;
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
    public function getRates(
        int $weightGrams,
        string $destinationCity,
        ?string $postalCode = null,
        ?string $districtName = null,
        ?int $destinationId = null,
    ): array;

    public function generateWaybill(Order $order): OrderShipment;

    public function advanceTracking(Order $order): OrderShipment;

    public function setTrackingStatus(Order $order, ShippingStatus $status, ?string $customNote = null): OrderShipment;

    public function addTrackingCheckpoint(Order $order, string $note, ?string $label = null): OrderShipment;
}
