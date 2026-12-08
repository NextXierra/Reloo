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

    public function __construct(
        private ?RajaOngkirRateService $rajaOngkir = null,
    ) {
        $this->rajaOngkir ??= app(RajaOngkirRateService::class);
    }

    /**
     * Fetch live domestic shipping rates via RajaOngkir when configured,
     * or return calibrated deterministic domestic rates when offline.
     */
    public function getRates(
        int $weightGrams,
        string $destinationCity,
        ?string $postalCode = null,
        ?string $districtName = null,
        ?int $destinationId = null,
    ): array {
        if ($this->rajaOngkir && $this->rajaOngkir->isConfigured()) {
            $resolvedId = $destinationId ?? $this->rajaOngkir->resolveDestinationId(
                $postalCode,
                $districtName,
                $destinationCity,
            );

            if ($resolvedId) {
                $liveRates = $this->rajaOngkir->calculateDomesticRates($resolvedId, $weightGrams);
                if ($liveRates !== []) {
                    return $liveRates;
                }
            }
        }

        $kg = max(1, (int) ceil($weightGrams / 1000));
        $normalizedCity = Str::lower(trim($destinationCity));
        $isJavaHub = $normalizedCity === '' || Str::contains($normalizedCity, $this->javaKeywords);
        $surchargePerKg = $isJavaHub ? 0 : 4000;

        $services = [
            ['courier_code' => 'jne', 'courier_service' => 'REG', 'label' => 'JNE REG', 'cost' => (12000 + $surchargePerKg) * $kg, 'etd' => '2–3 hari'],
            ['courier_code' => 'sicepat', 'courier_service' => 'BEST', 'label' => 'SiCepat BEST', 'cost' => (18000 + $surchargePerKg) * $kg, 'etd' => '1–2 hari'],
            ['courier_code' => 'jnt', 'courier_service' => 'EZ', 'label' => 'J&T EZ', 'cost' => (14000 + $surchargePerKg) * $kg, 'etd' => '2–3 hari'],
            ['courier_code' => 'anteraja', 'courier_service' => 'REG', 'label' => 'AnterAja Reguler', 'cost' => (13000 + $surchargePerKg) * $kg, 'etd' => '2–3 hari'],
        ];

        return array_map(fn (array $service): array => [
            ...$service,
            'formatted_cost' => 'Rp '.number_format($service['cost'], 0, ',', '.'),
        ], $services);
    }

    public function generateWaybill(Order $order): OrderShipment
    {
        return $this->setTrackingStatus($order, ShippingStatus::PickedUp);
    }

    public function advanceTracking(Order $order): OrderShipment
    {
        $shipment = $order->shipment()->firstOrFail();

        $nextStatus = match ($shipment->status) {
            ShippingStatus::Pending => ShippingStatus::Packing,
            ShippingStatus::Packing => ShippingStatus::PickedUp,
            ShippingStatus::PickedUp => ShippingStatus::InTransit,
            ShippingStatus::InTransit => ShippingStatus::OutForDelivery,
            ShippingStatus::OutForDelivery => ShippingStatus::Delivered,
            ShippingStatus::Delivered => null,
        };

        if ($nextStatus === null) {
            return $shipment;
        }

        return $this->setTrackingStatus($order, $nextStatus);
    }

    public function setTrackingStatus(Order $order, ShippingStatus $status, ?string $customNote = null): OrderShipment
    {
        return DB::transaction(function () use ($order, $status, $customNote): OrderShipment {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $shipment = $lockedOrder->shipment()->firstOrFail();

            $needsAwb = in_array($status, [
                ShippingStatus::PickedUp,
                ShippingStatus::InTransit,
                ShippingStatus::OutForDelivery,
                ShippingStatus::Delivered,
            ], true);

            $awb = $shipment->tracking_number;
            $attributes = [];

            if ($needsAwb && blank($awb)) {
                $awb = $this->generateRealisticWaybill($shipment->courier_code);
                $attributes['tracking_number'] = $awb;
            }

            if ($needsAwb && $shipment->shipped_at === null) {
                $attributes['shipped_at'] = now();
            }

            if ($status === ShippingStatus::Delivered) {
                $attributes['delivered_at'] = $shipment->delivered_at ?? now();
            }

            $note = trim((string) $customNote) !== ''
                ? trim((string) $customNote)
                : $this->defaultTrackingNote($lockedOrder, $shipment, $status, $awb);

            $orderStatus = match ($status) {
                ShippingStatus::Pending => $lockedOrder->status,
                ShippingStatus::Packing => OrderStatus::Processing,
                ShippingStatus::PickedUp, ShippingStatus::InTransit, ShippingStatus::OutForDelivery => OrderStatus::Shipped,
                ShippingStatus::Delivered => OrderStatus::Completed,
            };

            return $this->appendTrackingStep($shipment, $lockedOrder, $status, $attributes, $note, $orderStatus);
        });
    }

    public function addTrackingCheckpoint(Order $order, string $note, ?string $label = null): OrderShipment
    {
        return DB::transaction(function () use ($order, $note, $label): OrderShipment {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $shipment = $lockedOrder->shipment()->firstOrFail();

            $history = $shipment->mock_tracking_history ?? [];
            $history[] = [
                'status' => $shipment->status->value,
                'label' => trim((string) $label) !== '' ? trim((string) $label) : $shipment->status->getLabel(),
                'note' => trim($note),
                'at' => now()->toIso8601String(),
            ];

            $shipment->update([
                'mock_tracking_history' => $history,
            ]);

            return $shipment->fresh();
        });
    }

    public function generateRealisticWaybill(string $courierCode): string
    {
        $code = Str::lower(trim($courierCode));

        return match ($code) {
            'jne' => 'JNE'.now()->format('ymd').str_pad((string) random_int(10000000, 99999999), 8, '0', STR_PAD_LEFT),
            'sicepat' => '00'.str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
            'jnt' => 'JP'.str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
            'anteraja' => '1000'.str_pad((string) random_int(1000000000, 9999999999), 10, '0', STR_PAD_LEFT),
            default => strtoupper(substr($code !== '' ? $code : 'RLO', 0, 3)).now()->format('ymd').str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT),
        };
    }

    private function defaultTrackingNote(
        Order $order,
        OrderShipment $shipment,
        ShippingStatus $status,
        ?string $awb
    ): string {
        $address = is_array($order->shipping_address) ? $order->shipping_address : [];
        $city = trim((string) ($address['city_name'] ?? 'kota tujuan'));
        $district = trim((string) ($address['district_name'] ?? ''));
        $recipient = trim((string) ($address['recipient_name'] ?? 'penerima'));
        $courier = $shipment->courierLabel();

        return match ($status) {
            ShippingStatus::Pending => 'Pesanan dibuat, menunggu konfirmasi pembayaran',
            ShippingStatus::Packing => 'Pesanan sedang dikemas dan disiapkan untuk diserahkan ke '.$courier,
            ShippingStatus::PickedUp => 'Resi '.($awb ?: '-').' diterbitkan, paket telah diserahkan ke kurir '.$courier,
            ShippingStatus::InTransit => 'Paket sedang dalam perjalanan menuju hub '.$city,
            ShippingStatus::OutForDelivery => 'Kurir '.$courier.' sedang mengantar paket ke alamat tujuan'.($district !== '' ? ' di '.$district : ''),
            ShippingStatus::Delivered => 'Paket telah diterima oleh '.$recipient.' di alamat tujuan',
        };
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

        if (! in_array($order->status, [OrderStatus::Cancelled], true)) {
            $order->update(['status' => $orderStatus]);
        }

        return $shipment->fresh();
    }
}
