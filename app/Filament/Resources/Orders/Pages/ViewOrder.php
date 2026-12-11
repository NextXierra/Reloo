<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Contracts\PaymentGateway;
use App\Contracts\ShippingProvider;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShippingStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\CheckoutService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Route;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public string $manualTrackingNumber = '';

    public function mount(int|string $record): void
    {
        parent::mount($record);

        /** @var Order $order */
        $order = $this->getRecord();
        $order->loadMissing(['user', 'items.product', 'payment', 'shipment']);

        $this->manualTrackingNumber = (string) ($order->shipment?->tracking_number ?? '');
    }

    public function getTitle(): string|Htmlable
    {
        return 'Pesanan · '.$this->getRecord()->order_number;
    }

    public function getHeading(): string|Htmlable
    {
        return 'Pesanan · '.$this->getRecord()->order_number;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('print_invoice')
                ->label('Cetak invoice')
                ->icon(Heroicon::OutlinedPrinter)
                ->color('gray')
                ->extraAttributes(['class' => 'reloo-btn-secondary'])
                ->url(
                    fn (): string => Route::has('orders.invoice')
                        ? route('orders.invoice', $this->getRecord())
                        : url("/orders/{$this->getRecord()->getKey()}/invoice"),
                    shouldOpenInNewTab: true,
                ),

            Action::make('back')
                ->label('Kembali')
                ->icon(Heroicon::OutlinedArrowLeft)
                ->color('gray')
                ->extraAttributes(['class' => 'reloo-btn-ghost'])
                ->url(fn (): string => OrderResource::getUrl('index')),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                View::make('filament.orders.view-order'),
            ]);
    }

    public function verify_paymentAction(): Action
    {
        return Action::make('verify_payment')
            ->label('Verifikasi Pembayaran')
            ->icon(Heroicon::OutlinedCheckBadge)
            ->color('success')
            ->record(fn (): Order => $this->getRecord())
            ->visible(fn (Order $record): bool => $record->payment?->status === PaymentStatus::WaitingVerification)
            ->action(function (Order $record): void {
                app(PaymentGateway::class)->verifyManualPayment($record);
                $record->refresh()->load(['user', 'items.product', 'payment', 'shipment']);

                Notification::make()
                    ->title('Pembayaran diverifikasi')
                    ->success()
                    ->send();
            });
    }

    public function generate_waybillAction(): Action
    {
        return Action::make('generate_waybill')
            ->label('Terbitkan Resi & Kirim')
            ->icon(Heroicon::OutlinedTruck)
            ->color('primary')
            ->record(fn (): Order => $this->getRecord())
            ->visible(fn (Order $record): bool => $record->status === OrderStatus::Processing
                && blank($record->shipment?->tracking_number))
            ->action(function (Order $record): void {
                $shipment = app(ShippingProvider::class)->generateWaybill($record);
                $record->refresh()->load(['user', 'items.product', 'payment', 'shipment']);
                $this->manualTrackingNumber = (string) ($shipment->tracking_number ?? '');

                Notification::make()
                    ->title("Resi {$shipment->tracking_number} diterbitkan")
                    ->success()
                    ->send();
            });
    }

    public function advance_trackingAction(): Action
    {
        return Action::make('advance_tracking')
            ->label('Perbarui Status Pengiriman')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('info')
            ->record(fn (): Order => $this->getRecord())
            ->visible(fn (Order $record): bool => $record->status === OrderStatus::Shipped
                && $record->shipment !== null
                && $record->shipment->status !== ShippingStatus::Delivered)
            ->action(function (Order $record): void {
                $shipment = app(ShippingProvider::class)->advanceTracking($record);
                $record->refresh()->load(['user', 'items.product', 'payment', 'shipment']);

                Notification::make()
                    ->title("Status tracking: {$shipment->status->getLabel()}")
                    ->success()
                    ->send();
            });
    }

    public function cancel_and_restockAction(): Action
    {
        return Action::make('cancel_and_restock')
            ->label('Batalkan & Restock')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->record(fn (): Order => $this->getRecord())
            ->visible(fn (Order $record): bool => ! in_array($record->status, [
                OrderStatus::Completed,
                OrderStatus::Cancelled,
            ], true))
            ->requiresConfirmation()
            ->modalHeading('Batalkan pesanan & kembalikan stok')
            ->modalDescription('Stok produk pada pesanan ini akan dikembalikan otomatis dan status pesanan menjadi Dibatalkan.')
            ->action(function (Order $record): void {
                app(CheckoutService::class)->cancelAndRestock($record, 'Dibatalkan oleh admin');
                $record->refresh()->load(['user', 'items.product', 'payment', 'shipment']);

                Notification::make()
                    ->title('Pesanan dibatalkan dan stok dikembalikan')
                    ->warning()
                    ->send();
            });
    }

    public function saveTrackingAndShip(): void
    {
        /** @var Order $order */
        $order = $this->getRecord();
        $order->loadMissing(['shipment']);

        if (in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Cancelled], true)) {
            Notification::make()
                ->title('Selesaikan pembayaran terlebih dahulu sebelum menerbitkan resi')
                ->danger()
                ->send();

            return;
        }

        $shipment = $order->shipment;

        if (! $shipment) {
            Notification::make()
                ->title('Data pengiriman belum tersedia')
                ->danger()
                ->send();

            return;
        }

        $tracking = trim($this->manualTrackingNumber);
        if (mb_strlen($tracking) > 100) {
            Notification::make()
                ->title('Nomor resi maksimal 100 karakter')
                ->danger()
                ->send();

            return;
        }

        if ($tracking !== '') {
            $shipment->update(['tracking_number' => $tracking]);

            if (in_array($shipment->status, [ShippingStatus::Pending, ShippingStatus::Packing], true)) {
                app(ShippingProvider::class)->setTrackingStatus($order, ShippingStatus::PickedUp);
                $message = "Resi {$tracking} disimpan & pesanan dikirim";
            } else {
                $message = "Resi {$tracking} diperbarui";
            }

            $order->refresh()->load(['user', 'items.product', 'payment', 'shipment']);
            $this->manualTrackingNumber = (string) ($order->shipment?->tracking_number ?? $tracking);

            Notification::make()
                ->title($message)
                ->success()
                ->send();

            return;
        }

        $shipment = app(ShippingProvider::class)->generateWaybill($order);
        $order->refresh()->load(['user', 'items.product', 'payment', 'shipment']);
        $this->manualTrackingNumber = (string) ($shipment->tracking_number ?? '');

        Notification::make()
            ->title("Resi {$shipment->tracking_number} diterbitkan")
            ->success()
            ->send();
    }
}
