<?php
namespace App\Filament\Desa\Pages;

use Filament\Pages\Page;
use App\Models\MenuPermission;
use Illuminate\Support\Facades\Auth;

class RolePage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static string $view = 'filament.desa.pages.role-page';
    protected static ?string $navigationLabel = 'Role';
    protected static ?string $title = 'Manajemen Role & Akses';
    protected static ?string $navigationGroup = 'Manajemen';
protected static ?int $navigationSort = 4;

    public array $allFeatures = [
        'data_warga'         => ['label' => 'Data Warga',             'icon' => '👥', 'panel' => 'Desa/Petugas'],
        'data_meteran'       => ['label' => 'Data Meteran',           'icon' => '📡', 'panel' => 'Desa/Petugas'],
        'pelanggan_air'      => ['label' => 'Pelanggan Air',          'icon' => '🏠', 'panel' => 'Desa'],
        'tarif_air'          => ['label' => 'Tarif Air',              'icon' => '💲', 'panel' => 'Desa/Petugas'],
        'scan_qr'            => ['label' => 'Scan QR',                'icon' => '📷', 'panel' => 'Petugas'],
        'tagihan_air'        => ['label' => 'Tagihan Air',            'icon' => '🧾', 'panel' => 'Kasir'],
        'riwayat_pembayaran' => ['label' => 'Riwayat Pembayaran',     'icon' => '📋', 'panel' => 'Kasir/Pelanggan'],
        'laporan_pendapatan' => ['label' => 'Laporan Pendapatan',     'icon' => '📊', 'panel' => 'Kasir'],
        'tagihan_saya'       => ['label' => 'Tagihan Saya',           'icon' => '🧾', 'panel' => 'Pelanggan'],
        'akun_saya'          => ['label' => 'Akun Saya',              'icon' => '👤', 'panel' => 'Pelanggan'],
        'info_kasir'         => ['label' => 'Info Kasir',             'icon' => '💰', 'panel' => 'Desa'],
        'info_petugas'       => ['label' => 'Info Petugas Lapangan',  'icon' => '🔧', 'panel' => 'Desa'],
    ];

    public array $roles = [
        'desa' => [
            'role_id' => 'c4f4c4b8-4c7c-11f1-903d-d8d09008ad8a',
            'label'   => 'Admin Desa',
            'icon'    => '🏛️',
            'color'   => '#16A34A',
        ],
        'kasir' => [
            'role_id' => '8e41623b-4c89-11f1-903d-d8d09008ad8a',
            'label'   => 'Kasir',
            'icon'    => '💰',
            'color'   => '#0D9488',
        ],
        'petugas' => [
            'role_id' => '8e417333-4c89-11f1-903d-d8d09008ad8a',
            'label'   => 'Petugas Lapangan',
            'icon'    => '🔧',
            'color'   => '#EA580C',
        ],
        'pelanggan' => [
            'role_id' => '35d64369-5340-11f1-9a3a-d8d09008ad8a',
            'label'   => 'Pelanggan',
            'icon'    => '👤',
            'color'   => '#7C3AED',
        ],
    ];

    public array $rolePermissions = [];

    public function mount(): void
    {
        $this->loadPermissions();
    }

    public function loadPermissions(): void
    {
        $tenantId = Auth::user()->tenant_id;
        foreach ($this->roles as $roleKey => $roleData) {
            $this->rolePermissions[$roleKey] = [];
            $perms = MenuPermission::where('tenant_id', $tenantId)
                ->where('role_id', $roleData['role_id'])
                ->where('is_active', 1)
                ->pluck('menu_key')
                ->toArray();
            $this->rolePermissions[$roleKey] = $perms;
        }
    }

    public function addPermission(string $roleKey, string $menuKey): void
    {
        $tenantId = Auth::user()->tenant_id;
        $roleId   = $this->roles[$roleKey]['role_id'];

        MenuPermission::updateOrCreate(
            [
                'tenant_id' => $tenantId,
                'role_id'   => $roleId,
                'menu_key'  => $menuKey,
            ],
            ['is_active' => 1]
        );

        if (!in_array($menuKey, $this->rolePermissions[$roleKey])) {
            $this->rolePermissions[$roleKey][] = $menuKey;
        }

        \Filament\Notifications\Notification::make()
            ->title('✅ Akses ' . $this->allFeatures[$menuKey]['label'] . ' ditambahkan ke ' . $this->roles[$roleKey]['label'])
            ->success()
            ->duration(2000)
            ->send();

        $this->js("
            document.body.style.transition = 'opacity 0.3s ease';
            document.body.style.opacity = '0';
            setTimeout(() => { window.location.reload(); }, 350);
        ");
    }

    public function removePermission(string $roleKey, string $menuKey): void
    {
        $tenantId = Auth::user()->tenant_id;
        $roleId   = $this->roles[$roleKey]['role_id'];

        MenuPermission::where('tenant_id', $tenantId)
            ->where('role_id', $roleId)
            ->where('menu_key', $menuKey)
            ->update(['is_active' => 0]);

        $this->rolePermissions[$roleKey] = array_values(
            array_filter($this->rolePermissions[$roleKey], fn($k) => $k !== $menuKey)
        );

        \Filament\Notifications\Notification::make()
            ->title('❌ Akses ' . $this->allFeatures[$menuKey]['label'] . ' dinonaktifkan dari ' . $this->roles[$roleKey]['label'])
            ->danger()
            ->duration(2000)
            ->send();

        $this->js("
            document.body.style.transition = 'opacity 0.3s ease';
            document.body.style.opacity = '0';
            setTimeout(() => { window.location.reload(); }, 350);
        ");
    }
}