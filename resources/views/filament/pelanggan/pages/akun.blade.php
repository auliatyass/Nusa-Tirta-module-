<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .info-row { display: flex; justify-content: space-between; padding: 14px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
    </style>

    <div class="card">
        <div style="text-align:center; margin-bottom:28px;">
            <div style="background:linear-gradient(135deg, #4c1d95, #7C3AED); border-radius:50%; width:80px; height:80px; display:flex; align-items:center; justify-content:center; font-size:36px; margin:0 auto 16px;">
                👤
            </div>
            <h2 style="margin:0; font-size:22px; font-weight:700; color:#111827;">{{ $this->user->NAME }}</h2>
            <p style="margin:4px 0 0 0; font-size:13px; color:#6b7280;">Pelanggan Air</p>
        </div>

        <h3 style="margin:0 0 12px 0; font-size:14px; font-weight:700; color:#374151;">📋 Informasi Akun</h3>

        <div class="info-row">
            <span style="color:#6b7280;">Username</span>
            <span style="font-weight:600; color:#111827; font-family:monospace;">{{ $this->user->username }}</span>
        </div>
        <div class="info-row">
            <span style="color:#6b7280;">Password</span>
            <span style="font-weight:600; color:#111827; font-family:monospace;">123456789</span>
        </div>
        <div class="info-row">
            <span style="color:#6b7280;">Email</span>
            <span style="font-weight:600; color:#111827;">{{ $this->user->email ?? '-' }}</span>
        </div>
        <div style="padding:14px 0; font-size:14px; display:flex; justify-content:space-between;">
            <span style="color:#6b7280;">Status</span>
            <span style="background:#dcfce7; color:#16a34a; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700;">✓ Aktif</span>
        </div>

        <div style="background:#fef3c7; border-radius:8px; padding:14px; margin-top:16px; font-size:13px; color:#92400e;">
            ⚠️ <strong>Catatan:</strong> Simpan username dan password ini dengan baik. Jika lupa password, hubungi admin desa untuk reset.
        </div>
    </div>
</x-filament-panels::page>