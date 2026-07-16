<x-filament-panels::page>
    <style>
        .card { background: white; border-radius: 12px; padding: 24px; border: 1px solid #e5e7eb; margin-bottom: 16px; }
        .btn-primary { background: #2563eb; color: white; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-success { background: #16a34a; color: white; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-gray { background: #f1f5f9; color: #374151; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-red { background: #dc2626; color: white; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; }
        .input-field { width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; box-sizing: border-box; }
        .input-field:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .alert-success { background: #dcfce7; border: 1px solid #bbf7d0; color: #15803d; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .tagihan-box { background: #f8fafc; border: 2px solid #2563eb; border-radius: 12px; padding: 24px; }
        .tagihan-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .tagihan-total { display: flex; justify-content: space-between; padding: 12px 0; font-size: 18px; font-weight: 700; color: #2563eb; }
        #qr-reader { border-radius: 12px; overflow: hidden; }
        #qr-reader video { border-radius: 12px; }
    </style>

    {{-- STEP 1: KAMERA SCAN --}}
    @if(!$meteranDitemukan && !$tagihanBerhasil)
        <div class="card">
            <h3 style="margin:0 0 4px 0; font-size:16px; font-weight:700; color:#111827;">📷 Scan QR Meteran</h3>
            <p style="margin:0 0 20px 0; font-size:13px; color:#6b7280;">Arahkan kamera ke QR Code pada meteran air warga</p>

            @if($pesanError)
                <div class="alert-error">⚠️ {{ $pesanError }}</div>
            @endif

            {{-- AREA KAMERA --}}
            <div style="display:flex; justify-content:center; margin-bottom:20px;">
                <div id="qr-reader" style="width:100%; max-width:400px;"></div>
            </div>

            <div id="qr-status" style="text-align:center; font-size:13px; color:#6b7280; margin-bottom:16px;">
                Menunggu kamera...
            </div>

            {{-- INPUT MANUAL --}}
<div style="border-top: 1px solid #e5e7eb; padding-top:16px; margin-top:8px;">
    <p style="font-size:13px; color:#6b7280; margin:0 0 10px 0;">⌨️ Atau input barcode manual (jika kamera error):</p>
    <div style="display:flex; gap:10px;">
        <input type="text"
            wire:model.live="scanResult"
            class="input-field"
            placeholder="Contoh: MTR-8RI8DKZA"
            style="flex:1;"
            wire:keydown.enter="prosesBarcode(scanResult)">
        <button wire:click="prosesBarcode(scanResult)" class="btn-primary">
            🔍 Cari
        </button>
    </div>
</div>
        </div>
    @endif

    {{-- STEP 2: DATA METERAN DITEMUKAN --}}
    @if($meteranDitemukan && !$tagihanBerhasil)
        <div class="card">
            <div class="alert-success">✅ QR Code terbaca: <strong>{{ $scanResult }}</strong></div>

            <h3 style="margin:0 0 16px 0; font-size:16px; font-weight:700; color:#111827;">👤 Data Pelanggan</h3>
            <div style="background:#eff6ff; border-radius:8px; padding:16px; margin-bottom:20px;">
                <div class="info-row"><span style="color:#6b7280;">Nama</span><span style="font-weight:600;">{{ $dataMeteran['nama'] }}</span></div>
                <div class="info-row"><span style="color:#6b7280;">Lokasi</span><span>{{ $dataMeteran['lokasi'] }}</span></div>
                <div class="info-row"><span style="color:#6b7280;">Barcode</span><span style="font-family:monospace;">{{ $dataMeteran['barcode'] }}</span></div>
                <div class="info-row"><span style="color:#6b7280;">Golongan Tarif</span><span>{{ $dataMeteran['tarif'] }}</span></div>
                <div class="info-row"><span style="color:#6b7280;">Angka Meter Awal</span><span style="font-weight:600;">{{ number_format($dataMeteran['angka_meter'], 0) }} m³</span></div>
                <div style="padding:8px 0; font-size:14px; display:flex; justify-content:space-between;">
                    <span style="color:#6b7280;">Status</span>
                    <span style="font-weight:600; color:{{
    $dataMeteran['status'] === 'sudah_bayar' ? '#16a34a' :
    ($dataMeteran['status'] === 'belum_bayar' ? '#dc2626' : '#9ca3af')
}};">
    {{
        $dataMeteran['status'] === 'sudah_bayar' ? '✓ Lunas' :
        ($dataMeteran['status'] === 'belum_bayar' ? '✗ Belum Lunas' : '— Belum Ada')
    }}
</span>
                </div>
            </div>

            @if($pesanError)
                <div class="alert-error">⚠️ {{ $pesanError }}</div>
            @endif

            <h3 style="margin:0 0 12px 0; font-size:16px; font-weight:700; color:#111827;">📝 Input Angka Meter</h3>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:14px; font-weight:600; color:#374151; margin-bottom:6px;">
                    Angka Meter Akhir (m³)
                </label>
                <input type="number"
                    wire:model="meterAkhir"
                    class="input-field"
                    placeholder="Masukkan angka meter saat ini..."
                    min="{{ $dataMeteran['angka_meter'] }}"
                    step="0.01">
                @error('meterAkhir')
                    <p style="color:#dc2626; font-size:13px; margin-top:4px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button wire:click="simpanPencatatan" class="btn-primary">
                    💾 Simpan & Generate Tagihan
                </button>
                <button wire:click="resetScan" class="btn-gray">
                    🔄 Scan Ulang
                </button>
            </div>
        </div>
    @endif

    {{-- STEP 3: TAGIHAN BERHASIL --}}
    @if($tagihanBerhasil)
        <div class="card">
            <div class="alert-success">✅ Tagihan berhasil dibuat!</div>

            <div class="tagihan-box" id="print-area">
                <div style="text-align:center; margin-bottom:16px;">
                    <div style="font-size:20px; font-weight:700; color:#1e40af;">🧾 TAGIHAN AIR</div>
                    <div style="font-size:13px; color:#6b7280;">{{ $dataTagihan['bulan'] }}</div>
                </div>
                <div class="tagihan-row"><span>Nama</span><span>{{ $dataTagihan['nama'] }}</span></div>
                <div class="tagihan-row"><span>Lokasi</span><span>{{ $dataTagihan['lokasi'] }}</span></div>
                <div class="tagihan-row"><span>Barcode</span><span style="font-family:monospace;">{{ $dataTagihan['barcode'] }}</span></div>
                <div class="tagihan-row"><span>Meter Awal</span><span>{{ number_format($dataTagihan['meter_awal'], 0) }} m³</span></div>
                <div class="tagihan-row"><span>Meter Akhir</span><span>{{ number_format($dataTagihan['meter_akhir'], 0) }} m³</span></div>
                <div class="tagihan-row"><span>Pemakaian</span><span>{{ number_format($dataTagihan['pemakaian'], 0) }} m³</span></div>
                <div class="tagihan-row"><span>Harga/m³</span><span>Rp {{ number_format($dataTagihan['harga_per_m3'], 0, ',', '.') }}</span></div>
                <div class="tagihan-row"><span>Biaya Admin</span><span>Rp {{ number_format($dataTagihan['biaya_admin'], 0, ',', '.') }}</span></div>
                <div class="tagihan-total"><span>TOTAL TAGIHAN</span><span>Rp {{ number_format($dataTagihan['total'], 0, ',', '.') }}</span></div>
            </div>

            <div style="display:flex; gap:10px; margin-top:16px; flex-wrap:wrap;">
                <button onclick="window.print()" class="btn-success">🖨️ Cetak Tagihan</button>
                <button wire:click="resetScan" class="btn-gray">📷 Scan Berikutnya</button>
            </div>
        </div>
    @endif

    {{-- SCRIPT KAMERA --}}
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        document.addEventListener('livewire:navigated', initScanner);
        document.addEventListener('DOMContentLoaded', initScanner);

        let scannerStarted = false;

        function initScanner() {
            const readerEl = document.getElementById('qr-reader');
            if (!readerEl || scannerStarted) return;

            scannerStarted = true;
            const html5QrCode = new Html5Qrcode("qr-reader");

            html5QrCode.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 280, height: 280 } },
                (decodedText) => {
                    document.getElementById('qr-status').innerHTML =
                        '<span style="color:#16a34a; font-weight:600;">✅ QR terbaca: ' + decodedText + '</span>';
                    html5QrCode.stop().then(() => {
                        scannerStarted = false;
                        @this.call('prosesBarcode', decodedText);
                    });
                },
                () => {}
            ).then(() => {
                document.getElementById('qr-status').innerHTML = '🟢 Kamera aktif — arahkan ke QR Code';
            }).catch(() => {
                document.getElementById('qr-status').innerHTML =
                    '⚠️ Kamera tidak bisa diakses. Gunakan input manual di bawah.';
                scannerStarted = false;
            });
        }
    </script>

    {{-- Print Style --}}
    <style>
        @media print {
            body * { visibility: hidden; }
            #print-area, #print-area * { visibility: visible; }
            #print-area { position: absolute; left: 0; top: 0; width: 58mm; }
        }
    </style>
</x-filament-panels::page>