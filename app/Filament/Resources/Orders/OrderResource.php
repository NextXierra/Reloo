<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\RelationManagers\ItemsRelationManager;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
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

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['user', 'payment', 'shipment']))
            ->defaultSort('created_at', 'desc')
            ->heading('Daftar pesanan')
            ->headerActions([
                Action::make('updated_at')
                    ->label(fn (): string => 'Diperbarui '.now()->locale('id')->translatedFormat('d M Y'))
                    ->link()
                    ->disabled()
                    ->extraAttributes([
                        'class' => 'reloo-mono',
                        'style' => "opacity:1 !important;cursor:default;pointer-events:none;font-family:'Geist Mono',monospace;font-size:12px;line-height:16px;color:#737373;white-space:nowrap;font-variant-numeric:tabular-nums;",
                    ]),
            ])
            ->emptyStateHeading('Tidak ada pesanan ditemukan')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Invoice')
                    ->searchable()
                    ->sortable()
                    ->fontFamily(FontFamily::Mono)
                    ->weight(FontWeight::Medium)
                    ->extraAttributes([
                        'class' => 'reloo-mono',
                        'style' => 'font-size: 12px; line-height: 16px; font-weight: 500; color: #171717; white-space: nowrap;',
                    ]),

                TextColumn::make('user.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Medium)
                    ->description(fn (Order $record): string => $record->user?->email ?? ''),

                ViewColumn::make('created_at')
                    ->label('Tanggal')
                    ->view('filament.tables.columns.order-date')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => self::formatIdr($state))
                    ->sortable()
                    ->fontFamily(FontFamily::Mono)
                    ->weight(FontWeight::Medium)
                    ->extraAttributes([
                        'class' => 'reloo-mono',
                        'style' => 'font-size: 12px; line-height: 16px; font-weight: 500; color: #171717; white-space: nowrap;',
                    ]),

                ViewColumn::make('status')
                    ->label('Status pesanan')
                    ->view('filament.tables.columns.order-status-dot')
                    ->sortable(),

                ViewColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->view('filament.tables.columns.payment-status-dot'),

                ViewColumn::make('shipment_info')
                    ->label('Pengiriman')
                    ->view('filament.tables.columns.shipment-info'),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                ViewAction::make()
                    ->label('Kelola')
                    ->icon(null)
                    ->button()
                    ->color('gray')
                    ->extraAttributes([
                        'class' => 'reloo-btn-secondary',
                        'style' => 'height: 32px; padding: 0 12px; font-size: 12px; line-height: 16px; font-weight: 500;',
                    ]),
            ])
            ->toolbarActions([]);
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
        ];
    }

    private static function formatIdr(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
