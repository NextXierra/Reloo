<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected static ?string $title = 'Kategori produk';

    public string $quickName = '';

    public string $quickImageUrl = '';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('active_categories_count')
                ->label(fn (): string => Category::count().' kategori aktif')
                ->link()
                ->disabled()
                ->extraAttributes([
                    'class' => 'reloo-mono',
                    'style' => "opacity:1 !important;cursor:default;pointer-events:none;font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;font-size:12px;line-height:16px;font-weight:400;color:#737373;",
                ]),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                View::make('filament.categories.quick-create-card'),
                EmbeddedTable::make(),
            ]);
    }

    public function createQuickCategory(): void
    {
        $validated = $this->validate(
            [
                'quickName' => ['required', 'string', 'max:255'],
                'quickImageUrl' => ['nullable', 'url', 'max:2048'],
            ],
            [],
            [
                'quickName' => 'Nama kategori',
                'quickImageUrl' => 'URL foto',
            ],
        );

        $name = trim($validated['quickName']);
        $baseSlug = Str::slug($name) ?: 'kategori';
        $slug = $baseSlug;
        $suffix = 2;

        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        Category::create([
            'name' => $name,
            'slug' => $slug,
            'fallback_image_url' => filled($validated['quickImageUrl']) ? trim($validated['quickImageUrl']) : null,
        ]);

        $this->reset(['quickName', 'quickImageUrl']);

        Notification::make()
            ->title('Kategori berhasil ditambahkan')
            ->success()
            ->send();
    }
}
