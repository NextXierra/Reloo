<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Edit produk';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sku_badge')
                ->label(fn (): string => (string) ($this->record?->sku ?? ''))
                ->link()
                ->disabled()
                ->extraAttributes([
                    'class' => 'reloo-mono',
                    'style' => "opacity:1 !important;cursor:default;pointer-events:none;font-family:'Geist Mono',monospace;font-size:12px;line-height:16px;font-weight:500;color:#525252;background-color:#F4F4F5;border:1px solid #E5E5E7;border-radius:6px;padding:5px 10px;",
                ]),

            Action::make('back')
                ->label('Kembali')
                ->icon(Heroicon::OutlinedArrowLeft)
                ->url(ProductResource::getUrl('index'))
                ->color('gray')
                ->extraAttributes([
                    'class' => 'reloo-btn-ghost',
                    'style' => 'height:36px;padding:0 12px;border-radius:8px;background-color:transparent;color:#525252;border:none;box-shadow:none;font-size:13px;font-weight:500;',
                ]),

            DeleteAction::make()
                ->label('')
                ->tooltip('Hapus produk')
                ->icon(Heroicon::OutlinedTrash)
                ->iconButton()
                ->extraAttributes([
                    'class' => 'reloo-btn-trash',
                    'style' => 'width:36px;height:36px;border-radius:8px;border:1px solid #E5E5E7;background-color:#FFFFFF;color:#DC2626;display:inline-flex;align-items:center;justify-content:center;',
                ]),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCancelFormAction(),
            $this->getSaveFormAction(),
        ];
    }

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()
            ->label('Simpan perubahan')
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

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $fallback = $data['fallback_image_urls'] ?? null;
        $data['external_image_url'] = is_array($fallback) ? (string) ($fallback[0] ?? '') : '';

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $rawSlug = trim((string) ($data['slug'] ?? ''));
        $baseSlug = $rawSlug !== ''
            ? Str::slug($rawSlug)
            : (Str::slug((string) ($data['name'] ?? $this->record->name)) ?: 'produk');

        $slug = $baseSlug;
        $suffix = 2;

        while (Product::where('slug', $slug)->where('id', '!=', $this->record->getKey())->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        $data['slug'] = $slug;

        $externalUrl = trim((string) ($data['external_image_url'] ?? ''));
        $existingFallback = is_array($this->record->fallback_image_urls)
            ? array_values(array_filter($this->record->fallback_image_urls, fn ($url): bool => is_string($url) && trim($url) !== ''))
            : [];

        if ($externalUrl !== '') {
            if ($existingFallback !== []) {
                $existingFallback[0] = $externalUrl;
            } else {
                $existingFallback = [$externalUrl];
            }
            $data['fallback_image_urls'] = array_values(array_unique($existingFallback));
        }
        unset($data['external_image_url']);

        return $data;
    }
}
