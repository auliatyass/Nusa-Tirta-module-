<?php

namespace App\Filament\Desa\Resources\MeteranResource\Pages;

use App\Filament\Desa\Resources\MeteranResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMeteran extends EditRecord
{
    protected static string $resource = MeteranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('kembali')
                ->label('← Kembali')
                ->color('gray')
                ->url('/desa/meterans'),

            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return '/desa/meterans';
    }
}