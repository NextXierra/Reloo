<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Katalog';

    protected static ?string $navigationLabel = 'Kategori produk';

    protected static ?string $modelLabel = 'Kategori';

    protected static ?string $pluralModelLabel = 'Kategori produk';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail kategori')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama kategori')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, ?string $state, Set $set): mixed => $operation === 'create'
                                ? $set('slug', Str::slug($state ?? ''))
                                : null),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        SpatieMediaLibraryFileUpload::make('cover')
                            ->label('Gambar sampul')
                            ->collection('cover')
                            ->image()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('media')->withCount('products'))
            ->heading('Daftar kategori')
            ->headerActions([
                Action::make('registered_count')
                    ->label(fn (): string => Category::count().' terdaftar')
                    ->link()
                    ->disabled()
                    ->extraAttributes([
                        'class' => 'reloo-mono',
                        'style' => "opacity:1 !important;cursor:default;pointer-events:none;font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;font-size:12px;line-height:16px;font-weight:400;color:#737373;",
                    ]),
            ])
            ->recordUrl(null)
            ->recordActionsColumnLabel('Aksi')
            ->columns([
                ViewColumn::make('cover')
                    ->label('Foto')
                    ->view('filament.tables.columns.thumbnail')
                    ->state(fn (Category $record): ?string => $record->coverUrl())
                    ->width('80px'),

                TextColumn::make('name')
                    ->label('Nama kategori')
                    ->extraAttributes([
                        'style' => 'font-size:13px;line-height:20px;font-weight:500;color:#171717;',
                    ]),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->extraAttributes([
                        'class' => 'reloo-mono',
                        'style' => "font-family:'Geist Mono',monospace;font-size:12px;line-height:16px;color:#525252;",
                    ]),

                TextColumn::make('products_count')
                    ->label('Jumlah produk')
                    ->counts('products')
                    ->formatStateUsing(fn ($state): string => "{$state} produk")
                    ->extraAttributes([
                        'style' => 'font-size:13px;line-height:20px;color:#525252;font-variant-numeric:tabular-nums;',
                    ]),
            ])
            ->recordActions([
                Action::make('bound_products')
                    ->label('Terikat produk')
                    ->link()
                    ->disabled()
                    ->visible(fn (Category $record): bool => (int) ($record->products_count ?? $record->products()->count()) > 0)
                    ->extraAttributes([
                        'style' => 'opacity:1 !important;cursor:default;pointer-events:none;font-size:12px;line-height:16px;font-weight:400;color:#737373;',
                    ]),

                DeleteAction::make()
                    ->label('')
                    ->tooltip('Hapus kategori')
                    ->icon(Heroicon::OutlinedTrash)
                    ->iconButton()
                    ->visible(fn (Category $record): bool => (int) ($record->products_count ?? $record->products()->count()) === 0)
                    ->extraAttributes([
                        'class' => 'reloo-btn-trash',
                        'style' => 'width:32px;height:32px;border-radius:8px;border:1px solid #E5E5E7;background-color:#FFFFFF;color:#DC2626;display:inline-flex;align-items:center;justify-content:center;',
                    ]),
            ])
            ->toolbarActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
