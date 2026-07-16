<?php
namespace App\Filament\Petugas\Resources\TarifAirResource\Pages;

use App\Filament\Petugas\Resources\TarifAirResource;
use Filament\Resources\Pages\ListRecords;

class ListTarifAirs extends ListRecords
{
    protected static string $resource = TarifAirResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}