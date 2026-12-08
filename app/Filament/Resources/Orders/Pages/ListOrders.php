<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\RenderHook;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\VerticalAlignment;
use Filament\View\PanelsRenderHook;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected static ?string $title = 'Pesanan';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('search_bar')
                ->view('filament.orders.header-search'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua'),

            'pending_payment' => Tab::make('Belum bayar')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::PendingPayment)),

            'paid' => Tab::make('Sudah dibayar')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::Paid)),

            'processing' => Tab::make('Diproses')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::Processing)),

            'shipped' => Tab::make('Dikirim')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::Shipped)),

            'completed' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::Completed)),

            'cancelled' => Tab::make('Dibatalkan')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', OrderStatus::Cancelled)),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    $this->getTabsContentComponent()->grow(false),
                    Text::make(fn (): string => ($this->getFilteredTableQuery()?->count() ?? 0).' transaksi')
                        ->extraAttributes([
                            'class' => 'reloo-mono',
                            'style' => 'font-size: 12px; line-height: 16px; color: #737373; white-space: nowrap; font-variant-numeric: tabular-nums;',
                        ])
                        ->grow(false),
                ])
                    ->from('lg')
                    ->verticalAlignment(VerticalAlignment::Center)
                    ->extraAttributes([
                        'style' => 'display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;',
                    ]),
                RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_BEFORE),
                EmbeddedTable::make(),
                RenderHook::make(PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_AFTER),
            ]);
    }
}
