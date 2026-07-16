<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Warga</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f3f4f6; margin: 0; padding: 24px; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 32px; border: 1px solid #e5e7eb; margin-bottom: 24px; }
        h1 { font-size: 22px; font-weight: 700; color: #111827; margin-bottom: 24px; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field.full { grid-column: span 2; }
        label { font-size: 13px; font-weight: 600; color: #374151; }
        input, select { padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box; }
        input:focus, select:focus { outline: none; border-color: #16a34a; }
        .btn { padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; border: none; }
        .btn-green { background: #16a34a; color: white; }
        .btn-back { background: #e5e7eb; color: #374151; text-decoration: none; display: inline-block; }
        .actions { display: flex; gap: 12px; }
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
            <h1>Edit Data Warga</h1>

            <form action="/desa/warga/{{ $warga->id }}/update" method="POST">
    @csrf
                <div class="grid">
                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="{{ $warga->nama_lengkap }}" required>
                    </div>

                    <div class="field">
                        <label>NIK</label>
                        <input type="text" name="nik_enkripsi" value="{{ $warga->nik_enkripsi }}">
                    </div>

                    <div class="field full">
                        <label>Alamat</label>
                        <input type="text" name="alamat" value="{{ $warga->alamat }}">
                    </div>

                    <div class="field">
                        <label>No. KK</label>
                        <input type="text" name="no_kk_enkripsi" value="{{ $warga->no_kk_enkripsi }}">
                    </div>

                    <div class="field">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ $warga->tempat_lahir }}">
                    </div>

                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" value="{{ $warga->tgl_lahir }}">
                    </div>

                    <div class="field">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="Laki-laki" {{ $warga->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $warga->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Agama</label>
                        <select name="agama">
                            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agama)
                                <option value="{{ $agama }}" {{ $warga->agama == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Status Pernikahan</label>
                        <select name="status_nikah">
                            @foreach(['Belum Menikah','Menikah','Cerai Hidup','Cerai Mati'] as $status)
                                <option value="{{ $status }}" {{ $warga->status_nikah == $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan" value="{{ $warga->pekerjaan }}">
                    </div>

                    <div class="field">
                        <label>Telepon</label>
                        <input type="text" name="telepon" value="{{ $warga->telepon }}">
                    </div>

                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ $warga->email }}">
                    </div>

                    <div class="field">
                        <label>Status Aktif</label>
                        <select name="aktif">
                            <option value="1" {{ $warga->aktif ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$warga->aktif ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="actions" style="margin-top: 24px;">
                    <button type="submit" class="btn btn-green">💾 Simpan Perubahan</button>
                    <a href='/app/view-warga?id=' class="btn btn-back">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>