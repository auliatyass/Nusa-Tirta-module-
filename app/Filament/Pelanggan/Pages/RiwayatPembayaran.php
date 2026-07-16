<?php
namespace App\Filament\Pelanggan\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\TagihanAir;

class RiwayatPembayaran extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static string $view = 'filament.pelanggan.pages.riwayat-pembayaran';
    protected static ?string $navigationLabel = 'Riwayat Pembayaran';
    protected static ?string $title = 'Riwayat Pembayaran';
    protected static ?int $navigationSort = 3;
 
    public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'riwayat_pembayaran', $user->tenant_id);
}

    public function getRiwayatProperty()
    {
        $user = Auth::user();
        return TagihanAir::with(['pencatatan.meteran.tarif'])
            ->where('tenant_id', $user->tenant_id)
            ->where('id_warga', $user->id_warga)
            ->where('STATUS', 'sudah_bayar')
            ->orderBy('tanggal_tagihan', 'desc')
            ->get();
    }
}