<?php
namespace App\Filament\Kasir\Resources\RiwayatPembayaranResource\Pages;

use App\Filament\Kasir\Resources\RiwayatPembayaranResource;
use Filament\Resources\Pages\ListRecords;

class ListRiwayatPembayarans extends ListRecords
{
    protected static string $resource = RiwayatPembayaranResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}