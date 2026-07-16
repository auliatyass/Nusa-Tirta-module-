<?php
namespace App\Filament\Desa\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\MenuPermission;
use Illuminate\Support\Facades\Auth;

class KasirPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static string $view = 'filament.desa.pages.kasir-page';
    protected static ?string $navigationLabel = 'Kasir';
    protected static ?string $title = 'Kasir';
    protected static ?string $navigationGroup = 'Manajemen';
    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        if (!$user) return false;
        return MenuPermission::isAllowed($user->role_id, 'info_kasir', $user->tenant_id);
    }

    public function getViewData(): array
    {
        $kasirRoleId = '8e41623b-4c89-11f1-903d-d8d09008ad8a';
        $kasir = User::where('tenant_id', Auth::user()->tenant_id)
            ->where('role_id', $kasirRoleId)
            ->first();
        return [
            'kasir' => $kasir,
        ];
    }
}