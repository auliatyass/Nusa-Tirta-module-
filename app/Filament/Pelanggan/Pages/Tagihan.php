<?php
namespace App\Filament\Pelanggan\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\TagihanAir;
use App\Models\PelangganAir;
use App\Models\Meteran;

class Tagihan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pelanggan.pages.tagihan';
    protected static ?string $navigationLabel = 'Tagihan Saya';
    protected static ?string $title = 'Tagihan Saya';
    protected static ?int $navigationSort = 2;
	
    public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'tagihan_saya', $user->tenant_id);
}

    public function getTagihanProperty()
{
    $user = Auth::user();
    return TagihanAir::with(['pencatatan.meteran.tarif'])
        ->where('tenant_id', $user->tenant_id)
        ->where('id_warga', $user->id_warga)
        ->where('STATUS', 'belum_bayar')
        ->orderBy('tahun', 'desc')
        ->orderBy('bulan', 'desc')
        ->get();
}
}