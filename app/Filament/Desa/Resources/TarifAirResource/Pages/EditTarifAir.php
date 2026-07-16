<?php

namespace App\Filament\Desa\Resources\TarifAirResource\Pages;

use App\Filament\Desa\Resources\TarifAirResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTarifAir extends EditRecord
{
    protected static string $resource = TarifAirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
