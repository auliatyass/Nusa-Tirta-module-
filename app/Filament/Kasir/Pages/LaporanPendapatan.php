<?php
namespace App\Filament\Kasir\Pages;

use Filament\Pages\Page;
use App\Models\TagihanAir;
use Illuminate\Support\Facades\Auth;

class LaporanPendapatan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static string $view = 'filament.kasir.pages.laporan-pendapatan';
    protected static ?string $navigationLabel = 'Laporan Pendapatan';
    protected static ?string $title = 'Laporan Pendapatan';
    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
{
    $user = Auth::user();
    if (!$user) return false;
    return \App\Models\MenuPermission::isAllowed($user->role_id, 'laporan_pendapatan', $user->tenant_id);
}

    public string $filterTipe = 'bulan';
    public string $filterTanggal = '';
    public string $filterBulan = '';
    public string $filterTahun = '';

    public function mount(): void
    {
        $this->filterBulan = now()->format('Y-m');
        $this->filterTahun = now()->format('Y');
        $this->filterTanggal = now()->format('Y-m-d');
    }

    public function getLaporanProperty()
    {
        $query = TagihanAir::with([
            'pencatatan.meteran.pelanggan.warga',
        ])
        ->where('tenant_id', Auth::user()->tenant_id)
        ->where('STATUS', 'sudah_bayar');

        if ($this->filterTipe === 'tanggal' && $this->filterTanggal) {
            $query->whereDate('tanggal_tagihan', $this->filterTanggal);
        } elseif ($this->filterTipe === 'bulan' && $this->filterBulan) {
            $parts = explode('-', $this->filterBulan);
            $query->where('tahun', $parts[0])->where('bulan', (int)$parts[1]);
        } elseif ($this->filterTipe === 'tahun' && $this->filterTahun) {
            $query->where('tahun', $this->filterTahun);
        }

        return $query->orderBy('tanggal_tagihan', 'desc')->get();
    }

    public function getTotalPendapatanProperty(): float
    {
        return $this->laporan->sum('total_tagihan');
    }

    public function getNamaKasirProperty(): string
    {
        return Auth::user()->NAME ?? 'Kasir';
    }

    public function getTenantProperty()
    {
        return \App\Models\Tenant::find(Auth::user()->tenant_id);
    }

    public function getLabelFilterProperty(): string
    {
        if ($this->filterTipe === 'tanggal' && $this->filterTanggal) {
            return \Carbon\Carbon::parse($this->filterTanggal)->translatedFormat('d F Y');
        } elseif ($this->filterTipe === 'bulan' && $this->filterBulan) {
            $parts = explode('-', $this->filterBulan);
            return \Carbon\Carbon::create($parts[0], $parts[1])->translatedFormat('F Y');
        } elseif ($this->filterTipe === 'tahun' && $this->filterTahun) {
            return 'Tahun ' . $this->filterTahun;
        }
        return '-';
    }
}