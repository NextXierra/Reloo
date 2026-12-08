<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Products\ProductResource;
use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    private const FULL_MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function getTitle(): string
    {
        $now = CarbonImmutable::now();

        return 'Dashboard · '.self::FULL_MONTHS[$now->month].' '.$now->year;
    }

    public function getHeading(): string
    {
        return $this->getTitle();
    }

    /**
     * @return int|array<string, ?int>
     */
    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'lg' => 12,
        ];
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_store')
                ->label('Lihat toko')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->extraAttributes(['class' => 'reloo-btn-ghost'])
                ->url(url('/'))
                ->openUrlInNewTab(),

            Action::make('create_product')
                ->label('Tambah produk')
                ->icon(Heroicon::OutlinedPlus)
                ->color('primary')
                ->extraAttributes(['class' => 'reloo-btn-primary'])
                ->url(fn (): string => ProductResource::getUrl('create')),
        ];
    }
}
