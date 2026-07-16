<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .btn-success { background: #16a34a; color: white; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; }
        .input-field { padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; }
        .input-field:focus { border-color: #2563eb; }
        .filter-btn { padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: 2px solid transparent; }
        .filter-btn.active { background: #2563eb; color: white; border-color: #2563eb; }
        .filter-btn.inactive { background: #f1f5f9; color: #374151; border-color: #e5e7eb; }
        .total-bar { background: #1e40af; color: white; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        .lap-table { width: 100%; border-collapse: collapse; font-size: 14px; border: 1px solid #d1d5db; }
        .lap-table th { background: #f8fafc; padding: 12px 16px; text-align: left; font-weight: 600; color: #374151; border: 1px solid #d1d5db; }
        .lap-table td { padding: 12px 16px; color: #111827; border: 1px solid #d1d5db; }
    </style>

    {{-- FILTER --}}
    <div class="card">
        <h3 style="margin:0 0 16px 0; font-size:15px; font-weight:700; color:#111827;">🔍 Filter Laporan</h3>
        <div style="display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap;">
            <button wire:click="$set('filterTipe', 'tanggal')"
                class="filter-btn {{ $filterTipe === 'tanggal' ? 'active' : 'inactive' }}">
                📅 Per Tanggal
            </button>
            <button wire:click="$set('filterTipe', 'bulan')"
                class="filter-btn {{ $filterTipe === 'bulan' ? 'active' : 'inactive' }}">
                📆 Per Bulan
            </button>
            <button wire:click="$set('filterTipe', 'tahun')"
                class="filter-btn {{ $filterTipe === 'tahun' ? 'active' : 'inactive' }}">
                🗓️ Per Tahun
            </button>
        </div>
        <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            @if($filterTipe === 'tanggal')
                <input type="date" wire:model.live="filterTanggal" class="input-field">
            @elseif($filterTipe === 'bulan')
                <input type="month" wire:model.live="filterBulan" class="input-field">
            @elseif($filterTipe === 'tahun')
                <select wire:model.live="filterTahun" class="input-field">
                    @for($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            @endif
            <button onclick="cetakPDF()" class="btn-success">
                📄 Cetak PDF
            </button>
        </div>
    </div>

    {{-- HASIL LAPORAN --}}
    <div class="card" id="laporan-area">
        <div style="margin-bottom:20px;">
            <div style="font-size:18px; font-weight:700; color:#111827;">📊 Laporan Pendapatan Air Bersih</div>
            <div style="font-size:14px; color:#6b7280; margin-top:4px;">
                Desa: <strong>{{ $this->tenant->NAME ?? '-' }}</strong> &nbsp;|&nbsp;
                Kasir: <strong>{{ $this->namaKasir }}</strong> &nbsp;|&nbsp;
                Periode: <strong>{{ $this->labelFilter }}</strong>
            </div>
        </div>

        @if($this->laporan->count() > 0)
            <div style="overflow-x:auto;">
                <table class="lap-table">
                    <thead>
                        <tr>
                            <th style="width:60px; text-align:center;">No</th>
                            <th>Tanggal</th>
                            <th>Pemasukan</th>
                            <th style="text-align:center;">Total Pemasukan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $grouped = $this->laporan->groupBy(function($t) {
                                return \Carbon\Carbon::parse($t->tanggal_tagihan)->format('Y-m-d');
                            })->sortKeys();
                            $no = 1;
                        @endphp

                        @foreach($grouped as $tanggal => $items)
                            @php
                                $totalHari = $items->sum('total_tagihan');
                                $jumlah    = $items->count();
                            @endphp

                            @foreach($items as $idx => $t)
                                <tr>
                                    <td style="text-align:center;">{{ $no++ }}</td>
                                    <td>{{ \Carbon\Carbon::parse($t->tanggal_tagihan)->translatedFormat('d F Y') }}</td>
                                    <td style="color:#1e40af; font-weight:600;">
                                        Rp {{ number_format($t->total_tagihan, 0, ',', '.') }}
                                    </td>
                                    @if($idx === 0)
                                        <td style="font-weight:700; color:#16a34a; text-align:center; vertical-align:middle; background:#f0fdf4;"
                                            rowspan="{{ $jumlah }}">
                                            Rp {{ number_format($totalHari, 0, ',', '.') }}
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="total-bar" style="margin-top:16px;">
                <span style="font-size:15px; font-weight:600;">Total Pendapatan ({{ $this->laporan->count() }} transaksi)</span>
                <span style="font-size:20px; font-weight:700;">Rp {{ number_format($this->totalPendapatan, 0, ',', '.') }}</span>
            </div>
        @else
            <div style="text-align:center; padding:40px; color:#9ca3af;">
                <div style="font-size:40px; margin-bottom:12px;">📭</div>
                <p>Tidak ada data pendapatan untuk periode ini.</p>
            </div>
        @endif
    </div>

    {{-- SCRIPT CETAK PDF --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function cetakPDF() {
            const element = document.getElementById('laporan-area');
            const opt = {
                margin: 10,
                filename: 'laporan-pendapatan.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>

    <style>
        @media print {
            body * { visibility: hidden; }
            #laporan-area, #laporan-area * { visibility: visible; }
            #laporan-area { position: absolute; left: 0; top: 0; width: 100%; }
        }
    </style>
</x-filament-panels::page>