<x-filament-panels::page>
    <style>
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            text-align: center;
        }
        .menu-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #e5e7eb;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            display: block;
        }
        .menu-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59,130,246,0.15);
            transform: translateY(-2px);
        }
.fi-header-heading {
    font-size: 13px !important;
    line-height: 1.3 !important;
    white-space: nowrap !important;
}
    </style>

    {{-- HERO --}}

    <div style="background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%); border-radius: 16px; padding: 36px; color: white; margin-bottom: 24px; position: relative; overflow: hidden;">
        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            <div style="background:rgba(255,255,255,0.2); border-radius:50%; width:72px; height:72px; display:flex; align-items:center; justify-content:center; font-size:32px; flex-shrink:0;">
                🔧
            </div>
            <div>
                <p style="margin:0; font-size:15px; opacity:0.85;">{{ $this->sapaan }},</p>
                <h1 style="margin:4px 0; font-size:28px; font-weight:700;">{{ $this->namaPetugas }}</h1>
                <p style="margin:4px 0 0 0; font-size:13px; opacity:0.75;">
                    {{ now()->translatedFormat('l, d F Y') }} &nbsp;|&nbsp;
                    Desa: {{ $this->tenant->NAME ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">
        <div class="stat-card">
            <div style="font-size:36px; margin-bottom:8px;">📊</div>
            <div style="font-size:28px; font-weight:700; color:#1e40af;">{{ $this->statistik['total_meteran'] }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Total Meteran</div>
        </div>
        <div class="stat-card">
            <div style="font-size:36px; margin-bottom:8px;">✅</div>
            <div style="font-size:28px; font-weight:700; color:#16a34a;">{{ $this->statistik['sudah_dicatat'] }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Sudah Dicatat Bulan Ini</div>
        </div>
        <div class="stat-card">
            <div style="font-size:36px; margin-bottom:8px;">⏳</div>
            <div style="font-size:28px; font-weight:700; color:#d97706;">{{ $this->statistik['belum_dicatat'] }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Belum Dicatat Bulan Ini</div>
        </div>
    </div>

    {{-- MENU CEPAT DINAMIS --}}
    @php $menus = $this->activeMenus; $menuCount = count($menus); @endphp
    @if($menuCount > 0)
    <h3 style="font-size:16px; font-weight:700; color:#111827; margin-bottom:12px;">Menu Cepat</h3>
    <div style="display: grid; grid-template-columns: repeat({{ $menuCount }}, 1fr); gap: 16px; margin-bottom: 24px;">
        @foreach($menus as $menu)
        <a href="{{ $menu['url'] }}" class="menu-card">
            <div style="font-size:36px; margin-bottom:12px;">{{ $menu['icon'] }}</div>
            <div style="font-weight:700; color:#111827; font-size:14px;">{{ $menu['label'] }}</div>
            <div style="font-size:12px; color:#6b7280; margin-top:4px;">{{ $menu['desc'] }}</div>
        </a>
        @endforeach
    </div>
    @endif

    {{-- INFO TUGAS --}}
    <div style="background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
        <h3 style="margin:0 0 16px 0; font-size:16px; font-weight:700; color:#111827;">📋 Tugas Hari Ini</h3>
        <div style="display:flex; flex-direction:column; gap:10px;">
            <div style="display:flex; align-items:center; gap:12px; padding:12px; background:#f8fafc; border-radius:8px;">
                <span style="font-size:20px;">1️⃣</span>
                <span style="font-size:14px; color:#374151;">Scan QR atau cari meteran warga yang akan dicatat</span>
            </div>
            <div style="display:flex; align-items:center; gap:12px; padding:12px; background:#f8fafc; border-radius:8px;">
                <span style="font-size:20px;">2️⃣</span>
                <span style="font-size:14px; color:#374151;">Input angka meter akhir sesuai yang tertera di meteran fisik</span>
            </div>
            <div style="display:flex; align-items:center; gap:12px; padding:12px; background:#f8fafc; border-radius:8px;">
                <span style="font-size:20px;">3️⃣</span>
                <span style="font-size:14px; color:#374151;">Cetak struk tagihan dan berikan kepada warga</span>
            </div>
        </div>
    </div>

</x-filament-panels::page>