<?php
namespace App\Filament\Kasir\Pages;

use Filament\Pages\Page;
use App\Models\TagihanAir;
use Illuminate\Support\Facades\Auth;

class TunggakanPelanggan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-circle';
    protected static string $view = 'filament.kasir.pages.tunggakan-pelanggan';
    protected static ?string $navigationLabel = 'Tunggakan Pelanggan';
    protected static ?string $title = 'Tunggakan Pelanggan';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getSlug(): string
{
    return 'tunggakan-pelanggan';
}

    public function getTunggakanProperty()
    {
        $tenantId = Auth::user()->tenant_id;

        $tagihans = TagihanAir::with(['pencatatan.meteran.pelanggan.warga'])
            ->where('tenant_id', $tenantId)
            ->where('STATUS', 'belum_bayar')
            ->get()
            ->groupBy('id_warga');

        $result = [];
        foreach ($tagihans as $idWarga => $items) {
            $warga = $items->first()->pencatatan->meteran->pelanggan->warga ?? null;
            $meteran = $items->first()->pencatatan->meteran ?? null;
            if (!$warga) continue;

            $result[] = [
                'id_warga'      => $idWarga,
                'nama'          => $warga->nama_lengkap,
                'nomor_meter'   => $meteran->nomor_meter ?? '-',
                'total_bulan'   => $items->count(),
                'total_tunggakan' => $items->sum('total_tagihan'),
            ];
        }

        return collect($result)->sortByDesc('total_tunggakan')->values();
    }
}