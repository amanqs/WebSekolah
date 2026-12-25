<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EbookCategoryResource\Pages;
use App\Models\EbookCategory;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class EbookCategoryResource extends Resource
{
    protected static ?string $model = EbookCategory::class;

    protected static ?string $slug = 'kategori-ebook';

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Kategori E-Book';

    protected static ?string $modelLabel = 'Kategori E-Book';

    protected static ?string $pluralModelLabel = 'Kategori E-Book';

    protected static ?string $navigationGroup = 'Pusat Dokumen & E-Library';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasAnyRole(['Super Admin', 'Admin Web']) ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Kategori E-Book')->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                            ->placeholder('Contoh: Sains & Ensiklopedia'),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(EbookCategory::class, 'slug', ignoreRecord: true),
                    ]),

                    Textarea::make('description')
                        ->label('Deskripsi Singkat')
                        ->rows(3)
                        ->placeholder('Keterangan cakupan buku untuk kategori ini'),

                    Grid::make(2)->schema([
                        TextInput::make('order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText('Jika nonaktif, kategori tidak akan muncul di filter publik'),
                    ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->color('gray')
                    ->searchable(),

                TextColumn::make('books_count')
                    ->label('Total E-Book')
                    ->counts('books')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('order', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageEbookCategories::route('/'),
        ];
    }
}
