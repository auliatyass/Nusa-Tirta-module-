<?php

namespace App\Filament\Desa\Resources\PelangganAirResource\Pages;

use App\Filament\Desa\Resources\PelangganAirResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPelangganAir extends EditRecord
{
    protected static string $resource = PelangganAirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
