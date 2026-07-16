<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .row { display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
        .btn-bayar-satu { background: #0D9488; color: white; padding: 6px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: 600; }
        .btn-bayar-semua { background: #16a34a; color: white; padding: 12px 28px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; font-weight: 700; }
        .btn-back { background: #f1f5f9; color: #374151; padding: 12px 24px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block; }
    </style>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <div>
                <h3 style="margin:0; font-size:16px; font-weight:700; color:#111827;">
                    Detail Tunggakan — {{ $this->namaWarga }}
                </h3>
                <p style="margin:4px 0 0 0; font-size:13px; color:#6b7280;">
                    {{ $this->tunggakanDetail->count() }} bulan tunggakan
                </p>
            </div>
            <a href="/kasir/tunggakan-pelanggan" class="btn-back">← Kembali</a>
        </div>

        @forelse($this->tunggakanDetail as $t)
            <div class="row">
                <div style="flex:1;">
                    <div style="font-weight:700; color:#111827; font-size:15px;">
                        {{ \Carbon\Carbon::create($t->tahun, $t->bulan)->translatedFormat('F Y') }}
                    </div>
                    <div style="font-size:12px; color:#6b7280; margin-top:2px;">
                        Pemakaian: {{ number_format($t->pencatatan->pemakaian ?? 0, 0) }} m³
                    </div>
                </div>
                <div style="flex:1; text-align:center;">
                    <span style="font-weight:700; color:#dc2626; font-size:15px;">
                        Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}
                    </span>
                </div>
                <div style="flex:0.5; text-align:right;">
                    <button class="btn-bayar-satu" wire:click="bayarSatu({{ $t->id_tagihan }})">
                        💳 Bayar
                    </button>
                </div>
            </div>
        @empty
            <div style="text-align:center; padding:40px; color:#9ca3af;">
                <div style="font-size:40px; margin-bottom:12px;">✅</div>
                <p>Semua tagihan sudah lunas!</p>
            </div>
        @endforelse

        @if($this->tunggakanDetail->count() > 1)
            <div style="background:#f0fdf4; border-radius:10px; padding:16px 20px; margin-top:16px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="font-size:13px; color:#6b7280;">Total Semua Tunggakan</div>
                    <div style="font-size:20px; font-weight:700; color:#16a34a;">
                        Rp {{ number_format($this->getTotalSemua(), 0, ',', '.') }}
                    </div>
                </div>
                <button class="btn-bayar-semua" wire:click="bayarSemua">
                    💳 Bayar Semua Tunggakan
                </button>
            </div>
        @endif
    </div>
</x-filament-panels::page>