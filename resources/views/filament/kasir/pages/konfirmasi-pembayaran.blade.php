<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .btn-success { background: #16a34a; color: white; padding: 12px 28px; border-radius: 8px; border: none; cursor: pointer; font-weight: 700; font-size: 15px; }
        .btn-gray { background: #f1f5f9; color: #374151; padding: 12px 24px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-block; }
        .tagihan-item { background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px; margin-bottom: 12px; }
        .row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 14px; }
        .total-box { background: #1e40af; color: white; border-radius: 10px; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; margin-top: 16px; }
        .struk-box { background: #f8fafc; border: 2px solid #16a34a; border-radius: 12px; padding: 24px; }
        .struk-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .struk-total { display: flex; justify-content: space-between; padding: 12px 0; font-size: 18px; font-weight: 700; color: #16a34a; }
    </style>

    @if(!$berhasil)
        {{-- DETAIL TAGIHAN --}}
        <div class="card">
            <h3 style="margin:0 0 16px 0; font-size:16px; font-weight:700; color:#111827;">
                💳 Detail Tagihan yang Akan Dibayar
            </h3>

            @foreach($tagihanList as $i => $t)
                <div class="tagihan-item">
                    <div style="font-weight:700; color:#1e40af; margin-bottom:8px; font-size:15px;">
                        {{ $i + 1 }}. {{ $t['nama'] }} — {{ $t['periode'] }}
                    </div>
                    <div class="row"><span style="color:#6b7280;">Barcode</span><span style="font-family:monospace;">{{ $t['barcode'] }}</span></div>
                    <div class="row"><span style="color:#6b7280;">Meter Awal</span><span>{{ number_format($t['meter_awal'], 0) }} m³</span></div>
                    <div class="row"><span style="color:#6b7280;">Meter Akhir</span><span>{{ number_format($t['meter_akhir'], 0) }} m³</span></div>
                    <div class="row"><span style="color:#6b7280;">Pemakaian</span><span>{{ number_format($t['pemakaian'], 0) }} m³</span></div>
                    <div class="row"><span style="color:#6b7280;">Harga/m³</span><span>Rp {{ number_format($t['harga_per_m3'], 0, ',', '.') }}</span></div>
                    <div class="row"><span style="color:#6b7280;">Biaya Admin</span><span>Rp {{ number_format($t['biaya_admin'], 0, ',', '.') }}</span></div>
                    <div class="row" style="font-weight:700; border-top:1px solid #e5e7eb; padding-top:8px; margin-top:4px;">
                        <span>Subtotal</span>
                        <span style="color:#1e40af;">Rp {{ number_format($t['total'], 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach

            <div class="total-box">
                <span style="font-size:16px; font-weight:600;">TOTAL PEMBAYARAN ({{ count($tagihanList) }} tagihan)</span>
                <span style="font-size:22px; font-weight:700;">Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</span>
            </div>
        </div>

        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <button wire:click="konfirmasiBayar" class="btn-success">
                ✅ Konfirmasi & Bayar Sekarang
            </button>
            <a href="/kasir/tagihan-airs" class="btn-gray">← Batal</a>
        </div>

    @else
        {{-- STRUK BERHASIL --}}
        <div class="card">
            <div style="text-align:center; margin-bottom:20px;">
                <div style="font-size:48px;">✅</div>
                <h3 style="margin:8px 0 4px 0; font-size:20px; font-weight:700; color:#16a34a;">Pembayaran Berhasil!</h3>
                <p style="color:#6b7280; font-size:14px;">{{ now()->translatedFormat('l, d F Y H:i') }}</p>
            </div>

            <div class="struk-box" id="print-area">
                <div style="text-align:center; margin-bottom:16px;">
                    <div style="font-size:18px; font-weight:700; color:#16a34a;">🧾 STRUK PEMBAYARAN AIR</div>
                    <div style="font-size:13px; color:#6b7280;">{{ now()->translatedFormat('d F Y, H:i') }}</div>
                </div>

                @php $nama = $tagihanList[0]['nama'] ?? '-'; @endphp
                <div class="struk-row"><span>Nama Pelanggan</span><span><strong>{{ $nama }}</strong></span></div>
                <div class="struk-row"><span>Jumlah Tagihan</span><span>{{ count($tagihanList) }} bulan</span></div>

                <div style="margin:12px 0 8px 0; font-weight:600; font-size:13px; color:#374151;">Rincian:</div>
                @foreach($tagihanList as $i => $t)
                    <div style="background:#f1f5f9; border-radius:6px; padding:10px 12px; margin-bottom:8px;">
                        <div style="font-weight:700; font-size:13px; color:#1e40af; margin-bottom:4px;">
                            Bulan {{ $t['periode'] }}
                        </div>
                        <div class="struk-row" style="font-size:13px;"><span>Pemakaian</span><span>{{ number_format($t['pemakaian'], 0) }} m³</span></div>
                        <div class="struk-row" style="font-size:13px;"><span>Subtotal</span><span>Rp {{ number_format($t['total'], 0, ',', '.') }}</span></div>
                    </div>
                @endforeach

                <div class="struk-total">
                    <span>TOTAL DIBAYAR</span>
                    <span>Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}</span>
                </div>

                <div style="text-align:center; margin-top:12px;">
                    <span style="background:#dcfce7; color:#16a34a; padding:4px 16px; border-radius:20px; font-size:13px; font-weight:700;">✓ LUNAS</span>
                </div>

                <div style="text-align:center; margin-top:16px; font-size:12px; color:#9ca3af;">
                    Terima kasih telah membayar tepat waktu.<br>
                    Sistem Manajemen Air Bersih Desa
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:16px; flex-wrap:wrap;">
                <button onclick="window.print()" class="btn-success">🖨️ Cetak Struk</button>
                <a href="/kasir/tagihan-airs" class="btn-gray">← Kembali ke Tagihan</a>
            </div>
        </div>
    @endif

    <style>
        @media print {
            body * { visibility: hidden; }
            #print-area, #print-area * { visibility: visible; }
            #print-area { position: absolute; left: 0; top: 0; width: 58mm; }
        }
    </style>
</x-filament-panels::page>