<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Item pesanan';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('product_name')
            ->columns([
                TextColumn::make('product_name')
                    ->label('Produk')
                    ->searchable(),

                TextColumn::make('product_sku')
                    ->label('SKU')
                    ->placeholder('-'),

                TextColumn::make('price')
                    ->label('Harga satuan')
                    ->formatStateUsing(fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.')),

                TextColumn::make('quantity')
                    ->label('Qty')
                    ->numeric(),

                TextColumn::make('weight_grams')
                    ->label('Berat')
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', '.').' g'),

                TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->formatStateUsing(fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.')),
            ]);
    }
}
