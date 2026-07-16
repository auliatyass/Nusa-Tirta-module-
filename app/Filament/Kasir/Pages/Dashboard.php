<?php
namespace App\Filament\Kasir\Pages;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\TagihanAir;
use App\Models\MenuPermission;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.kasir.pages.dashboard';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard';
    protected static ?int $navigationSort = 1;

    public function getSapaanProperty(): string
    {
        $jam = now()->hour;
        if ($jam >= 5 && $jam < 12) return '🌤️ Selamat Pagi';
        if ($jam >= 12 && $jam < 15) return '☀️ Selamat Siang';
        if ($jam >= 15 && $jam < 18) return '🌇 Selamat Sore';
        return '🌙 Selamat Malam';
    }

    public function getNamaKasirProperty(): string
    {
        return Auth::user()->NAME ?? 'Kasir';
    }

    public function getTenantProperty()
    {
        return \App\Models\Tenant::find(Auth::user()->tenant_id);
    }

    public function getStatistikProperty(): array
    {
        $tenantId = Auth::user()->tenant_id;
        $bulan    = now()->month;
        $tahun    = now()->year;

        return [
            'total_tagihan'    => TagihanAir::where('tenant_id', $tenantId)->where('bulan', $bulan)->where('tahun', $tahun)->count(),
            'sudah_bayar'      => TagihanAir::where('tenant_id', $tenantId)->where('bulan', $bulan)->where('tahun', $tahun)->where('STATUS', 'sudah_bayar')->count(),
            'belum_bayar'      => TagihanAir::where('tenant_id', $tenantId)->where('bulan', $bulan)->where('tahun', $tahun)->where('STATUS', 'belum_bayar')->count(),
            'total_pendapatan' => TagihanAir::where('tenant_id', $tenantId)->where('bulan', $bulan)->where('tahun', $tahun)->where('STATUS', 'sudah_bayar')->sum('total_tagihan'),
        ];
    }

    public function getActiveMenusProperty(): array
    {
        $user = Auth::user();

        $allMenus = [
            'tagihan_air' => [
                'label' => 'Tagihan Air',
                'icon'  => '🧾',
                'desc'  => 'Kelola dan validasi pembayaran tagihan warga',
                'url'   => '/kasir/tagihan-airs',
            ],
            'riwayat_pembayaran' => [
                'label' => 'Riwayat Pembayaran',
                'icon'  => '📋',
                'desc'  => 'Lihat histori pembayaran warga',
                'url'   => '/kasir/riwayat-pembayarans',
            ],
            'laporan_pendapatan' => [
                'label' => 'Laporan Pendapatan',
                'icon'  => '📊',
                'desc'  => 'Lihat dan cetak laporan pendapatan air',
                'url'   => '/kasir/laporan-pendapatan',
            ],
        ];

        $active = [];
        foreach ($allMenus as $key => $menu) {
            if (MenuPermission::isAllowed($user->role_id, $key, $user->tenant_id)) {
                $active[$key] = $menu;
            }
        }

        return $active;
    }

    public function getActiveStatsProperty(): array
    {
        $user  = Auth::user();
        $stats = [];

        if (MenuPermission::isAllowed($user->role_id, 'tagihan_air', $user->tenant_id)) {
            $stats[] = [
                'icon'  => '🧾',
                'value' => $this->statistik['total_tagihan'],
                'label' => 'Total Tagihan Bulan Ini',
                'link'  => '/kasir/tagihan-airs',
                'link_label' => 'Lihat Semua →',
                'color' => '#d97706',
            ];
            $stats[] = [
                'icon'  => '✅',
                'value' => $this->statistik['sudah_bayar'],
                'label' => 'Sudah Bayar',
                'link'  => '/kasir/riwayat-pembayarans',
                'link_label' => 'Lihat Riwayat →',
                'color' => '#16a34a',
            ];
            $stats[] = [
    'icon'  => '⏳',
    'value' => $this->statistik['belum_bayar'],
    'label' => 'Belum Bayar',
    'link'  => '/kasir/tunggakan-pelanggan',
    'link_label' => 'Lihat Tunggakan →',
    'color' => '#dc2626',
];
        }

        if (MenuPermission::isAllowed($user->role_id, 'laporan_pendapatan', $user->tenant_id)) {
            $stats[] = [
                'icon'       => '💵',
                'value'      => 'Rp ' . number_format($this->statistik['total_pendapatan'], 0, ',', '.'),
                'label'      => 'Total Pendapatan',
                'link'       => '/kasir/laporan-pendapatan',
                'link_label' => 'Lihat Detail →',
                'color'      => '#1e40af',
            ];
        }

        return $stats;
    }
}