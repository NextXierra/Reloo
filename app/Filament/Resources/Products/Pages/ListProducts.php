<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('search_bar')
                ->view('filament.products.header-search'),

            CreateAction::make()
                ->label('Tambah produk')
                ->icon(Heroicon::OutlinedPlus)
                ->extraAttributes([
                    'class' => 'reloo-btn-primary',
                    'style' => 'height:36px;padding:0 16px;border-radius:8px;background-color:#171717;color:#FFFFFF;border:none;font-size:13px;font-weight:500;box-shadow:none;',
                ]),
        ];
    }
}
