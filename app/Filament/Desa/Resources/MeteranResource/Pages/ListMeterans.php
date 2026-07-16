<?php

namespace App\Filament\Desa\Resources\MeteranResource\Pages;

use App\Filament\Desa\Resources\MeteranResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMeterans extends ListRecords
{
    protected static string $resource = MeteranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
