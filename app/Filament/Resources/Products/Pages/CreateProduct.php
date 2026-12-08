<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Tambah produk';

    protected static bool $canCreateAnother = false;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->icon(Heroicon::OutlinedArrowLeft)
                ->url(ProductResource::getUrl('index'))
                ->color('gray')
                ->extraAttributes([
                    'class' => 'reloo-btn-ghost',
                    'style' => 'height:36px;padding:0 12px;border-radius:8px;background-color:transparent;color:#525252;border:none;box-shadow:none;font-size:13px;font-weight:500;',
                ]),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCancelFormAction(),
            $this->getCreateFormAction(),
        ];
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('Simpan produk')
            ->extraAttributes([
                'class' => 'reloo-btn-primary',
                'style' => 'height:40px;padding:0 20px;border-radius:8px;background-color:#171717;color:#FFFFFF;border:none;font-size:13px;font-weight:500;box-shadow:none;',
            ]);
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Batal')
            ->url(ProductResource::getUrl('index'))
            ->alpineClickHandler(null)
            ->extraAttributes([
                'class' => 'reloo-btn-secondary',
                'style' => 'height:40px;padding:0 16px;border-radius:8px;background-color:#F4F4F5;color:#171717;border:1px solid #E5E5E7;font-size:13px;font-weight:500;box-shadow:none;',
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $rawSlug = trim((string) ($data['slug'] ?? ''));
        $baseSlug = $rawSlug !== '' ? Str::slug($rawSlug) : (Str::slug((string) ($data['name'] ?? '')) ?: 'produk');
        $slug = $baseSlug;
        $suffix = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        $data['slug'] = $slug;
        $data['is_active'] = array_key_exists('is_active', $data) && $data['is_active'] !== null
            ? (bool) $data['is_active']
            : true;

        $externalUrl = trim((string) ($data['external_image_url'] ?? ''));
        if ($externalUrl !== '') {
            $data['fallback_image_urls'] = [$externalUrl];
        }
        unset($data['external_image_url']);

        return $data;
    }
}
