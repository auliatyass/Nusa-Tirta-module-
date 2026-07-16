<?php
namespace App\Filament\Desa\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\TagihanAir;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.desa.pages.dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard';
    protected static ?int $navigationSort = 2;

    public function getViewData(): array
    {
        $tenantId = Auth::user()->tenant_id;
        $tahunIni = now()->year;
        $bulanIni = now()->month;

        // Pendapatan per bulan (sudah_bayar) berdasarkan kolom bulan tagihan
        $pendapatanBulanan = TagihanAir::where('tenant_id', $tenantId)
            ->where('STATUS', 'sudah_bayar')
            ->where('tahun', $tahunIni)
            ->selectRaw('bulan, SUM(total_tagihan) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        $namaBulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                          'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $labels = [];
        $data   = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $namaBulan[$i];
            $data[]   = $pendapatanBulanan->has($i)
                ? (int) $pendapatanBulanan[$i]->total
                : 0;
        }

        // Pendapatan bulan ini
        $pendapatanBulanIni = $pendapatanBulanan->has($bulanIni)
            ? (int) $pendapatanBulanan[$bulanIni]->total
            : 0;

        // Total pendapatan tahun ini
        $totalPendapatanTahunIni = array_sum($data);

        // Belum lunas bulan ini
        $totalBelumLunasBulanIni = TagihanAir::where('tenant_id', $tenantId)
            ->where('STATUS', 'belum_bayar')
            ->where('bulan', $bulanIni)
            ->where('tahun', $tahunIni)
            ->sum('total_tagihan');

        return [
            'user'                    => Auth::user(),
            'desaName'                => Auth::user()->NAME ?? 'Desa',
            'chartLabels'             => json_encode($labels),
            'chartData'               => json_encode($data),
            'tahunIni'                => $tahunIni,
            'bulanIni'                => $namaBulan[$bulanIni],
            'pendapatanBulanIni'      => $pendapatanBulanIni,
            'totalPendapatanTahunIni' => $totalPendapatanTahunIni,
            'totalBelumLunasBulanIni' => $totalBelumLunasBulanIni,
        ];
    }
}