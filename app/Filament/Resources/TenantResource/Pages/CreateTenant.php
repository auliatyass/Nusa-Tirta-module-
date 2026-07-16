<?php

namespace App\Filament\Resources\TenantResource\Pages;

use App\Filament\Resources\TenantResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    protected function afterCreate(): void
    {
        $tenant = $this->record;

        // Buat username dari nama desa
        $username = 'desa_' . Str::slug($tenant->NAME, '_');

        // Buat akun user untuk desa otomatis
        User::create([
            'id'        => Str::uuid(),
            'NAME'      => $tenant->NAME,
            'username'  => $username,
            'email'     => $tenant->email ?? null,
            'PASSWORD'  => Hash::make('123456789'),
            'role_id'   => 'c4f4c4b8-4c7c-11f1-903d-d8d09008ad8a', // UUID admin_desa
            'tenant_id' => $tenant->id,
            'is_active' => true,
        ]);
    }
}