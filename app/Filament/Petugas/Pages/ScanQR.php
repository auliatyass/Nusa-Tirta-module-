<?php
namespace App\Filament\Petugas\Pages;

use Filament\Pages\Page;
use App\Models\Meteran;
use App\Models\PencatatanMeter;
use App\Models\TagihanAir;
use App\Models\MenuPermission;
use Illuminate\Support\Facades\Auth;

class ScanQR extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-qr-code';
    protected static string $view = 'filament.petugas.pages.scan-q-r';
    protected static ?string $navigationLabel = 'Scan QR';
    protected static ?string $title = 'Scan QR';
    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        if (!$user) return false;
        return MenuPermission::isAllowed($user->role_id, 'scan_qr', $user->tenant_id);
    }

    public string $scanResult = '';
    public string $pesanError = '';
    public bool $meteranDitemukan = false;
    public bool $tagihanBerhasil = false;
    public ?float $meterAkhir = null;
    public array $dataMeteran = [];
    public array $dataTagihan = [];

    public function prosesBarcode(string $barcode): void
    {
        $this->reset(['pesanError', 'meteranDitemukan', 'tagihanBerhasil', 'dataMeteran', 'dataTagihan', 'meterAkhir']);
        $this->scanResult = $barcode;

        $meteran = Meteran::with(['pelanggan.warga', 'tarif'])
            ->where('tenant_id', Auth::user()->tenant_id)
            ->where('barcode', $barcode)
            ->first();

        if (!$meteran) {
            $this->pesanError = 'QR Code tidak dikenali. Meteran tidak ditemukan.';
            return;
        }

        // Cek status bulan berjalan secara dinamis
$bulanIni = now()->month;
$tahunIni = now()->year;

$pencatatanBulanIni = \App\Models\PencatatanMeter::where('id_meteran', $meteran->id_meteran)
    ->where('bulan', $bulanIni)
    ->where('tahun', $tahunIni)
    ->first();

if (!$pencatatanBulanIni) {
    $statusBulanIni = 'belum_ada';
} else {
    $tagihan = \App\Models\TagihanAir::where('id_pencatatan', $pencatatanBulanIni->id_pencatatan)->first();
    $statusBulanIni = $tagihan ? $tagihan->STATUS : 'belum_ada';
}

$this->dataMeteran = [
    'id_meteran'   => $meteran->id_meteran,
    'nama'         => $meteran->pelanggan->warga->nama_lengkap ?? '-',
    'lokasi'       => $meteran->lokasi ?? '-',
    'barcode'      => $meteran->barcode,
    'angka_meter'  => $meteran->angka_meter,
    'tarif'        => $meteran->tarif->nama_tarif ?? '-',
    'harga_per_m3' => $meteran->tarif->harga_per_m3 ?? 0,
    'biaya_admin'  => $meteran->tarif->biaya_admin ?? 0,
    'status'       => $statusBulanIni,
];
$this->meteranDitemukan = true;
    }

    public function simpanPencatatan(): void
    {
        $this->validate([
            'meterAkhir' => 'required|numeric|min:0',
        ], [
            'meterAkhir.required' => 'Angka meter akhir wajib diisi.',
            'meterAkhir.numeric'  => 'Angka meter harus berupa angka.',
            'meterAkhir.min'      => 'Angka meter tidak boleh negatif.',
        ]);

        if ($this->meterAkhir < $this->dataMeteran['angka_meter']) {
            $this->addError('meterAkhir', 'Angka meter akhir tidak boleh lebih kecil dari angka awal (' . $this->dataMeteran['angka_meter'] . ').');
            return;
        }

        $bulan      = now()->month;
        $tahun      = now()->year;
        $meterAwal  = $this->dataMeteran['angka_meter'];
        $pemakaian  = $this->meterAkhir - $meterAwal;
        $harga      = $this->dataMeteran['harga_per_m3'];
        $biayaAdmin = $this->dataMeteran['biaya_admin'];
        $total      = ($pemakaian * $harga) + $biayaAdmin;

        $sudahAda = PencatatanMeter::where('id_meteran', $this->dataMeteran['id_meteran'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->exists();

        if ($sudahAda) {
            $this->pesanError = 'Pencatatan bulan ini sudah ada untuk meteran ini.';
            return;
        }

        $pencatatan = PencatatanMeter::create([
            'tenant_id'   => Auth::user()->tenant_id,
            'id_meteran'  => $this->dataMeteran['id_meteran'],
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'meter_awal'  => $meterAwal,
            'meter_akhir' => $this->meterAkhir,
            'pemakaian'   => $pemakaian,
        ]);

        $meteran = Meteran::find($this->dataMeteran['id_meteran']);
        $meteran->update([
            'angka_meter'       => $this->meterAkhir,
            'status_pembayaran' => 'belum_lunas',
        ]);

        TagihanAir::create([
            'tenant_id'       => Auth::user()->tenant_id,
            'id_pencatatan'   => $pencatatan->id_pencatatan,
            'total_tagihan'   => $total,
            'STATUS'          => 'belum_bayar',
            'id_warga'        => $meteran->pelanggan->warga->id ?? null,
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'tanggal_tagihan' => now(),
        ]);

        $this->dataTagihan = [
            'nama'         => $this->dataMeteran['nama'],
            'lokasi'       => $this->dataMeteran['lokasi'],
            'barcode'      => $this->dataMeteran['barcode'],
            'bulan'        => now()->translatedFormat('F Y'),
            'meter_awal'   => $meterAwal,
            'meter_akhir'  => $this->meterAkhir,
            'pemakaian'    => $pemakaian,
            'harga_per_m3' => $harga,
            'biaya_admin'  => $biayaAdmin,
            'total'        => $total,
        ];

        $this->tagihanBerhasil = true;
        $this->meteranDitemukan = false;
    }

    public function resetScan(): void
    {
        $this->reset(['scanResult', 'pesanError', 'meteranDitemukan', 'tagihanBerhasil', 'dataMeteran', 'dataTagihan', 'meterAkhir']);
    }
}