<div class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #0369a1 100%); position:relative; overflow:hidden;">
@verbatim
<style>
    .fi-simple-layout { padding: 0 !important; }
    .fi-simple-page { padding: 0 !important; max-width: 100% !important; }
    .fi-simple-layout > div { padding: 0 !important; }

    .drop {
        position: fixed; font-size: 20px; opacity: 0;
        animation: falling linear infinite; pointer-events: none; z-index: 0;
    }
    @keyframes falling {
        0%   { transform: translateY(-60px) rotate(0deg); opacity: 0; }
        10%  { opacity: 0.5; }
        90%  { opacity: 0.5; }
        100% { transform: translateY(110vh) rotate(20deg); opacity: 0; }
    }
    .drop-static { position: fixed; font-size: 24px; opacity: 0.08; pointer-events: none; z-index: 0; }
    .bubble {
        position: fixed; border-radius: 50%;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.12);
        animation: rise linear infinite; pointer-events: none; z-index: 0;
    }
    @keyframes rise {
        0%   { transform: translateY(110vh) scale(0.3); opacity: 0; }
        10%  { opacity: 0.8; }
        90%  { opacity: 0.4; }
        100% { transform: translateY(-10vh) scale(1); opacity: 0; }
    }
    .wave-layer {
        position: fixed; bottom: 0; left: -50%;
        width: 200%; pointer-events: none; z-index: 0;
    }
    @keyframes waveMove {
        0%   { transform: translateX(0); }
        100% { transform: translateX(50%); }
    }

    /* Animasi masuk card */
    @keyframes slideUp {
        from { transform: translateY(40px); opacity: 0; }
        to   { transform: translateY(0);    opacity: 1; }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    .login-card {
        animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .login-header {
        animation: fadeIn 0.8s ease 0.2s forwards;
        opacity: 0;
    }

    /* Glow effect pada input focus */
    .fi-input:focus {
        box-shadow: 0 0 0 3px rgba(56,189,248,0.3) !important;
        border-color: #38bdf8 !important;
    }
</style>
@endverbatim

    {{-- FALLING DROPS --}}
    <div class="drop" style="left:5%;  animation-duration:4s;  animation-delay:0s;   font-size:18px;">💧</div>
    <div class="drop" style="left:10%; animation-duration:6s;  animation-delay:0.5s; font-size:14px;">💧</div>
    <div class="drop" style="left:15%; animation-duration:5s;  animation-delay:1s;   font-size:22px;">💧</div>
    <div class="drop" style="left:20%; animation-duration:7s;  animation-delay:1.5s; font-size:16px;">💧</div>
    <div class="drop" style="left:25%; animation-duration:4.5s;animation-delay:0.8s; font-size:20px;">💧</div>
    <div class="drop" style="left:30%; animation-duration:6s;  animation-delay:2s;   font-size:13px;">💧</div>
    <div class="drop" style="left:35%; animation-duration:5.5s;animation-delay:0.3s; font-size:24px;">💧</div>
    <div class="drop" style="left:40%; animation-duration:4s;  animation-delay:2.5s; font-size:17px;">💧</div>
    <div class="drop" style="left:45%; animation-duration:7s;  animation-delay:1.2s; font-size:19px;">💧</div>
    <div class="drop" style="left:50%; animation-duration:5s;  animation-delay:3s;   font-size:15px;">💧</div>
    <div class="drop" style="left:55%; animation-duration:6.5s;animation-delay:0.7s; font-size:21px;">💧</div>
    <div class="drop" style="left:60%; animation-duration:4.5s;animation-delay:1.8s; font-size:16px;">💧</div>
    <div class="drop" style="left:65%; animation-duration:5s;  animation-delay:2.2s; font-size:23px;">💧</div>
    <div class="drop" style="left:70%; animation-duration:7s;  animation-delay:0.4s; font-size:14px;">💧</div>
    <div class="drop" style="left:75%; animation-duration:4s;  animation-delay:3.5s; font-size:18px;">💧</div>
    <div class="drop" style="left:80%; animation-duration:6s;  animation-delay:1s;   font-size:20px;">💧</div>
    <div class="drop" style="left:85%; animation-duration:5s;  animation-delay:2.8s; font-size:15px;">💧</div>
    <div class="drop" style="left:90%; animation-duration:4.5s;animation-delay:0.6s; font-size:22px;">💧</div>
    <div class="drop" style="left:95%; animation-duration:6s;  animation-delay:1.4s; font-size:17px;">💧</div>
    <div class="drop" style="left:3%;  animation-duration:5.5s;animation-delay:4s;   font-size:13px;">💧</div>
    <div class="drop" style="left:48%; animation-duration:4s;  animation-delay:3.2s; font-size:25px;">💧</div>
    <div class="drop" style="left:72%; animation-duration:7s;  animation-delay:2s;   font-size:16px;">💧</div>

    {{-- BUBBLES --}}
    <div class="bubble" style="width:30px;height:30px;left:8%;  animation-duration:7s; animation-delay:0s;"></div>
    <div class="bubble" style="width:18px;height:18px;left:18%; animation-duration:5s; animation-delay:1s;"></div>
    <div class="bubble" style="width:45px;height:45px;left:28%; animation-duration:9s; animation-delay:2s;"></div>
    <div class="bubble" style="width:22px;height:22px;left:38%; animation-duration:6s; animation-delay:0.5s;"></div>
    <div class="bubble" style="width:35px;height:35px;left:52%; animation-duration:8s; animation-delay:1.5s;"></div>
    <div class="bubble" style="width:15px;height:15px;left:62%; animation-duration:5s; animation-delay:3s;"></div>
    <div class="bubble" style="width:40px;height:40px;left:72%; animation-duration:10s;animation-delay:0.8s;"></div>
    <div class="bubble" style="width:25px;height:25px;left:82%; animation-duration:7s; animation-delay:2s;"></div>
    <div class="bubble" style="width:50px;height:50px;left:92%; animation-duration:11s;animation-delay:1s;"></div>
    <div class="bubble" style="width:20px;height:20px;left:43%; animation-duration:6s; animation-delay:4s;"></div>

    {{-- STATIC DROPS --}}
    <div class="drop-static" style="top:5%;  left:2%;">💧</div>
    <div class="drop-static" style="top:8%;  right:4%; font-size:32px;">💧</div>
    <div class="drop-static" style="top:15%; left:92%;">💧</div>
    <div class="drop-static" style="top:25%; left:1%;  font-size:18px;">💧</div>
    <div class="drop-static" style="top:40%; right:2%; font-size:28px;">💧</div>
    <div class="drop-static" style="top:55%; left:94%; font-size:20px;">💧</div>
    <div class="drop-static" style="top:70%; left:2%;  font-size:36px;">💧</div>
    <div class="drop-static" style="top:80%; right:3%; font-size:22px;">💧</div>
    <div class="drop-static" style="top:12%; left:50%; font-size:14px;">💧</div>
    <div class="drop-static" style="top:3%;  left:70%; font-size:26px;">💧</div>

    {{-- WAVE --}}
    <svg class="wave-layer" style="height:120px; animation: waveMove 8s linear infinite;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path fill="rgba(255,255,255,0.04)" d="M0,60 C360,120 1080,0 1440,60 L1440,120 L0,120 Z"/>
    </svg>
    <svg class="wave-layer" style="height:100px; animation: waveMove 12s linear infinite reverse;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" preserveAspectRatio="none">
        <path fill="rgba(255,255,255,0.02)" d="M0,50 C480,100 960,0 1440,50 L1440,100 L0,100 Z"/>
    </svg>

    {{-- KONTEN --}}
    <div style="width:100%; max-width:420px; padding:24px; position:relative; z-index:1;">

        {{-- HEADER --}}
        <div class="login-header" style="text-align:center; margin-bottom:32px;">
            <div style="
                display: inline-flex; align-items: center; justify-content: center;
                width: 72px; height: 72px;
                background: rgba(255,255,255,0.15);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255,255,255,0.3);
                border-radius: 20px;
                font-size: 36px;
                margin-bottom: 16px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.2);
            ">💧</div>
            <h1 style="margin:0; font-size:13px; font-weight:700; color:rgba(255,255,255,0.6); letter-spacing:6px; text-transform:uppercase;">NUSA TIRTA</h1>
            <div style="margin:10px auto; width:40px; height:2px; background:linear-gradient(90deg, transparent, #38bdf8, transparent); border-radius:2px;"></div>
            <p style="margin:0; font-size:26px; font-weight:800; color:white; letter-spacing:2px;">Selamat Datang</p>
            <p style="margin:6px 0 0 0; font-size:13px; color:rgba(255,255,255,0.6);">Masuk untuk melanjutkan</p>
        </div>

        {{-- CARD --}}
        <div class="login-card" style="
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 24px;
            padding: 36px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.1);
        ">
            <x-filament-panels::form wire:submit="authenticate">
                {{ $this->form }}
                <div style="margin-top:24px;">
                    <x-filament::button
                        type="submit"
                        size="lg"
                        style="
                            width:100%;
                            background: linear-gradient(135deg, #0369a1, #0ea5e9);
                            border: none;
                            border-radius: 14px;
                            padding: 14px;
                            font-size: 15px;
                            font-weight: 700;
                            letter-spacing: 1px;
                            box-shadow: 0 4px 20px rgba(14,165,233,0.4), 0 1px 0 rgba(255,255,255,0.1) inset;
                            transition: all 0.3s;
                        "
                    >
                        MASUK SEKARANG →
                    </x-filament::button>
                </div>
            </x-filament-panels::form>

            @if (filament()->hasRegistration())
                <div style="text-align:center; margin-top:20px; padding-top:20px; border-top:1px solid rgba(255,255,255,0.1);">
                    <span style="font-size:13px; color:rgba(255,255,255,0.5);">Belum punya akun? </span>
                    <a href="{{ filament()->getRegistrationUrl() }}" style="font-size:13px; color:#38bdf8; font-weight:700; text-decoration:none;">Daftar di sini</a>
                </div>
            @endif
        </div>

        {{-- FOOTER --}}
        <div style="text-align:center; margin-top:24px;">
            <a href="/" style="font-size:12px; color:rgba(255,255,255,0.4); text-decoration:none; transition:color 0.2s;"
               onmouseover="this.style.color='rgba(255,255,255,0.8)'"
               onmouseout="this.style.color='rgba(255,255,255,0.4)'">
                ← Kembali ke Beranda
            </a>
            <p style="font-size:11px; color:rgba(255,255,255,0.3); margin:8px 0 0 0;">© 2026 Nusa Tirta · Sistem Manajemen Air Bersih Desa</p>
        </div>
    </div>

    <script>
        // Animasi fade in saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => { document.body.style.opacity = '1'; }, 50);
        });
    </script>
</div>