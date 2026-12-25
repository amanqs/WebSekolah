<?php

namespace App\Filament\Resources\EbookCategoryResource\Pages;

use App\Filament\Resources\EbookCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageEbookCategories extends ManageRecords
{
    protected static string $resource = EbookCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Kategori E-Book')
                ->modalHeading('Tambah Kategori E-Book Baru'),
        ];
    }
}
