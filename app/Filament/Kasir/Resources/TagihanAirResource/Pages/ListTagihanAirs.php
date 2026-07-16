<?php
namespace App\Filament\Kasir\Resources\TagihanAirResource\Pages;

use App\Filament\Kasir\Resources\TagihanAirResource;
use Filament\Resources\Pages\ListRecords;

class ListTagihanAirs extends ListRecords
{
    protected static string $resource = TagihanAirResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}