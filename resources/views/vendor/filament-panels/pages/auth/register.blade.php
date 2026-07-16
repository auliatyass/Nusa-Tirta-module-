<div class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #0369a1 100%); position:relative; overflow:hidden;">
    <style>
        .fi-simple-layout { padding: 0 !important; }
        .fi-simple-page { padding: 0 !important; max-width: 100% !important; }
        .fi-simple-layout > div { padding: 0 !important; }
        .drop {
            position: fixed;
            font-size: 20px;
            opacity: 0;
            animation: falling linear infinite;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes falling {
            0%   { transform: translateY(-60px) rotate(0deg); opacity: 0; }
            10%  { opacity: 0.7; }
            90%  { opacity: 0.7; }
            100% { transform: translateY(110vh) rotate(20deg); opacity: 0; }
        }
        .drop-static {
            position: fixed;
            font-size: 24px;
            opacity: 0.12;
            pointer-events: none;
            z-index: 0;
        }
        .bubble {
            position: fixed;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.15);
            animation: rise linear infinite;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes rise {
            0%   { transform: translateY(110vh) scale(0.3); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.6; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }
        .wave-layer {
            position: fixed;
            bottom: 0; left: -50%;
            width: 200%;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes waveMove {
            0%   { transform: translateX(0); }
            100% { transform: translateX(50%); }
        }
    </style>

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
    <div class="drop-static" style="top:5%;   left:2%;">💧</div>
    <div class="drop-static" style="top:8%;   right:4%; font-size:32px;">💧</div>
    <div class="drop-static" style="top:15%;  left:92%;">💧</div>
    <div class="drop-static" style="top:25%;  left:1%;  font-size:18px;">💧</div>
    <div class="drop-static" style="top:40%;  right:2%; font-size:28px;">💧</div>
    <div class="drop-static" style="top:55%;  left:94%; font-size:20px;">💧</div>
    <div class="drop-static" style="top:70%;  left:2%;  font-size:36px;">💧</div>
    <div class="drop-static" style="top:80%;  right:3%; font-size:22px;">💧</div>
    <div class="drop-static" style="top:90%;  left:5%;  font-size:16px;">💧</div>
    <div class="drop-static" style="top:88%;  right:6%; font-size:30px;">💧</div>
    <div class="drop-static" style="top:12%;  left:50%; font-size:14px;">💧</div>
    <div class="drop-static" style="top:95%;  left:30%; font-size:20px;">💧</div>
    <div class="drop-static" style="top:3%;   left:70%; font-size:26px;">💧</div>

    {{-- WAVE --}}
    <svg class="wave-layer" style="height:120px; animation: waveMove 8s linear infinite;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path fill="rgba(255,255,255,0.05)" d="M0,60 C360,120 1080,0 1440,60 L1440,120 L0,120 Z"/>
    </svg>
    <svg class="wave-layer" style="height:100px; animation: waveMove 12s linear infinite reverse;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 100" preserveAspectRatio="none">
        <path fill="rgba(255,255,255,0.03)" d="M0,50 C480,100 960,0 1440,50 L1440,100 L0,100 Z"/>
    </svg>

    {{-- KONTEN --}}
    <div style="width:100%; max-width:480px; padding:24px; position:relative; z-index:1;">
        <div style="text-align:center; margin-bottom:28px;">
            <div style="font-size:48px; filter:drop-shadow(0 0 20px rgba(56,189,248,0.8));">💧</div>
            <h1 style="margin:10px 0 0 0; font-size:28px; font-weight:900; color:white; letter-spacing:4px; text-transform:uppercase; text-shadow:0 0 30px rgba(56,189,248,0.6);">REGISTER DESA</h1>
            <div style="width:80px; height:3px; background:linear-gradient(90deg, #0ea5e9, #38bdf8); border-radius:2px; margin:10px auto 0;"></div>
        </div>

        <div style="background:rgba(255,255,255,0.97); border-radius:24px; padding:40px 36px; box-shadow:0 30px 60px rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2);">
            <div style="text-align:center; margin-bottom:24px;">
                <h2 style="margin:0; font-size:20px; font-weight:700; color:#0f172a;">Buat Akun Baru ✨</h2>
                <p style="margin:6px 0 0 0; font-size:13px; color:#64748b;">Daftarkan akun Super Admin Nusa Tirta</p>
            </div>

            <x-filament-panels::form wire:submit="register">
                {{ $this->form }}
                <div style="margin-top:20px;">
                    <x-filament::button
                        type="submit"
                        size="lg"
                        style="width:100%; background:linear-gradient(135deg, #0369a1, #0ea5e9); border:none; border-radius:12px; padding:13px; font-size:15px; font-weight:700; box-shadow:0 4px 15px rgba(3,105,161,0.4); letter-spacing:1px;"
                    >
                        DAFTAR SEKARANG →
                    </x-filament::button>
                </div>
            </x-filament-panels::form>

            <div style="text-align:center; margin-top:20px; padding-top:20px; border-top:1px solid #f1f5f9;">
                <span style="font-size:13px; color:#64748b;">Sudah punya akun? </span>
                <a href="{{ filament()->getLoginUrl() }}" style="font-size:13px; color:#0369a1; font-weight:700; text-decoration:none;">Masuk di sini</a>
            </div>
        </div>

        <div style="text-align:center; margin-top:20px;">
            <p style="font-size:12px; color:#7dd3fc; margin:0;">© 2026 Nusa Tirta · Sistem Manajemen Air Bersih Desa</p>
        </div>
    </div>
</div>