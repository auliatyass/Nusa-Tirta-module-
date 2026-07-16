<?php

namespace App\Filament\Desa\Resources\PelangganAirResource\Pages;

use App\Filament\Desa\Resources\PelangganAirResource;
use App\Models\User;
use App\Models\Warga;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreatePelangganAir extends CreateRecord
{
    protected static string $resource = PelangganAirResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['tenant_id']       = Auth::user()->tenant_id;
        $data['nomor_pelanggan'] = 'PLG-' . strtoupper(Str::random(6));
        return $data;
    }

    protected function afterCreate(): void
    {
        $pelanggan = $this->record;
        $warga     = Warga::find($pelanggan->id_warga);

        if (!$warga) return;

        // Cek apakah akun sudah ada
        $sudahAda = User::where('id_warga', $warga->id)->exists();
        if ($sudahAda) return;

        // Buat username dari nama warga
        $username = Str::slug($warga->nama_lengkap, '_');

        // Pastikan username unik
        $usernameAsli = $username;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $usernameAsli . '_' . $counter;
            $counter++;
        }

        // Buat akun pelanggan
        User::create([
    'id'        => Str::uuid(),
    'NAME'      => $warga->nama_lengkap,
    'username'  => $username,
    'email'     => $warga->email ?? $username . '@nusaeka.com',
    'password'  => Hash::make('123456789'),
    'PASSWORD'  => Hash::make('123456789'),
    'role_id'   => '35d64369-5340-11f1-9a3a-d8d09008ad8a',
    'tenant_id' => Auth::user()->tenant_id,
    'id_warga'  => $warga->id,
    'is_active' => true,
]);
    }
}