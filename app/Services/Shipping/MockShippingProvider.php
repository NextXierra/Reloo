<?php

namespace App\Services\Shipping;

use App\Contracts\ShippingProvider;
use App\Enums\OrderStatus;
use App\Enums\ShippingStatus;
use App\Models\Order;
use App\Models\OrderShipment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MockShippingProvider implements ShippingProvider
{
    /** @var list<string> */
    private array $javaKeywords = [
        'jakarta', 'bogor', 'depok', 'tangerang', 'bekasi',
        'bandung', 'semarang', 'yogyakarta', 'jogja', 'surabaya',
        'malang', 'solo', 'surakarta', 'cirebon', 'serang',
    ];

    /**
     * Calculate 4 deterministic domestic shipping rates.
     *
     * Weight is rounded up to whole kilograms (minimum 1 kg).
     * Destinations outside major Java hubs incur a deterministic +Rp 4.000/kg surcharge.
     */
    public function getRates(int $weightGrams, string $destinationCity): array
    {
        $kg = max(1, (int) ceil($weightGrams / 1000));
        $normalizedCity = Str::lower(trim($destinationCity));
        $isJavaHub = $normalizedCity === '' || Str::contains($normalizedCity, $this->javaKeywords);
        $surchargePerKg = $isJavaHub ? 0 : 4000;

        $services = [
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'label' => 'JNE REG', 'cost' => (12000 + $surchargePerKg) * $kg, 'etd' => '2–3 hari'],
            ['courier_code' => 'sicepat', 'courier_service' => 'BEST', 'label' => 'SiCepat BEST', 'cost' => (18000 + $surchargePerKg) * $kg, 'etd' => '1–2 hari'],
            ['courier_code' => 'jnt', 'courier_service' => 'EZ', 'label' => 'J&T EZ', 'cost' => (14000 + $surchargePerKg) * $kg, 'etd' => '2–3 hari'],
            ['courier_code' => 'reloo', 'courier_service' => 'INSTANT', 'label' => 'Reloo Instant (Mock)', 'cost' => 28000, 'etd' => 'Hari ini'],
        ];

        return array_map(fn (array $service): array => [
            ...$service,
            'formatted_cost' => 'Rp '.number_format($service['cost'], 0, ',', '.'),
        ], $services);
    }

    public function generateWaybill(Order $order): OrderShipment
    {
        return DB::transaction(function () use ($order): OrderShipment {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $shipment = $lockedOrder->shipment()->firstOrFail();

            $awb = $shipment->tracking_number ?: (
                'MOCK-'.strtoupper($shipment->courier_code).'-'.now()->format('Ymd').'-'.strtoupper(Str::random(4))
            );

            $history = $shipment->mock_tracking_history ?? [];
            $history[] = [
                'status' => ShippingStatus::PickedUp->value,
                'label' => ShippingStatus::PickedUp->getLabel(),
                'note' => 'Resi '.$awb.' diterbitkan, paket dijemput kurir '.strtoupper($shipment->courier_code),
                'at' => now()->toIso8601String(),
            ];

            $shipment->update([
                'tracking_number' => $awb,
                'status' => ShippingStatus::PickedUp,
                'shipped_at' => $shipment->shipped_at ?? now(),
                'mock_tracking_history' => $history,
            ]);

            if (! in_array($lockedOrder->status, [OrderStatus::Completed, OrderStatus::Cancelled], true)) {
                $lockedOrder->update(['status' => OrderStatus::Shipped]);
            }

            return $shipment->fresh();
        });
    }

    public function advanceTracking(Order $order): OrderShipment
    {
        return DB::transaction(function () use ($order): OrderShipment {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $shipment = $lockedOrder->shipment()->firstOrFail();

            if ($shipment->status === ShippingStatus::Pending) {
                $awb = $shipment->tracking_number ?: (
                    'MOCK-'.strtoupper($shipment->courier_code).'-'.now()->format('Ymd').'-'.strtoupper(Str::random(4))
                );

                return $this->appendTrackingStep($shipment, $lockedOrder, ShippingStatus::PickedUp, [
                    'tracking_number' => $awb,
                    'shipped_at' => $shipment->shipped_at ?? now(),
                ], 'Paket diserahkan ke kurir '.strtoupper($shipment->courier_code), OrderStatus::Shipped);
            }

            if ($shipment->status === ShippingStatus::PickedUp) {
                return $this->appendTrackingStep(
                    $shipment,
                    $lockedOrder,
                    ShippingStatus::InTransit,
                    [],
                    'Paket sedang dalam perjalanan menuju kota tujuan',
                    OrderStatus::Shipped
                );
            }

            if ($shipment->status === ShippingStatus::InTransit) {
                return $this->appendTrackingStep(
                    $shipment,
                    $lockedOrder,
                    ShippingStatus::Delivered,
                    ['delivered_at' => now()],
                    'Paket telah diterima oleh penerima di alamat tujuan',
                    OrderStatus::Completed
                );
            }

            return $shipment;
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function appendTrackingStep(
        OrderShipment $shipment,
        Order $order,
        ShippingStatus $nextStatus,
        array $attributes,
        string $note,
        OrderStatus $orderStatus
    ): OrderShipment {
        $history = $shipment->mock_tracking_history ?? [];
        $history[] = [
            'status' => $nextStatus->value,
            'label' => $nextStatus->getLabel(),
            'note' => $note,
            'at' => now()->toIso8601String(),
        ];

        $shipment->update([
            ...$attributes,
            'status' => $nextStatus,
            'mock_tracking_history' => $history,
        ]);

        if ($order->status !== OrderStatus::Cancelled) {
            $order->update(['status' => $orderStatus]);
        }

        return $shipment->fresh();
    }
}
