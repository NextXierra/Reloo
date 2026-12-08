<?php

namespace App\Filament\Resources\Orders;

use App\Contracts\PaymentGateway;
use App\Contracts\ShippingProvider;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShippingStatus;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\RelationManagers\ItemsRelationManager;
use App\Models\Order;
use App\Services\CheckoutService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Route;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Pesanan';

    protected static ?string $navigationLabel = 'Pesanan & resi';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Status & catatan pesanan')
                    ->columns(1)
                    ->schema([
                        Select::make('status')
                            ->label('Status pesanan')
                            ->options(OrderStatus::class)
                            ->required(),

                        Textarea::make('customer_note')
                            ->label('Catatan')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan pesanan')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('order_number')
                            ->label('No. Pesanan')
                            ->copyable(),

                        TextEntry::make('status')
                            ->label('Status pesanan')
                            ->badge(),

                        TextEntry::make('created_at')
                            ->label('Tanggal pesan')
                            ->dateTime('d M Y H:i'),

                        TextEntry::make('user.name')
                            ->label('Pelanggan'),

                        TextEntry::make('user.email')
                            ->label('Email pelanggan'),

                        TextEntry::make('customer_note')
                            ->label('Catatan pembeli')
                            ->placeholder('-'),
                    ]),

                Section::make('Pembayaran')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('payment.payment_method')
                            ->label('Metode')
                            ->placeholder('-'),

                        TextEntry::make('payment.status')
                            ->label('Status pembayaran')
                            ->badge(),

                        TextEntry::make('payment.transaction_id')
                            ->label('ID Transaksi')
                            ->copyable()
                            ->placeholder('-'),

                        TextEntry::make('subtotal')
                            ->label('Subtotal produk')
                            ->formatStateUsing(fn (int $state): string => self::formatIdr($state)),

                        TextEntry::make('shipping_cost')
                            ->label('Ongkos kirim')
                            ->formatStateUsing(fn (int $state): string => self::formatIdr($state)),

                        TextEntry::make('total_amount')
                            ->label('Total bayar')
                            ->formatStateUsing(fn (int $state): string => self::formatIdr($state))
                            ->weight('semibold'),

                        TextEntry::make('payment.paid_at')
                            ->label('Dibayar pada')
                            ->dateTime('d M Y H:i')
                            ->placeholder('-'),

                        ImageEntry::make('payment_proof')
                            ->label('Bukti transfer')
                            ->state(fn (Order $record): ?string => $record->payment?->proofUrl())
                            ->visible(fn (Order $record): bool => filled($record->payment?->proofUrl()))
                            ->columnSpan(2),
                    ]),

                Section::make('Pengiriman & alamat')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('shipping_address_summary')
                            ->label('Alamat pengiriman')
                            ->state(function (Order $record): string {
                                $addr = $record->shipping_address ?? [];

                                return collect([
                                    trim(($addr['recipient_name'] ?? '').' ('.($addr['phone_number'] ?? '').')'),
                                    $addr['address_line'] ?? '',
                                    trim(collect([
                                        $addr['district_name'] ?? null,
                                        $addr['city_name'] ?? null,
                                        $addr['province_name'] ?? null,
                                        $addr['postal_code'] ?? null,
                                    ])->filter()->implode(', ')),
                                ])->filter()->implode("\n");
                            })
                            ->listWithLineBreaks(),

                        TextEntry::make('shipment_summary')
                            ->label('Kurir & resi')
                            ->state(function (Order $record): array {
                                $shipment = $record->shipment;

                                if (! $shipment) {
                                    return ['Belum ada data pengiriman'];
                                }

                                return [
                                    'Kurir: '.$shipment->courierLabel(),
                                    'Resi: '.($shipment->tracking_number ?: 'Belum diterbitkan'),
                                    'Status: '.$shipment->status->getLabel(),
                                ];
                            })
                            ->listWithLineBreaks(),

                        TextEntry::make('tracking_timeline')
                            ->label('Riwayat tracking')
                            ->state(fn (Order $record): array => collect($record->shipment?->mock_tracking_history ?? [])
                                ->map(fn (array $entry): string => trim(
                                    ($entry['label'] ?? '-')
                                    .($entry['note'] ? ' — '.$entry['note'] : '')
                                    .($entry['at'] ? ' ('.$entry['at'].')' : '')
                                ))
                                ->all())
                            ->placeholder('Belum ada riwayat tracking')
                            ->bulleted()
                            ->listWithLineBreaks()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('user.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Order $record): string => $record->user?->email ?? ''),

                TextColumn::make('status')
                    ->label('Status pesanan')
                    ->badge()
                    ->sortable(),

                TextColumn::make('payment.status')
                    ->label('Pembayaran')
                    ->badge(),

                TextColumn::make('shipment.tracking_number')
                    ->label('Resi')
                    ->placeholder('Belum ada')
                    ->copyable(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => self::formatIdr($state))
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                ...self::workflowActions(),
            ]);
    }

    /**
     * @return list<Action>
     */
    public static function workflowActions(): array
    {
        return [
            Action::make('verify_payment')
                ->label('Verifikasi Pembayaran')
                ->icon(Heroicon::OutlinedCheckBadge)
                ->color('success')
                ->visible(fn (Order $record): bool => $record->payment?->status === PaymentStatus::WaitingVerification)
                ->action(function (Order $record): void {
                    app(PaymentGateway::class)->verifyManualPayment($record);
                    $record->refresh()->load(['payment', 'shipment']);

                    Notification::make()
                        ->title('Pembayaran diverifikasi')
                        ->success()
                        ->send();
                }),

            Action::make('generate_waybill')
                ->label('Generate Resi Mock & Kirim')
                ->icon(Heroicon::OutlinedTruck)
                ->color('primary')
                ->visible(fn (Order $record): bool => $record->status === OrderStatus::Processing
                    && blank($record->shipment?->tracking_number))
                ->action(function (Order $record): void {
                    $shipment = app(ShippingProvider::class)->generateWaybill($record);
                    $record->refresh()->load(['payment', 'shipment']);

                    Notification::make()
                        ->title("Resi {$shipment->tracking_number} diterbitkan")
                        ->success()
                        ->send();
                }),

            Action::make('advance_tracking')
                ->label('Majukan Status Tracking Mock')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('info')
                ->visible(fn (Order $record): bool => $record->status === OrderStatus::Shipped
                    && $record->shipment !== null
                    && $record->shipment->status !== ShippingStatus::Delivered)
                ->action(function (Order $record): void {
                    $shipment = app(ShippingProvider::class)->advanceTracking($record);
                    $record->refresh()->load(['payment', 'shipment']);

                    Notification::make()
                        ->title("Status tracking: {$shipment->status->getLabel()}")
                        ->success()
                        ->send();
                }),

            Action::make('cancel_and_restock')
                ->label('Batalkan & Restock')
                ->icon(Heroicon::OutlinedXCircle)
                ->color('danger')
                ->visible(fn (Order $record): bool => ! in_array($record->status, [
                    OrderStatus::Completed,
                    OrderStatus::Cancelled,
                ], true))
                ->requiresConfirmation()
                ->modalHeading('Batalkan pesanan & kembalikan stok')
                ->modalDescription('Stok produk pada pesanan ini akan dikembalikan otomatis dan status pesanan menjadi Dibatalkan.')
                ->action(function (Order $record): void {
                    app(CheckoutService::class)->cancelAndRestock($record, 'Dibatalkan oleh admin');
                    $record->refresh()->load(['payment', 'shipment']);

                    Notification::make()
                        ->title('Pesanan dibatalkan dan stok dikembalikan')
                        ->warning()
                        ->send();
                }),

            Action::make('download_invoice')
                ->label('Download Invoice PDF')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->url(
                    fn (Order $record): string => Route::has('orders.invoice')
                        ? route('orders.invoice', $record)
                        : url("/orders/{$record->id}/invoice"),
                    shouldOpenInNewTab: true,
                ),
        ];
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }

    private static function formatIdr(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
