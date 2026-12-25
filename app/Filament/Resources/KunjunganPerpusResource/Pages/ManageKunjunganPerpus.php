<?php

namespace App\Filament\Resources\KunjunganPerpusResource\Pages;

use App\Filament\Resources\KunjunganPerpusResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageKunjunganPerpus extends ManageRecords
{
    protected static string $resource = KunjunganPerpusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Catat Kunjungan Baru')
                ->icon('heroicon-o-plus-circle'),
        ];
    }
}
