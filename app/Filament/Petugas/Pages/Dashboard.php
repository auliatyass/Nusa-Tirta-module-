<?php
namespace App\Filament\Petugas\Pages;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuPermission;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.petugas.pages.dashboard';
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

    public function getNamaPetugasProperty(): string
    {
        return Auth::user()->NAME ?? 'Petugas';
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

        $totalMeteran = \App\Models\Meteran::where('tenant_id', $tenantId)->count();
        $sudahDicatat = \App\Models\PencatatanMeter::where('tenant_id', $tenantId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->count();

        return [
            'total_meteran'  => $totalMeteran,
            'sudah_dicatat'  => $sudahDicatat,
            'belum_dicatat'  => $totalMeteran - $sudahDicatat,
        ];
    }

    public function getActiveMenusProperty(): array
    {
        $user = Auth::user();

        $allMenus = [
            'data_warga' => [
                'label' => 'Data Warga',
                'icon'  => '👥',
                'desc'  => 'Lihat daftar warga',
                'url'   => '/petugas/wargas',
            ],
            'data_meteran' => [
                'label' => 'Data Meteran Warga',
                'icon'  => '📡',
                'desc'  => 'Lihat & tambah meteran warga',
                'url'   => '/petugas/meterans',
            ],
            'scan_qr' => [
                'label' => 'Scan QR',
                'icon'  => '📷',
                'desc'  => 'Scan QR code meteran warga',
                'url'   => '/petugas/scan-q-r',
            ],
            'tarif_air' => [
                'label' => 'Tarif Air',
                'icon'  => '💲',
                'desc'  => 'Lihat tarif air yang berlaku',
                'url'   => '/petugas/tarif-airs',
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
}