@extends('layouts.guest.app')

@section('title', 'Login')

@section('content')

{{-- LOGIC DAUN (PHP) --}}
@php
    $leaves = [];
    for ($i = 0; $i < 20; $i++) {
        // Warna daun campur (Hijau tua, muda, kuning, dan putih transparan)
        $colors = ['#1B5E20', '#4CAF50', '#81C784', '#FFD54F', 'rgba(0,0,0,0.1)']; 
        $leaves[] = [
            'color' => $colors[array_rand($colors)],
            'left' => rand(0, 100) . '%', // Sebar daun dari 0% sampai 100% lebar layar
            'duration' => rand(10, 25) . 's',
            'delay' => '-' . rand(0, 20) . 's',
            'size' => rand(15, 30) . 'px',
        ];
    }
@endphp

<style>
    /* 1. HACK LAYOUT: Paksa Full Screen & Hilangkan Padding Bawaan */
    main { padding: 0 !important; margin: 0 !important; }
    body { overflow-x: hidden; } /* Cegah scroll samping */

    /* 2. WRAPPER UTAMA (Fixed Position untuk atasi "Gantung") */
    .login-fullscreen-wrapper {
        position: fixed; /* Kunci layar */
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: 100; /* Di atas navbar/footer bawaan jika perlu, atau sesuaikan */
        background: var(--bg-body); /* Ikuti tema dark/light */
        display: flex;
    }

    /* 3. DAUN JATUH (GLOBAL LAYER) */
    .global-leaves-container {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        pointer-events: none; z-index: 10; overflow: hidden;
    }

    /* 4. SISI KIRI (BRANDING HIJAU) */
    .left-panel {
        background: radial-gradient(circle at top right, #4CAF50, #1B5E20);
        position: relative;
        display: flex; flex-direction: column;
        justify-content: center; align-items: center;
        overflow: hidden;
    }
    /* Pattern halus di kiri */
    .pattern-overlay {
        position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 30px 30px; opacity: 0.3; z-index: 1;
    }

    /* 5. SISI KANAN (FORM LOGIN TANPA CARD) */
    .right-panel {
        position: relative;
        display: flex; flex-direction: column;
        justify-content: center; align-items: center;
        background: var(--bg-body); /* Dasar putih/hitam */
        z-index: 5;
    }

    /* Blob Hijau di Kanan */
    .ambient-glow {
        position: absolute; width: 400px; height: 400px;
        background: var(--accent-green);
        filter: blur(120px); opacity: 0.15;
        border-radius: 50%; z-index: 1;
    }
    .glow-top { top: -100px; right: -100px; }
    .glow-bottom { bottom: -100px; left: -100px; }

    /* FORM WRAPPER (MENGGANTIKAN .glass-form-card) */
    .form-wrapper-clean {
        width: 100%; 
        max-width: 520px; /* Lebar yang sudah disepakati */
        padding: 40px;
        position: relative; 
        z-index: 20;
    }

    /* HAPUS: .glass-form-card (sudah tidak dipakai) */

    /* INPUT FIELD GLASS */
    .form-control-glass {
        /* Sedikit efek glassy pada input field */
        background: rgba(255,255,255,0.5) !important;
        backdrop-filter: blur(5px);
        border: 1px solid transparent; border-radius: 12px; height: 52px;
        transition: 0.3s;
    }
    [data-theme="dark"] .form-control-glass {
        background: rgba(0,0,0,0.3) !important; color: var(--text-main);
    }
    .form-control-glass:focus {
        background: var(--bg-body) !important;
        border-color: var(--accent-green);
        box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.2);
    }

    /* BUTTONS */
    .btn-sawit {
        background: linear-gradient(135deg, #2E7D32, #66BB6A);
        border: none; color: white;
        box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3);
    }
    .btn-sawit:hover {
        transform: translateY(-2px); box-shadow: 0 8px 25px rgba(46, 125, 50, 0.5); color: white;
    }

    /* ANIMATIONS */
    .animate-up { animation: fadeInUp 0.8s ease-out forwards; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fall {
        0% { transform: translateY(-10vh) rotate(0deg); opacity: 0; }
        10% { opacity: 0.8; }
        100% { transform: translateY(110vh) rotate(360deg); opacity: 0; }
    }
    
    /* PERBAIKAN NAVIGASI DI KANAN */
    .nav-logo-login {
        display: none !important; /* Default tersembunyi */
        align-items: center;
        margin-bottom: 30px;
    }
    @media (min-width: 992px) {
        .nav-logo-login {
            display: flex !important; /* Tampilkan di layar besar (lg ke atas) */
        }
    }
</style>

{{-- WRAPPER UTAMA (FULL SCREEN TANPA GAP) --}}
<div class="login-fullscreen-wrapper row g-0">

    {{-- LAYER DAUN GLOBAL (Melayang di atas background kiri & kanan) --}}
    <div class="global-leaves-container">
        @foreach($leaves as $leaf)
            <div class="position-absolute" style="
                color: {{ $leaf['color'] }};
                left: {{ $leaf['left'] }};
                top: -10%;
                font-size: {{ $leaf['size'] }};
                animation: fall {{ $leaf['duration'] }} linear infinite;
                animation-delay: {{ $leaf['delay'] }};
                opacity: 0.6;
                text-shadow: 0 2px 5px rgba(0,0,0,0.1);
            "><i class="fas fa-leaf"></i></div>
        @endforeach
    </div>

    {{-- KOLOM KIRI (BRANDING) --}}
    <div class="col-lg-6 d-none d-lg-flex left-panel text-white">
        <div class="pattern-overlay"></div>
        
        <div class="position-relative z-2 text-center px-5 animate-up">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-4" 
                 style="background: rgba(255,255,255,0.15); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.2);">
                <i class="fas fa-seedling text-warning"></i> 
                <span class="small fw-bold ls-1">SMART PLANTATION SYSTEM</span>
            </div>
            
            <h1 class="display-4 fw-bold mb-3">Selamat Datang.</h1>
            <p class="fs-5 opacity-75 mb-5 fw-light">
                Kelola hasil panen dengan presisi dan teknologi modern bersama {{ $appSetting->app_name ?? 'SawitKu' }}.
            </p>

            {{-- MASKOT --}}
            <div class="mascot-stage floating-slow" style="transform: scale(1.3);">
                <div class="mascot-body-smart">
                    <div class="antenna"></div>
                    <div class="face-visor">
                        <div class="eye-pixel left"></div>
                        <div class="eye-pixel right"></div>
                        <div class="mouth-line"></div>
                    </div>
                    <div class="body-shell">
                        <div class="core-light"></div>
                    </div>
                    <div class="hand-smart left"></div>
                    <div class="hand-smart right"></div>
                </div>
                <div class="platform-shadow"></div>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN (FORM LOGIN TANPA CARD) --}}
    <div class="col-lg-6 col-12 right-panel px-4">
        
        {{-- Ambient Glow (Bola Cahaya Hijau di background putih/hitam) --}}
        <div class="ambient-glow glow-top"></div>
        <div class="ambient-glow glow-bottom"></div>

        <div class="form-wrapper-clean animate-up" style="animation-delay: 0.2s;">
            
            {{-- LOGO & NAMA APLIKASI DI KANAN ATAS --}}
            <div class="nav-logo-login"> 
                
                {{-- LOGO DINAMIS --}}
                @if(isset($appSetting) && $appSetting->logo)
                    <div class="d-flex align-items-center justify-content-center rounded-circle overflow-hidden me-3" 
                         style="width: 45px; height: 45px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <img src="{{ asset('storage/' . $appSetting->logo) }}" alt="Logo" 
                             style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    </div>
                @else
                    <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle me-3" style="width: 45px; height: 45px;">
                        <i class="fas fa-seedling fa-lg"></i>
                    </div>
                @endif
                
                <span class="fs-5 fw-bold text-adaptive-primary">{{ $appSetting->app_name ?? 'SawitKu' }}</span>
            </div>
            
            {{-- Header Mobile --}}
            <div class="d-lg-none text-center mb-4">
                <i class="fas fa-seedling fa-3x text-success mb-2"></i>
                <h3 class="fw-bold">{{ $appSetting->app_name ?? 'SawitKu' }}</h3>
            </div>

            <div class="mb-4">
                <h2 class="fw-bold mb-1">Masuk Akun</h2>
                <p class="text-muted small">Silakan login untuk melanjutkan.</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4 d-flex align-items-center rounded-3">
                    <i class="fas fa-exclamation-circle fs-5 me-3"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control form-control-glass" id="emailInput" placeholder="Email" value="{{ old('email') }}" required>
                    <label for="emailInput" class="text-secondary">Alamat Email</label>
                </div>

                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control form-control-glass" id="passInput" placeholder="Password" required>
                    <label for="passInput" class="text-secondary">Kata Sandi</label>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" style="cursor: pointer;">
                        <label class="form-check-label text-muted small" for="remember" style="cursor: pointer;">Ingat Saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="small fw-bold text-success text-decoration-none hover-underline">Lupa Password?</a>
                </div>

                <button type="submit" class="btn btn-sawit w-100 py-3 mb-4 fw-bold rounded-pill">
                    MASUK DASHBOARD <i class="fas fa-arrow-right ms-2"></i>
                </button>

                <div class="position-relative text-center mb-4">
                    <hr class="border-secondary opacity-25">
                    <span class="position-absolute top-50 start-50 translate-middle px-3 text-muted small fw-bold" 
                            style="background: transparent; font-size: 0.7rem; backdrop-filter: blur(5px);">ATAU</span>
                </div>

                <a href="{{ route('redirect.google') }}" class="btn w-100 py-3 mb-4 rounded-pill d-flex align-items-center justify-content-center gap-2"
                    style="border: 1px solid var(--border-soft-color); color: var(--text-main); background: transparent; transition: 0.3s;"
                    onmouseover="this.style.background='rgba(128,128,128,0.1)'"
                    onmouseout="this.style.background='transparent'">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" width="20">
                    <span class="fw-semibold">Google Account</span>
                </a>

                <p class="text-center text-muted small mb-0">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Daftar Sekarang</a>
                </p>
            </form>
        </div>
    </div>
