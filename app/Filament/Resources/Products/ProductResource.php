<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Category;
use App\Models\Product;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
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
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use UnitEnum;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static string|UnitEnum|null $navigationGroup = 'Katalog';

    protected static ?string $navigationLabel = 'Produk';

    protected static ?string $modelLabel = 'Produk';

    protected static ?string $pluralModelLabel = 'Produk';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(fn (string $operation): string => $operation === 'create'
                    ? 'Detail produk baru'
                    : 'Perbarui detail produk')
                    ->description(fn (string $operation, ?Product $record): string => $operation === 'create'
                        ? 'Lengkapi spesifikasi, harga jual, stok fisik, dan foto untuk etalase Reloo'
                        : ($record ? "ID #{$record->id} · {$record->sku} · ".($record->category?->name ?? '-') : ''))
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama produk')
                            ->placeholder('Contoh: Nike Air Max 97 Silver Bullet')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, ?string $state, Set $set): mixed => $operation === 'create'
                                ? $set('slug', Str::slug($state ?? ''))
                                : null),

                        TextInput::make('sku')
                            ->label('SKU')
                            ->placeholder('RLO-SH-099')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true)
                            ->extraInputAttributes([
                                'class' => 'reloo-mono',
                                'style' => "font-family:'Geist Mono',monospace;",
                            ]),

                        Select::make('category_id')
                            ->label('Kategori produk')
                            ->placeholder('Pilih kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('condition')
                            ->label('Kondisi barang')
                            ->options([
                                'new' => 'Grade S · Baru',
                                'like_new' => 'Grade A · Seperti baru',
                                'good' => 'Grade B+ · Bagus',
                                'fair' => 'Grade B · Cukup',
                            ])
                            ->default('like_new')
                            ->required(),

                        TextInput::make('stock')
                            ->label('Jumlah stok')
                            ->numeric()
                            ->minValue(0)
                            ->default(1)
                            ->required()
                            ->extraInputAttributes([
                                'class' => 'reloo-mono',
                                'style' => "font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;",
                            ]),

                        TextInput::make('price')
                            ->label('Harga jual (Rp)')
                            ->placeholder('1250000')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->extraInputAttributes([
                                'class' => 'reloo-mono',
                                'style' => "font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;",
                            ]),

                        TextInput::make('original_price')
                            ->label('Harga ritel awal (Rp, opsional)')
                            ->placeholder('2000000')
                            ->numeric()
                            ->minValue(0)
                            ->nullable()
                            ->extraInputAttributes([
                                'class' => 'reloo-mono',
                                'style' => "font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;",
                            ]),

                        TextInput::make('weight_grams')
                            ->label('Berat barang (gram)')
                            ->numeric()
                            ->minValue(1)
                            ->default(1000)
                            ->required()
                            ->extraInputAttributes([
                                'class' => 'reloo-mono',
                                'style' => "font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;",
                            ]),

                        SpatieMediaLibraryFileUpload::make('images')
                            ->label(fn (string $operation): string => $operation === 'create'
                                ? 'Unggah foto utama'
                                : 'Tambah foto baru')
                            ->collection('images')
                            ->multiple()
                            ->reorderable()
                            ->image(),

                        TextInput::make('external_image_url')
                            ->label('URL foto eksternal (opsional)')
                            ->placeholder('https://images.unsplash.com/...')
                            ->url()
                            ->nullable()
                            ->maxLength(2048)
                            ->columnSpanFull()
                            ->dehydrated(true)
                            ->extraInputAttributes([
                                'class' => 'reloo-mono',
                                'style' => "font-family:'Geist Mono',monospace;",
                            ]),

                        Textarea::make('description')
                            ->label('Deskripsi dan kelengkapan')
                            ->placeholder('Jelaskan kondisi fisik, keaslian, kelengkapan kotak, dan minus jika ada')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                        Hidden::make('slug'),

                        Hidden::make('is_active')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['category', 'media']))
            ->defaultSort('created_at', 'desc')
            ->heading('Inventaris katalog')
            ->description(fn (): string => Product::count().' produk terdaftar di '.Category::count().' kategori')
            ->headerActions([
                Action::make('sort_indicator')
                    ->label('Urutkan: Terbaru')
                    ->link()
                    ->disabled()
                    ->extraAttributes([
                        'style' => 'opacity:1 !important;cursor:default;pointer-events:none;font-size:12px;line-height:16px;font-weight:400;color:#737373;',
                    ]),
            ])
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50])
            ->recordActionsColumnLabel('Aksi')
            ->columns([
                ViewColumn::make('images')
                    ->label('Foto')
                    ->view('filament.tables.columns.thumbnail')
                    ->state(fn (Product $record): ?string => $record->primaryImageUrl())
                    ->width('64px'),

                TextColumn::make('name')
                    ->label('Produk')
                    ->searchable(['name', 'sku'])
                    ->limit(42)
                    ->tooltip(fn (Product $record): string => $record->name)
                    ->description(fn (Product $record): HtmlString => new HtmlString(
                        '<span class="reloo-mono" style="font-family:\'Geist Mono\',monospace;font-size:11px;line-height:16px;color:#737373;">'
                        .e($record->sku)
                        .'</span>'
                    ))
                    ->extraAttributes([
                        'style' => 'max-width:300px;font-size:13px;line-height:20px;font-weight:500;color:#171717;',
                    ]),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->placeholder('-')
                    ->extraAttributes([
                        'style' => 'font-size:13px;line-height:20px;color:#525252;white-space:nowrap;',
                    ]),

                ViewColumn::make('condition')
                    ->label('Grade')
                    ->view('filament.tables.columns.grade-seal'),

                TextColumn::make('price')
                    ->label('Harga')
                    ->formatStateUsing(fn (int $state): string => 'Rp '.number_format($state, 0, ',', '.'))
                    ->extraAttributes([
                        'class' => 'reloo-mono',
                        'style' => "font-family:'Geist Mono',monospace;font-variant-numeric:tabular-nums;font-size:12px;line-height:16px;font-weight:500;color:#171717;white-space:nowrap;",
                    ]),

                ViewColumn::make('stock')
                    ->label('Stok')
                    ->view('filament.tables.columns.stock-unit'),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon(null)
                    ->button()
                    ->color('gray')
                    ->extraAttributes([
                        'class' => 'reloo-btn-secondary',
                        'style' => 'height:32px;padding:0 12px;font-size:12px;font-weight:500;border-radius:8px;background-color:#F4F4F5;color:#171717;border:1px solid #E5E5E7;box-shadow:none;',
                    ]),

                DeleteAction::make()
                    ->label('')
                    ->tooltip('Hapus produk')
                    ->icon(Heroicon::OutlinedTrash)
                    ->iconButton()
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
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
