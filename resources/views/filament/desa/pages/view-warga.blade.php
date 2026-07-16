<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Warga</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f3f4f6; margin: 0; padding: 24px; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 32px; border: 1px solid #e5e7eb; margin-bottom: 24px; }
        .header { display: flex; align-items: center; gap: 16px; margin-bottom: 24px; }
        .avatar { background: #dcfce7; border-radius: 50%; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; font-size: 28px; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .field { background: #f9fafb; border-radius: 8px; padding: 16px; }
        .field-label { margin: 0 0 4px 0; font-size: 12px; color: #6b7280; }
        .field-value { margin: 0; font-size: 15px; font-weight: 600; color: #111827; }
        .btn { padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-green { background: #16a34a; color: white; }
        .btn-yellow { background: #d97706; color: white; }
        .btn-blue { background: #2563eb; color: white; }
        .btn-back { background: #e5e7eb; color: #374151; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; }
        h2 { margin: 0; font-size: 22px; font-weight: 700; color: #111827; }
        p { margin: 0; font-size: 14px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="container">
        <div style="margin-bottom: 16px;">
            <a href="/desa/wargas" class="btn btn-back">← Kembali</a>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #16a34a; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="header">
                <div class="avatar">👤</div>
                <div>
                    <h2>{{ $warga->nama_lengkap }}</h2>
                    <p>{{ $warga->pekerjaan ?? '-' }}</p>
                </div>
            </div>

            <div class="grid">
                <div class="field">
                    <p class="field-label">NIK</p>
                    <p class="field-value">{{ $warga->nik_enkripsi ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">No. KK</p>
                    <p class="field-value">{{ $warga->no_kk_enkripsi ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Tempat, Tanggal Lahir</p>
                    <p class="field-value">{{ $warga->tempat_lahir ?? '-' }}, {{ $warga->tgl_lahir ? \Carbon\Carbon::parse($warga->tgl_lahir)->format('d M Y') : '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Jenis Kelamin</p>
                    <p class="field-value">{{ $warga->jenis_kelamin ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Agama</p>
                    <p class="field-value">{{ $warga->agama ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Status Pernikahan</p>
                    <p class="field-value">{{ $warga->status_nikah ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Alamat</p>
                    <p class="field-value">{{ $warga->alamat ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Telepon</p>
                    <p class="field-value">{{ $warga->telepon ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Email</p>
                    <p class="field-value">{{ $warga->email ?? '-' }}</p>
                </div>
                <div class="field">
                    <p class="field-label">Status</p>
                    <p class="field-value">{{ $warga->aktif ? 'Aktif' : 'Nonaktif' }}</p>
                </div>
            </div>
        </div>

        <div class="actions">
            <a href="/app/warga/{{ $warga->id }}/edit" class="btn btn-blue"> ✏️ Edit</a>
        </div>
    </div>
</body>
</html>