</div>

{{-- CSS MASKOT (TETAP SAMA) --}}
<style>
    .mascot-stage { position: relative; width: 140px; height: 140px; margin: 0 auto; z-index: 5; }
    .floating-slow { animation: float 6s ease-in-out infinite; }
    .mascot-body-smart {
        width: 90px; height: 110px; position: absolute; left: 50%; bottom: 20px;
        transform: translateX(-50%); border-radius: 40% 40% 45% 45%;
        background: #f0f0f0; box-shadow: inset -4px -4px 10px rgba(0,0,0,0.05); z-index: 2;
    }
    .face-visor {
        position: absolute; top: 25px; left: 50%; transform: translateX(-50%);
        width: 65px; height: 35px; background: #263238; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; gap: 6px;
        border: 2px solid #66BB6A; box-shadow: 0 0 15px rgba(102, 187, 106, 0.5);
    }
    .eye-pixel { width: 5px; height: 5px; background: #66BB6A; border-radius: 50%; animation: blink 4s infinite; }
    .mouth-line { position: absolute; bottom: 6px; width: 12px; height: 2px; background: #66BB6A; opacity: 0.7; }
    .body-shell {
        position: absolute; bottom: 0; width: 100%; height: 35%;
        background: linear-gradient(to bottom, #2E7D32, #1B5E20); border-radius: 0 0 45% 45%;
    }
    .core-light {
        position: absolute; top: -6px; left: 50%; transform: translateX(-50%);
        width: 12px; height: 12px; background: #FFD54F; border-radius: 50%;
        border: 2px solid #fff; box-shadow: 0 0 12px #FFD54F;
    }
    .antenna { position: absolute; top: -10px; left: 50%; transform: translateX(-50%); width: 2px; height: 10px; background: #ccc; }
    .antenna::after { content: ''; position: absolute; top: -4px; left: -2px; width: 6px; height: 6px; background: #FF5252; border-radius: 50%; }
    .hand-smart { width: 20px; height: 26px; background: #fff; border-radius: 10px; position: absolute; top: 55px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .hand-smart.left { left: -10px; transform: rotate(-20deg); }
    .hand-smart.right { right: -10px; transform: rotate(20deg); }
    .platform-shadow { position: absolute; bottom: 5px; left: 50%; transform: translateX(-50%); width: 70px; height: 6px; background: rgba(0,0,0,0.2); border-radius: 50%; filter: blur(4px); z-index: 1; animation: shadowPulse 6s ease-in-out infinite; }
    @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
    @keyframes shadowPulse { 0%, 100% { transform: translateX(-50%) scale(1); opacity: 0.2; } 50% { transform: translateX(-50%) scale(0.8); opacity: 0.1; } }
    @keyframes blink { 0%, 96%, 100% { transform: scaleY(1); } 98% { transform: scaleY(0.1); } }
    .hover-underline:hover { text-decoration: underline !important; }
</style>

@endsection