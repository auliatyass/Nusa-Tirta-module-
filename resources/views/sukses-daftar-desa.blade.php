<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - Nusa Tirta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 50%, #0ea5e9 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .card { background: white; border-radius: 20px; padding: 48px; max-width: 500px; width: 100%; box-shadow: 0 25px 60px rgba(0,0,0,0.3); text-align: center; }
        .icon { font-size: 64px; margin-bottom: 20px; }
        h1 { font-size: 24px; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .subtitle { font-size: 14px; color: #6b7280; margin-bottom: 32px; }
        .info-box { background: #f0fdf4; border: 2px solid #16a34a; border-radius: 12px; padding: 24px; margin-bottom: 24px; text-align: left; }
        .info-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #dcfce7; font-size: 14px; }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #6b7280; font-weight: 500; }
        .info-value { font-weight: 700; color: #111827; font-family: monospace; font-size: 15px; }
        .warning { background: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #92400e; margin-bottom: 24px; text-align: left; }
        .btn-login { display: block; width: 100%; padding: 14px; background: linear-gradient(135deg, #0369a1, #0ea5e9); color: white; border: none; border-radius: 10px; font-size: 15px; font-weight: 700; cursor: pointer; font-family: 'Poppins', sans-serif; text-decoration: none; transition: all 0.3s; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(3,105,161,0.3); }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">🎉</div>
        <h1>Pendaftaran Berhasil!</h1>
        <p class="subtitle">Desa <strong>{{ session('nama_desa') }}</strong> berhasil didaftarkan ke Nusa Tirta</p>

        <div class="info-box">
            <div style="font-size:13px; font-weight:700; color:#16a34a; margin-bottom:12px; text-transform:uppercase; letter-spacing:1px;">
                🔑 Informasi Login
            </div>
            <div class="info-row">
                <span class="info-label">Username</span>
                <span class="info-value">{{ session('username') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Password</span>
                <span class="info-value">{{ session('password') }}</span>
            </div>
        </div>

        <div class="warning">
            ⚠️ <strong>Simpan informasi ini!</strong> Username dan password di atas digunakan untuk login ke dashboard desa. Jangan bagikan kepada orang lain.
        </div>

        <a href="/admin/login" class="btn-login">🔑 Login Sekarang</a>
    </div>
</body>
</html>