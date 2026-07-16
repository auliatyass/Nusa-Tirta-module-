<?php
namespace App\Filament\Kasir\Pages;

use Filament\Pages\Page;
use App\Models\TagihanAir;
use App\Models\Meteran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class KonfirmasiPembayaran extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static string $view = 'filament.kasir.pages.konfirmasi-pembayaran';
    protected static ?string $navigationLabel = 'Konfirmasi Pembayaran';
    protected static ?string $title = 'Konfirmasi Pembayaran';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public array $tagihanList = [];
    public float $totalKeseluruhan = 0;
    public bool $berhasil = false;
    public array $idTagihanBayar = [];

    public function mount(): void
    {
        $ids = Session::get('tagihan_dipilih', []);

        if (empty($ids)) {
            redirect('/kasir/tagihan-airs');
            return;
        }

        $tagihans = TagihanAir::with([
            'pencatatan.meteran.pelanggan.warga',
            'pencatatan.meteran.tarif',
        ])->whereIn('id_tagihan', $ids)
          ->where('tenant_id', Auth::user()->tenant_id)
          ->get();

        $this->idTagihanBayar = $ids;
        $this->totalKeseluruhan = 0;

        foreach ($tagihans as $t) {
            $this->tagihanList[] = [
                'id_tagihan'   => $t->id_tagihan,
                'nama'         => $t->pencatatan->meteran->pelanggan->warga->nama_lengkap ?? '-',
                'barcode'      => $t->pencatatan->meteran->barcode ?? '-',
                'periode'      => \Carbon\Carbon::create($t->tahun, $t->bulan)->translatedFormat('F Y'),
                'meter_awal'   => $t->pencatatan->meter_awal,
                'meter_akhir'  => $t->pencatatan->meter_akhir,
                'pemakaian'    => $t->pencatatan->pemakaian,
                'harga_per_m3' => $t->pencatatan->meteran->tarif->harga_per_m3 ?? 0,
                'biaya_admin'  => $t->pencatatan->meteran->tarif->biaya_admin ?? 0,
                'total'        => $t->total_tagihan,
                'id_meteran'   => $t->pencatatan->meteran->id_meteran ?? null,
            ];
            $this->totalKeseluruhan += $t->total_tagihan;
        }
    }

    public function konfirmasiBayar(): void
    {
        $tagihans = TagihanAir::with(['pencatatan.meteran'])
            ->whereIn('id_tagihan', $this->idTagihanBayar)
            ->where('tenant_id', Auth::user()->tenant_id)
            ->get();

        foreach ($tagihans as $tagihan) {
            $tagihan->update(['STATUS' => 'sudah_bayar']);

            // Update status meteran jadi lunas jika semua tagihan lunas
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
        }

        Session::forget('tagihan_dipilih');
        $this->berhasil = true;
    }
}