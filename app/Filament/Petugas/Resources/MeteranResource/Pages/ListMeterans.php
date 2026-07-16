<?php
namespace App\Filament\Petugas\Resources\MeteranResource\Pages;

use App\Filament\Petugas\Resources\MeteranResource;
use Filament\Resources\Pages\ListRecords;

class ListMeterans extends ListRecords
{
    protected static string $resource = MeteranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make()
                ->label('Tambah Meteran'),
        ];
    }
}