<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['id']       = Str::uuid();
        $data['PASSWORD'] = Hash::make('123456789');
        $data['role_id']  = 'c4f4c4b8-4c7c-11f1-903d-d8d09008ad8a'; // UUID admin_desa
        $data['is_active'] = true;

        return $data;
    }
}