<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftarkan Desa - Nusa Tirta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f8fafc; min-height: 100vh; }
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 60px;
            background: linear-gradient(135deg, #0c4a6e, #0369a1);
            box-shadow: 0 2px 20px rgba(0,0,0,0.2);
        }
        .navbar-brand { font-size: 20px; font-weight: 800; color: white; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .navbar-menu { display: flex; gap: 24px; list-style: none; }
        .navbar-menu a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px; font-weight: 500; transition: color 0.2s; }
        .navbar-menu a:hover { color: white; }
        .hero {
            background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 50%, #0ea5e9 100%);
            padding: 120px 60px 80px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .hero-text h1 { font-size: 42px; font-weight: 800; color: white; line-height: 1.2; margin-bottom: 16px; }
        .hero-text h1 span { color: #bae6fd; }
        .hero-text p { font-size: 16px; color: rgba(255,255,255,0.85); line-height: 1.8; }
        .hero-visual { display: flex; justify-content: center; align-items: center; }
        .hero-icon { font-size: 120px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3)); animation: float 4s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        .main { max-width: 1200px; margin: 0 auto; padding: 60px 40px; }
        .alert-success { background: #dcfce7; color: #16a34a; padding: 16px 20px; border-radius: 10px; margin-bottom: 32px; font-size: 14px; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #dc2626; padding: 16px 20px; border-radius: 10px; margin-bottom: 32px; font-size: 14px; border: 1px solid #fecaca; }
        .form-container { display: flex; flex-direction: column; gap: 32px; max-width: 900px; margin: 0 auto; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.form-row-full { grid-column: 1 / -1; }
        .form-section {
            background: white; border-radius: 16px; padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #e5e7eb;
        }
        .section-title {
            font-size: 13px; font-weight: 700; color: #0369a1;
            text-transform: uppercase; letter-spacing: 1px;
            margin-bottom: 24px; padding-bottom: 12px;
            border-bottom: 2px solid #eff6ff;
        }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        select, input {
            width: 100%; padding: 11px 14px;
            border: 1px solid #d1d5db; border-radius: 10px;
            font-size: 14px; font-family: 'Poppins', sans-serif;
            outline: none; transition: border-color 0.2s; background: white;
        }
        select:focus, input:focus { border-color: #0369a1; box-shadow: 0 0 0 3px rgba(3,105,161,0.15); }
        select:disabled { background: #f9fafb; color: #9ca3af; }
        input[readonly] { background: #f9fafb; color: #374151; }
        .submit-area {
            grid-column: 1; background: white; border-radius: 16px; padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #e5e7eb;
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
        }
        .submit-info { font-size: 14px; color: #6b7280; }
        .submit-info strong { color: #111827; }
        .btn-submit {
            padding: 14px 48px;
            background: linear-gradient(135deg, #0369a1, #0ea5e9);
            color: white; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 700; cursor: pointer;
            font-family: 'Poppins', sans-serif; transition: all 0.3s; white-space: nowrap;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(3,105,161,0.3); }
        .footer { background: #0c4a6e; color: rgba(255,255,255,0.7); text-align: center; padding: 24px; font-size: 13px; margin-top: 60px; }
        .footer span { color: white; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/" class="navbar-brand">💧 Nusa Tirta</a>
        <ul class="navbar-menu">
            <li><a href="/">Beranda</a></li>
            <li><a href="/admin/login">Login</a></li>
        </ul>
    </nav>

    <section class="hero">
        <div class="hero-text">
            <h1>Daftarkan <span>Desa Anda</span> ke Nusa Tirta</h1>
            <p>Isi formulir di bawah ini untuk mendaftarkan desa Anda ke sistem manajemen air bersih Nusa Tirta. Setelah terdaftar, akun admin desa akan otomatis dibuat.</p>
        </div>
        <div class="hero-visual">
            <div class="hero-icon">🏘️</div>
        </div>
    </section>

    <div class="main">

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error">❌ {{ session('error') }}</div>
        @endif

        <form action="{{ route('daftar-desa.store') }}" method="POST">
            @csrf
            <div class="form-container">

                {{-- WILAYAH --}}
<div class="form-section">
    <p class="section-title">📍 Wilayah Desa</p>

    <div class="form-row">
        <div class="form-group">
            <label>Provinsi *</label>
            <select name="province" id="province" required onchange="loadKabupaten()">
                <option value="">-- Pilih Provinsi --</option>
                @foreach(\Laravolt\Indonesia\Models\Province::orderBy('name')->get() as $prov)
                    <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Kabupaten/Kota *</label>
            <select name="regency" id="regency" required disabled onchange="loadKecamatan()">
                <option value="">-- Pilih Kabupaten/Kota --</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Kecamatan *</label>
            <select name="district" id="district" required disabled onchange="loadDesa()">
                <option value="">-- Pilih Kecamatan --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Desa *</label>
            <select name="village_code" id="village" required disabled onchange="generateKode()">
                <option value="">-- Pilih Desa --</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>ID Tenant (Kode Wilayah)</label>
        <input type="text" name="CODE" id="kode_tenant" readonly placeholder="Otomatis terisi setelah pilih desa">
    </div>
</div>

{{-- PENANGGUNG JAWAB --}}
<div class="form-section">
    <p class="section-title">👤 Penanggung Jawab</p>

    <div class="form-row">
        <div class="form-group">
            <label>Nama Penanggung Jawab</label>
            <input type="text" name="village_head_name" placeholder="Nama lengkap penanggung jawab">
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" placeholder="08xxxxxxxxxx">
        </div>
    </div>

    <div class="form-group">
        <label>Email <span style="color:red;">*</span></label>
        <input type="email" name="email" placeholder="email@desa.go.id" required>
    </div>
</div>



                {{-- SUBMIT --}}
                <div class="submit-area">
                    <div class="submit-info">
                        Setelah mendaftar, <strong>username dan password</strong> untuk login akan ditampilkan di layar ini.
                        Simpan informasi tersebut dengan baik.
                    </div>
                    <button type="submit" class="btn-submit">🏘️ Daftarkan Desa</button>
                </div>

            </div>
        </form>
    </div>

    <footer class="footer">
        <p>© 2026 <span>Nusa Tirta</span> — Sistem Manajemen Air Desa. All rights reserved.</p>
    </footer>

    <script>
        function loadKabupaten() {
            const provinceCode = document.getElementById('province').value;
            const regencySelect = document.getElementById('regency');
            const districtSelect = document.getElementById('district');
            const villageSelect = document.getElementById('village');
            regencySelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';
            districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            villageSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
            regencySelect.disabled = true;
            districtSelect.disabled = true;
            villageSelect.disabled = true;
            document.getElementById('kode_tenant').value = '';
            if (!provinceCode) return;
            fetch(`/api/wilayah/kabupaten?province=${provinceCode}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(item => {
                        regencySelect.innerHTML += `<option value="${item.code}">${item.name}</option>`;
                    });
                    regencySelect.disabled = false;
                });
        }

        function loadKecamatan() {
            const regencyCode = document.getElementById('regency').value;
            const districtSelect = document.getElementById('district');
            const villageSelect = document.getElementById('village');
            districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            villageSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
            districtSelect.disabled = true;
            villageSelect.disabled = true;
            document.getElementById('kode_tenant').value = '';
            if (!regencyCode) return;
            fetch(`/api/wilayah/kecamatan?regency=${regencyCode}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(item => {
                        districtSelect.innerHTML += `<option value="${item.code}">${item.name}</option>`;
                    });
                    districtSelect.disabled = false;
                });
        }

        function loadDesa() {
            const districtCode = document.getElementById('district').value;
            const villageSelect = document.getElementById('village');
            villageSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';
            villageSelect.disabled = true;
            document.getElementById('kode_tenant').value = '';
            if (!districtCode) return;
            fetch(`/api/wilayah/desa?district=${districtCode}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(item => {
                        villageSelect.innerHTML += `<option value="${item.code}">${item.name}</option>`;
                    });
                    villageSelect.disabled = false;
                });
        }

        function generateKode() {
            const province = document.getElementById('province').value;
            const regency  = document.getElementById('regency').value;
            const district = document.getElementById('district').value;
            const village  = document.getElementById('village').value;
            if (province && regency && district && village) {
                document.getElementById('kode_tenant').value = province + '.' + regency + '.' + district + '.' + village;
            }
        }
    </script>
</body>
</html>