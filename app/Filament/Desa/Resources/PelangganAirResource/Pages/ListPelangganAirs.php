<?php

namespace App\Filament\Desa\Resources\PelangganAirResource\Pages;

use App\Filament\Desa\Resources\PelangganAirResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPelangganAirs extends ListRecords
{
    protected static string $resource = PelangganAirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
