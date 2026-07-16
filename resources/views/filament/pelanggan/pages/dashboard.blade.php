<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; border: 1px solid #e5e7eb; text-align: center; }
        .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .menu-card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; text-align: center; text-decoration: none; transition: all 0.2s; display: block; }
        .menu-card:hover { border-color: #7C3AED; box-shadow: 0 4px 12px rgba(124,58,237,0.15); transform: translateY(-2px); }
    </style>

    {{-- HERO --}}
    <div style="background: linear-gradient(135deg, #4c1d95, #7C3AED, #a78bfa); border-radius: 16px; padding: 36px; color: white; margin-bottom: 24px; position: relative; overflow: hidden;">
        <div style="position:absolute; top:-60px; right:-60px; width:200px; height:200px; background:rgba(255,255,255,0.08); border-radius:50%;"></div>
        <div style="display:flex; align-items:center; gap:20px; position:relative; z-index:1;">
            <div style="background:rgba(255,255,255,0.2); border-radius:50%; width:72px; height:72px; display:flex; align-items:center; justify-content:center; font-size:32px;">
                👤
            </div>
            <div>
                <p style="margin:0; font-size:15px; opacity:0.85;">{{ $this->sapaan }},</p>
                <h1 style="margin:4px 0; font-size:28px; font-weight:700;">{{ $this->namaPelanggan }}</h1>
		<span style="background:rgba(255,255,255,0.2); border-radius:20px; padding:4px 14px; font-size:12px; font-weight:600;">👤 Pelanggan Air</span>
                <p style="margin:4px 0 0 0; font-size:13px; opacity:0.75;">
                    {{ now()->translatedFormat('l, d F Y') }} &nbsp;|&nbsp;
                    Desa: {{ $this->tenant->NAME ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div style="font-size:32px; margin-bottom:8px;">🧾</div>
            <div style="font-size:24px; font-weight:700; color:#7C3AED;">{{ $this->statistik['total'] }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Total Tagihan</div>
        </div>
        <div class="stat-card">
            <div style="font-size:32px; margin-bottom:8px;">✅</div>
            <div style="font-size:24px; font-weight:700; color:#16a34a;">{{ $this->statistik['lunas'] }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Sudah Bayar</div>
        </div>
        <div class="stat-card">
            <div style="font-size:32px; margin-bottom:8px;">⏳</div>
            <div style="font-size:24px; font-weight:700; color:#dc2626;">{{ $this->statistik['belum'] }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Belum Bayar</div>
        </div>
        <div class="stat-card">
            <div style="font-size:32px; margin-bottom:8px;">💵</div>
            <div style="font-size:18px; font-weight:700; color:#1e40af;">Rp {{ number_format($this->statistik['total_bayar'], 0, ',', '.') }}</div>
            <div style="font-size:13px; color:#6b7280; margin-top:4px;">Total Dibayar</div>
        </div>
    </div>

    {{-- INFO METERAN --}}
    @if($this->meteran)
    <div class="card">
        <h3 style="margin:0 0 16px 0; font-size:15px; font-weight:700; color:#111827;">📡 Info Meteran</h3>
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px;">
            <div style="background:#f8fafc; border-radius:8px; padding:14px;">
                <div style="font-size:12px; color:#6b7280; margin-bottom:4px;">Barcode</div>
                <div style="font-weight:700; font-family:monospace; color:#111827;">{{ $this->meteran->barcode }}</div>
            </div>
            <div style="background:#f8fafc; border-radius:8px; padding:14px;">
                <div style="font-size:12px; color:#6b7280; margin-bottom:4px;">Angka Meter</div>
                <div style="font-weight:700; color:#111827;">{{ number_format($this->meteran->angka_meter, 0) }} m³</div>
            </div>
            <div style="background:#f8fafc; border-radius:8px; padding:14px;">
                <div style="font-size:12px; color:#6b7280; margin-bottom:4px;">Golongan</div>
                <div style="font-weight:700; color:#111827;">{{ $this->meteran->tarif->nama_tarif ?? '-' }}</div>
            </div>
        </div>
    </div>
    @endif

    {{-- MENU CEPAT --}}
    <h3 style="font-size:16px; font-weight:700; color:#111827; margin-bottom:12px;">Menu</h3>
    <div class="menu-grid">
        <a href="/pelanggan/tagihan" class="menu-card">
            <div style="font-size:36px; margin-bottom:12px;">🧾</div>
            <div style="font-weight:700; color:#111827; font-size:14px;">Tagihan Saya</div>
            <div style="font-size:12px; color:#6b7280; margin-top:4px;">Lihat tagihan air bulanan</div>
        </a>
        <a href="/pelanggan/riwayat" class="menu-card">
            <div style="font-size:36px; margin-bottom:12px;">📋</div>
            <div style="font-weight:700; color:#111827; font-size:14px;">Riwayat Pembayaran</div>
            <div style="font-size:12px; color:#6b7280; margin-top:4px;">Lihat histori pembayaran</div>
        </a>
        <a href="/pelanggan/akun" class="menu-card">
            <div style="font-size:36px; margin-bottom:12px;">👤</div>
            <div style="font-weight:700; color:#111827; font-size:14px;">Akun Saya</div>
            <div style="font-size:12px; color:#6b7280; margin-top:4px;">Lihat info akun</div>
        </a>
    </div>
</x-filament-panels::page>