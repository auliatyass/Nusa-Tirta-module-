<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusa Tirta - Sistem Manajemen Air Desa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 60px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand span {
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            padding: 4px 10px;
        }
        .navbar-menu {
            display: flex;
            gap: 32px;
            list-style: none;
        }
        .navbar-menu a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .navbar-menu a:hover { color: white; }

        /* HERO */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 40%, #0ea5e9 70%, #38bdf8 100%);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='rgba(255,255,255,0.05)' d='M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat bottom;
            background-size: cover;
        }

        /* Animasi gelombang air */
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }
        .wave svg { display: block; }

        /* Bubble animasi */
        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            animation: float 6s infinite ease-in-out;
        }
        .bubble:nth-child(1) { width: 80px; height: 80px; top: 20%; left: 10%; animation-delay: 0s; }
        .bubble:nth-child(2) { width: 120px; height: 120px; top: 60%; left: 5%; animation-delay: 1s; }
        .bubble:nth-child(3) { width: 60px; height: 60px; top: 30%; right: 15%; animation-delay: 2s; }
        .bubble:nth-child(4) { width: 100px; height: 100px; top: 70%; right: 10%; animation-delay: 0.5s; }
        .bubble:nth-child(5) { width: 40px; height: 40px; top: 50%; left: 50%; animation-delay: 1.5s; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        .hero-text h1 {
            font-size: 52px;
            font-weight: 800;
            color: white;
            line-height: 1.2;
            margin-bottom: 20px;
        }
        .hero-text h1 span {
            color: #bae6fd;
        }
        .hero-text p {
            font-size: 16px;
            color: rgba(255,255,255,0.85);
            line-height: 1.8;
            margin-bottom: 36px;
        }
        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        .btn-login {
            padding: 14px 36px;
            background: white;
            color: #0369a1;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        .btn-register {
            padding: 14px 36px;
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.7);
            border-radius: 50px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-register:hover {
            background: rgba(255,255,255,0.15);
            border-color: white;
            transform: translateY(-2px);
        }

        /* Hero illustration */
        .hero-illustration {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .water-icon {
            font-size: 180px;
            animation: float 4s infinite ease-in-out;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
        }

        /* FEATURES */
        .features {
            padding: 100px 60px;
            background: #f8fafc;
            text-align: center;
        }
        .features h2 {
            font-size: 36px;
            font-weight: 700;
            color: #0c4a6e;
            margin-bottom: 12px;
        }
        .features p {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 60px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 36px 28px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 40px rgba(3,105,161,0.15);
        }
        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .feature-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0c4a6e;
            margin-bottom: 12px;
        }
        .feature-card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* FOOTER */
        .footer {
            background: #0c4a6e;
            color: rgba(255,255,255,0.7);
            text-align: center;
            padding: 32px;
            font-size: 14px;
        }
        .footer span { color: white; font-weight: 600; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="navbar-brand">
            💧 <span>Nusa Tirta</span>
        </a>
        <ul class="navbar-menu">
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="{{ url('/admin/login') }}">Login</a></li>
        </ul>
    </nav>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <!-- Bubble animasi -->
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>

        <div class="hero-content">
            <div class="hero-text">
                <h1>Kelola Air Desa <span>Lebih Mudah</span> & Transparan</h1>
                <p>
                    Nusa Tirta adalah sistem informasi manajemen air bersih berbasis desa.
                    Pantau distribusi air, kelola tagihan, dan catat meteran secara digital —
                    semua dalam satu platform yang mudah digunakan.
                </p>
                <div class="hero-buttons">
                    <a href="{{ url('/admin/login') }}" class="btn-login">🔑 Login</a>
                    <a href="{{ url('/daftar-desa') }}" class="btn-register">📝 Daftarkan Desa Anda Disini</a>
                </div>
            </div>
            <div class="hero-illustration">
                <div class="water-icon">💧</div>
            </div>
        </div>

        <div class="wave">
            <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg">
                <path fill="#f8fafc" d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z"/>
            </svg>
        </div>
    </section>

    <!-- FITUR -->
    <section class="features" id="fitur">
        <h2>Fitur Unggulan</h2>
        <p>Semua yang dibutuhkan untuk mengelola air desa dalam satu sistem</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Pencatatan Meteran</h3>
                <p>Catat angka meteran air setiap bulan dengan mudah. Petugas lapangan bisa scan QR code langsung dari lapangan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🧾</div>
                <h3>Tagihan Otomatis</h3>
                <p>Tagihan air dihitung otomatis berdasarkan pemakaian dan golongan tarif. Struk langsung bisa dicetak untuk warga.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Manajemen Pembayaran</h3>
                <p>Kasir dapat mencatat pembayaran warga dan memantau tunggakan dengan mudah dan akurat.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏘️</div>
                <h3>Multi Desa</h3>
                <p>Satu sistem untuk banyak desa. Setiap desa memiliki data dan tampilan yang terpisah dan aman.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Scan QR Code</h3>
                <p>Petugas lapangan cukup scan QR code pada meteran untuk langsung mencatat dan menghasilkan tagihan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📈</div>
                <h3>Monitoring Real-time</h3>
                <p>Admin desa dapat memantau data warga, tagihan, dan pembayaran secara real-time kapan saja.</p>
            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section id="tentang" style="padding: 100px 60px; background: white; text-align: center;">
        <div style="max-width: 700px; margin: 0 auto;">
            <div style="font-size: 64px; margin-bottom: 24px;">🌊</div>
            <h2 style="font-size: 36px; font-weight: 700; color: #0c4a6e; margin-bottom: 16px;">Tentang Nusa Tirta</h2>
            <p style="font-size: 16px; color: #64748b; line-height: 1.8; margin-bottom: 36px;">
                Nusa Tirta hadir sebagai solusi digital untuk pengelolaan air bersih di tingkat desa.
                Dengan teknologi modern yang mudah digunakan, desa dapat mengelola distribusi air
                secara transparan, akuntabel, dan efisien.
            </p>
            <a href="{{ url('/admin/login') }}" class="btn-login" style="display: inline-block;">
                Mulai Sekarang →
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>© 2026 <span>Nusa Tirta</span> — Sistem Manajemen Air Desa. All rights reserved.</p>
    </footer>
	
<!-- PAGE TRANSITION OVERLAY -->
    <div id="page-transition" style="
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #0369a1 100%);
        z-index: 9999;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.5s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 20px;
    ">
        <div style="font-size: 64px; animation: pulse 1s infinite;">💧</div>
        <div style="color: white; font-size: 18px; font-weight: 700; letter-spacing: 4px; text-transform: uppercase; opacity: 0.9;">Nusa Tirta</div>
        <div style="display: flex; gap: 8px; margin-top: 8px;">
            <div style="width: 8px; height: 8px; background: #38bdf8; border-radius: 50%; animation: bounce 0.8s infinite 0s;"></div>
            <div style="width: 8px; height: 8px; background: #38bdf8; border-radius: 50%; animation: bounce 0.8s infinite 0.15s;"></div>
            <div style="width: 8px; height: 8px; background: #38bdf8; border-radius: 50%; animation: bounce 0.8s infinite 0.3s;"></div>
        </div>
        <style>
            @keyframes pulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.15)} }
            @keyframes bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        </style>
    </div>

    <script>
    function goToLogin(e) {
        e.preventDefault();
        const href = e.currentTarget ? e.currentTarget.getAttribute('href') : '/admin/login';
        const overlay = document.getElementById('page-transition');
        overlay.style.pointerEvents = 'all';
        overlay.style.opacity = '1';
        setTimeout(() => {
            window.location.href = href;
        }, 600);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const loginLinks = document.querySelectorAll('a[href*="/admin/login"]');
        loginLinks.forEach(function (el) {
            el.addEventListener('click', goToLogin);
        });

        document.body.style.opacity = '0';
        document.body.style.transition = 'opacity 0.5s ease';
        setTimeout(() => {
            document.body.style.opacity = '1';
        }, 50);
    });
</script>
</body>
</html>