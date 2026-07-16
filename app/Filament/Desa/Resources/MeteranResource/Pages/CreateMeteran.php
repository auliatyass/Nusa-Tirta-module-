<?php

namespace App\Filament\Desa\Resources\MeteranResource\Pages;

use App\Filament\Desa\Resources\MeteranResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateMeteran extends CreateRecord
{
    protected static string $resource = MeteranResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tenant_id'] = Auth::user()->tenant_id;
        $data['barcode']   = 'MTR-' . strtoupper(Str::random(8));
        return $data;
    }
}