<?php

namespace App\Filament\Resources\PeminjamanBukuResource\Pages;

use App\Filament\Resources\PeminjamanBukuResource;
use App\Models\PeminjamanBuku;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManagePeminjamanBukus extends ManageRecords
{
    protected static string $resource = PeminjamanBukuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Catat Peminjaman Baru')
                ->icon('heroicon-o-plus-circle')
                ->mutateFormDataUsing(function (array $data): array {
                    if (empty($data['kode_transaksi'])) {
                        $data['kode_transaksi'] = PeminjamanBuku::generateKodeTransaksi();
                    }
                    return $data;
                })
                ->after(function (PeminjamanBuku $record) {
                    // Decrement stock if related to a catalog book
                    if ($record->buku && $record->buku->stok_tersedia > 0) {
                        $record->buku->decrement('stok_tersedia');
                    }
                }),
        ];
    }
}
