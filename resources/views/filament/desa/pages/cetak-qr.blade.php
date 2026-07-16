<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR - {{ $meteran->barcode }}</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { font-family: 'Arial', sans-serif; background: #f3f4f6; margin: 0; padding: 24px; }
        .container { max-width: 400px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 32px; border: 1px solid #e5e7eb; text-align: center; }
        h2 { font-size: 18px; font-weight: 700; color: #111827; margin-bottom: 4px; }
        p { font-size: 14px; color: #6b7280; margin: 4px 0; }
        .qr-container { margin: 24px auto; display: flex; justify-content: center; }
        .barcode { font-size: 16px; font-weight: 700; color: #111827; margin: 8px 0; letter-spacing: 2px; }
        .btn { padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; background: #16a34a; color: white; margin-top: 16px; }
        .btn-back { background: #e5e7eb; color: #374151; text-decoration: none; display: inline-block; padding: 10px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-right: 8px; }
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print" style="margin-bottom: 16px;">
            <a href="{{ url()->previous() }}" class="btn-back">← Kembali</a>
        </div>

        <div class="card">
            <h2>QR Code Meteran Air</h2>
            <p>{{ $meteran->pelanggan->warga->nama_lengkap ?? '-' }}</p>
            <p>{{ $meteran->lokasi ?? '-' }}</p>
            <p>Golongan: {{ $meteran->tarif->nama_tarif ?? '-' }}</p>

            <div class="qr-container">
                <div id="qrcode"></div>
            </div>

            <div class="barcode">{{ $meteran->barcode }}</div>
            <p style="font-size: 12px; color: #9ca3af;">Scan QR code ini untuk pencatatan meter</p>

            <div class="no-print" style="margin-top: 16px;">
                <button class="btn" onclick="window.print()">🖨️ Cetak QR</button>
            </div>
        </div>
    </div>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: "{{ $meteran->barcode }}",
            width: 200,
            height: 200,
            colorDark: "#000000",
            colorLight: "#ffffff",
        });
    </script>
</body>
</html>