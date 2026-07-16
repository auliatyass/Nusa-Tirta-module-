<?php
namespace App\Filament\Desa\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\MenuPermission;
use Illuminate\Support\Facades\Auth;

class PetugasLapanganPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static string $view = 'filament.desa.pages.petugas-lapangan-page';
    protected static ?string $navigationLabel = 'Petugas Lapangan';
    protected static ?string $title = 'Petugas Lapangan';
    protected static ?string $navigationGroup = 'Manajemen';
protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        if (!$user) return false;
        return MenuPermission::isAllowed($user->role_id, 'info_petugas', $user->tenant_id);
    }

    public function getViewData(): array
    {
        $petugasRoleId = '8e417333-4c89-11f1-903d-d8d09008ad8a';
        $petugas = User::where('tenant_id', Auth::user()->tenant_id)
            ->where('role_id', $petugasRoleId)
            ->first();
        return [
            'petugas' => $petugas,
        ];
    }
}