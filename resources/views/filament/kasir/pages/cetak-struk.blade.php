<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #f3f4f6; margin: 0; padding: 24px; }
        .container { max-width: 400px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 32px; border: 1px solid #e5e7eb; }
        .title { text-align: center; font-size: 18px; font-weight: 700; color: #111827; margin-bottom: 4px; }
        .subtitle { text-align: center; font-size: 13px; color: #6b7280; margin-bottom: 20px; }
        .divider { border: none; border-top: 1px dashed #e5e7eb; margin: 16px 0; }
        .row { display: flex; justify-content: space-between; font-size: 14px; padding: 6px 0; }
        .row-label { color: #6b7280; }
        .row-value { font-weight: 600; color: #111827; text-align: right; }
        .total-row { display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; padding: 10px 0; border-top: 2px solid #111827; margin-top: 8px; }
        .badge-lunas { background: #dcfce7; color: #16a34a; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .btn { padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; background: #16a34a; color: white; margin-top: 16px; }
        .btn-back { background: #e5e7eb; color: #374151; text-decoration: none; display: inline-block; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-right: 8px; }
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
            .card { border: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print" style="margin-bottom:16px;">
            <a href="javascript:history.back()" class="btn-back">← Kembali</a>
        </div>
        <div class="card">
            <div class="title">🧾 STRUK PEMBAYARAN AIR</div>
            <div class="subtitle">{{ now()->translatedFormat('l, d F Y H:i') }}</div>

            <hr class="divider">

            <div class="row">
                <span class="row-label">Nama</span>
                <span class="row-value">{{ $tagihan->pencatatan->meteran->pelanggan->warga->nama_lengkap ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="row-label">Barcode</span>
                <span class="row-value" style="font-family:monospace;">{{ $tagihan->pencatatan->meteran->barcode ?? '-' }}</span>
            </div>
            <div class="row">
                <span class="row-label">Periode</span>
                <span class="row-value">
                    {{ \Carbon\Carbon::create($tagihan->tahun, $tagihan->bulan)->translatedFormat('F Y') }}
                </span>
            </div>

            <hr class="divider">

            <div class="row">
                <span class="row-label">Meter Awal</span>
                <span class="row-value">{{ number_format($tagihan->pencatatan->meter_awal, 0) }} m³</span>
            </div>
            <div class="row">
                <span class="row-label">Meter Akhir</span>
                <span class="row-value">{{ number_format($tagihan->pencatatan->meter_akhir, 0) }} m³</span>
            </div>
            <div class="row">
                <span class="row-label">Pemakaian</span>
                <span class="row-value">{{ number_format($tagihan->pencatatan->pemakaian, 0) }} m³</span>
            </div>
            <div class="row">
                <span class="row-label">Harga/m³</span>
                <span class="row-value">Rp {{ number_format($tagihan->pencatatan->meteran->tarif->harga_per_m3 ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="row">
                <span class="row-label">Biaya Admin</span>
                <span class="row-value">Rp {{ number_format($tagihan->pencatatan->meteran->tarif->biaya_admin ?? 0, 0, ',', '.') }}</span>
            </div>

            <div class="total-row">
                <span>TOTAL</span>
                <span>Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</span>
            </div>

            <div style="text-align:center; margin-top:16px;">
                <span class="badge-lunas">✓ LUNAS</span>
            </div>

            <hr class="divider">
            <div style="text-align:center; font-size:12px; color:#9ca3af;">
                Terima kasih telah membayar tepat waktu.<br>
                Sistem Manajemen Air Bersih Desa
            </div>

            <div class="no-print" style="text-align:center; margin-top:16px;">
                <button class="btn" onclick="window.print()">🖨️ Cetak Struk</button>
            </div>
        </div>
    </div>
</body>
</html>