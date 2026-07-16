<?php

namespace App\Filament\Desa\Pages;

use Filament\Pages\Page;
use App\Models\Warga;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ViewWarga extends Page
{
    protected static ?string $navigationIcon = null;
    protected static string $view = 'filament.desa.pages.view-warga';
    protected static bool $shouldRegisterNavigation = false;

    public int $wargaId;
    public ?Warga $warga = null;

    public function mount(): void
    {
        $id = request('id');
        $this->wargaId = $id;
        $this->warga   = Warga::findOrFail($id);
    }

    public function jadikanKasir(): void
    {
        $tenantId    = Auth::user()->tenant_id;
        $kasirRoleId = '8e41623b-4c89-11f1-903d-d8d09008ad8a';

        User::where('tenant_id', $tenantId)->where('role_id', $kasirRoleId)->delete();

        User::create([
            'id'        => Str::uuid(),
            'NAME'      => $this->warga->nama_lengkap,
            'username'  => 'kasir_' . Str::slug(Auth::user()->NAME, '_'),
            'email'     => $this->warga->email ?? 'kasir_' . $tenantId . '@nusaeka.com',
            'PASSWORD'  => Hash::make('123456789'),
            'role_id'   => $kasirRoleId,
            'tenant_id' => $tenantId,
            'is_active' => true,
        ]);

        session()->flash('success', 'Berhasil dijadikan kasir!');
    }

    public function jadikanPetugas(): void
    {
        $tenantId      = Auth::user()->tenant_id;
        $petugasRoleId = '8e417333-4c89-11f1-903d-d8d09008ad8a';

        User::where('tenant_id', $tenantId)->where('role_id', $petugasRoleId)->delete();

        User::create([
            'id'        => Str::uuid(),
            'NAME'      => $this->warga->nama_lengkap,
            'username'  => 'petugas_' . Str::slug(Auth::user()->NAME, '_'),
            'email'     => $this->warga->email ?? 'petugas_' . $tenantId . '@nusaeka.com',
            'PASSWORD'  => Hash::make('123456789'),
            'role_id'   => $petugasRoleId,
            'tenant_id' => $tenantId,
            'is_active' => true,
        ]);

        session()->flash('success', 'Berhasil dijadikan petugas lapangan!');
    }
}