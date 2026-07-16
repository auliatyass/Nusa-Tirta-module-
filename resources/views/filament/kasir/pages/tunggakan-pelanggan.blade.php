<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .table-row { display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s; }
        .table-row:hover { background: #f8fafc; cursor: pointer; }
        .table-header { display: flex; justify-content: space-between; padding: 10px 16px; font-size: 12px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb; }
        .badge-danger { background: #fee2e2; color: #dc2626; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    </style>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <div>
                <h3 style="margin:0; font-size:16px; font-weight:700; color:#111827;">⏳ Daftar Pelanggan Menunggak</h3>
                <p style="margin:4px 0 0 0; font-size:13px; color:#6b7280;">Total {{ $this->tunggakan->count() }} pelanggan memiliki tunggakan</p>
            </div>
            <a href="/kasir/tagihan-airs" style="font-size:13px; color:#6b7280; text-decoration:none;">← Kembali</a>
        </div>

        @if($this->tunggakan->count() > 0)
            <div class="table-header">
                <span style="flex:2;">Nama Pelanggan</span>
                <span style="flex:1.5;">Nomor HP</span>
                <span style="flex:1; text-align:center;">Bulan Nunggak</span>
                <span style="flex:1.5; text-align:right;">Total Tunggakan</span>
                <span style="flex:0.5;"></span>
            </div>

            @foreach($this->tunggakan as $item)
                <div class="table-row" onclick="window.location='/kasir/detail-tunggakan/{{ $item['id_warga'] }}'">
                    <span style="flex:2; font-weight:600; color:#111827;">{{ $item['nama'] }}</span>
                    <span style="flex:1.5; color:#6b7280; font-size:13px;">{{ $item['nomor_meter'] }}</span>
                    <span style="flex:1; text-align:center;">
                        <span class="badge-danger">{{ $item['total_bulan'] }} bulan</span>
                    </span>
                    <span style="flex:1.5; text-align:right; font-weight:700; color:#dc2626;">
                        Rp {{ number_format($item['total_tunggakan'], 0, ',', '.') }}
                    </span>
                    <span style="flex:0.5; text-align:right; color:#6b7280; font-size:13px;">→</span>
                </div>
            @endforeach
        @else
            <div style="text-align:center; padding:40px; color:#9ca3af;">
                <div style="font-size:40px; margin-bottom:12px;">✅</div>
                <p>Semua pelanggan sudah membayar tagihan!</p>
            </div>
        @endif
    </div>
</x-filament-panels::page>