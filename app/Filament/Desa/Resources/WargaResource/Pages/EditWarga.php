<?php

namespace App\Filament\Desa\Resources\WargaResource\Pages;

use App\Filament\Desa\Resources\WargaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWarga extends EditRecord
{
    protected static string $resource = WargaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
