<?php
namespace App\Filament\Pelanggan\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class Akun extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static string $view = 'filament.pelanggan.pages.akun';
    protected static ?string $navigationLabel = 'Akun Saya';
    protected static ?string $title = 'Akun Saya';
    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'akun_saya', $user->tenant_id);
}

    public function getUserProperty()
    {
        return Auth::user();
    }
}