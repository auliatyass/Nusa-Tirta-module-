<?php
namespace App\Filament\Kasir\Pages;

use Filament\Pages\Page;
use App\Models\TagihanAir;
use App\Models\Meteran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DetailTunggakan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.kasir.pages.detail-tunggakan';
    protected static ?string $navigationLabel = 'Detail Tunggakan';
    protected static ?string $title = 'Detail Tunggakan';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

public static function getSlug(): string
{
    return 'detail-tunggakan/{idWarga}';
}

    public int $idWarga = 0;

    public function mount(int $idWarga): void
    {
        $this->idWarga = $idWarga;
    }

    public function getTunggakanDetailProperty()
    {
        return TagihanAir::with(['pencatatan.meteran.pelanggan.warga', 'pencatatan.meteran.tarif'])
            ->where('tenant_id', Auth::user()->tenant_id)
            ->where('id_warga', $this->idWarga)
            ->where('STATUS', 'belum_bayar')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();
    }

    public function getNamaWargaProperty(): string
    {
        return $this->tunggakanDetail->first()?->pencatatan?->meteran?->pelanggan?->warga?->nama_lengkap ?? '-';
    }

    public function getTotalSemua(): float
    {
        return $this->tunggakanDetail->sum('total_tagihan');
    }

    public function bayarSatu(int $idTagihan): void
    {
        $tagihan = TagihanAir::where('tenant_id', Auth::user()->tenant_id)
            ->where('id_tagihan', $idTagihan)
            ->first();

        if ($tagihan) {
            $tagihan->update(['STATUS' => 'sudah_bayar']);

            $meteran = $tagihan->pencatatan->meteran ?? null;
            if ($meteran) {
                $sisaBelumBayar = TagihanAir::where('tenant_id', Auth::user()->tenant_id)
                    ->where('STATUS', 'belum_bayar')
                    ->whereHas('pencatatan', fn($q) => $q->where('id_meteran', $meteran->id_meteran))
                    ->count();

                if ($sisaBelumBayar === 0) {
                    $meteran->update(['status_pembayaran' => 'lunas']);
                }
            }

            Session::put('tagihan_dipilih', [$idTagihan]);
            $this->redirect('/kasir/konfirmasi-pembayaran-selesai/' . $idTagihan);
        }
    }

    public function bayarSemua(): void
    {
        $ids = $this->tunggakanDetail->pluck('id_tagihan')->toArray();
        Session::put('tagihan_dipilih', $ids);
        $this->redirect('/kasir/konfirmasi-pembayaran');
    }
}