<?php
namespace App\Filament\Pelanggan\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Models\TagihanAir;
use App\Models\Meteran;
use App\Models\PelangganAir;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.pelanggan.pages.dashboard';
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

    public function getNamaPelangganProperty(): string
    {
        return Auth::user()->NAME ?? 'Pelanggan';
    }

    public function getTenantProperty()
    {
        return \App\Models\Tenant::find(Auth::user()->tenant_id);
    }

    public function getPelangganProperty()
    {
        return PelangganAir::with(['warga'])
            ->where('tenant_id', Auth::user()->tenant_id)
            ->where('id_warga', Auth::user()->id_warga)
            ->first();
    }

    public function getMeteranProperty()
    {
        $pelanggan = $this->pelanggan;
        if (!$pelanggan) return null;
        return Meteran::with(['tarif'])
            ->where('tenant_id', Auth::user()->tenant_id)
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->first();
    }

    public function getStatistikProperty(): array
    {
        $pelanggan = $this->pelanggan;
        if (!$pelanggan) return ['total' => 0, 'lunas' => 0, 'belum' => 0, 'total_bayar' => 0];

        $meteran = $this->meteran;
        if (!$meteran) return ['total' => 0, 'lunas' => 0, 'belum' => 0, 'total_bayar' => 0];

        $tagihans = TagihanAir::whereHas('pencatatan', fn($q) =>
            $q->where('id_meteran', $meteran->id_meteran))
            ->get();

        return [
            'total'      => $tagihans->count(),
            'lunas'      => $tagihans->where('STATUS', 'sudah_bayar')->count(),
            'belum'      => $tagihans->where('STATUS', 'belum_bayar')->count(),
            'total_bayar'=> $tagihans->where('STATUS', 'sudah_bayar')->sum('total_tagihan'),
        ];
    }
}