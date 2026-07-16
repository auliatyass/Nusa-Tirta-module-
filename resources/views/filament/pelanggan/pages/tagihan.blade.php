<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .badge-lunas { background: #dcfce7; color: #16a34a; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .badge-belum { background: #fee2e2; color: #dc2626; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
	.badge-belum-ada { background: #f1f5f9; color: #9ca3af; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
    </style>

    @forelse($this->tagihan as $t)
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <div>
                    <div style="font-weight:700; font-size:16px; color:#111827;">
                        {{ \Carbon\Carbon::create($t->tahun, $t->bulan)->translatedFormat('F Y') }}
                    </div>
                    <div style="font-size:13px; color:#6b7280; margin-top:2px;">
                        {{ now()->translatedFormat('d M Y', $t->tanggal_tagihan) }}
                    </div>
                </div>
                <span class="{{ $t->STATUS === 'sudah_bayar' ? 'badge-lunas' : 'badge-belum' }}">
    {{ $t->STATUS === 'sudah_bayar' ? '✓ Lunas' : '⏳ Belum Lunas' }}
</span>
            </div>

            <div class="row"><span style="color:#6b7280;">Meter Awal</span><span>{{ number_format($t->pencatatan->meter_awal ?? 0, 0) }} m³</span></div>
            <div class="row"><span style="color:#6b7280;">Meter Akhir</span><span>{{ number_format($t->pencatatan->meter_akhir ?? 0, 0) }} m³</span></div>
            <div class="row"><span style="color:#6b7280;">Pemakaian</span><span>{{ number_format($t->pencatatan->pemakaian ?? 0, 0) }} m³</span></div>
            <div class="row"><span style="color:#6b7280;">Harga/m³</span><span>Rp {{ number_format($t->pencatatan->meteran->tarif->harga_per_m3 ?? 0, 0, ',', '.') }}</span></div>
            <div class="row"><span style="color:#6b7280;">Biaya Admin</span><span>Rp {{ number_format($t->pencatatan->meteran->tarif->biaya_admin ?? 0, 0, ',', '.') }}</span></div>
            <div style="display:flex; justify-content:space-between; padding:12px 0; font-size:16px; font-weight:700; color:#7C3AED;">
                <span>Total Tagihan</span>
                <span>Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}</span>
            </div>
        </div>
    @empty
        <div style="background:white; border-radius:12px; padding:48px; border:1px solid #e5e7eb; text-align:center;">
            <div style="font-size:48px; margin-bottom:12px;">📭</div>
            <p style="color:#6b7280;">Belum ada tagihan.</p>
        </div>
    @endforelse
</x-filament-panels::page>