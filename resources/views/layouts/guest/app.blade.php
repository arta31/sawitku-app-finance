<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Pengelola Keuangan Sawit' }} - {{ $appSetting->app_name ?? 'SawitKu' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* === SISTEM TEMA (DARK & LIGHT) === */
        :root {
            --bg-body: #F7F9F7;
            --text-main: #1A1A1A;
            --text-muted: #5B5B5B;
            --accent-green: #2E7D32;

            /* Warna Glass (Kaca) Adaptif */
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(255, 255, 255, 0.5);
            --glass-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);

            /* Border Halus (Soft) Global */
            --border-soft-color: rgba(128, 128, 128, 0.15);

            --footer-gradient: linear-gradient(to top, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0) 100%);
        }

        [data-theme="dark"] {
            --bg-body: #121212;
            --text-main: #E0E0E0;
            --text-muted: #A0A0A0;
            --accent-green: #4CAF50;

            /* Warna Glass Mode Gelap */
            --glass-bg: rgba(25, 25, 25, 0.85);
            --glass-border: rgba(255, 255, 255, 0.08);
            --glass-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);

            /* Border Halus (Soft) Global - Dark Mode */
            --border-soft-color: rgba(255, 255, 255, 0.1);

            --footer-gradient: linear-gradient(to top, #121212 0%, rgba(18, 18, 18, 0) 100%);
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Be Vietnam Pro', sans-serif;
            transition: background-color 0.3s, color 0.3s;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- TYPOGRAPHY --- */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand {
            color: var(--text-main);
            transition: color 0.3s;
        }

        [data-theme="dark"] .text-dark {
            color: var(--text-main) !important;
        }

        .text-success {
            color: var(--accent-green) !important;
        }

        .text-secondary,
        .text-muted {
            color: var(--text-muted) !important;
        }

        /* Warna Adaptif Global */
        .text-adaptive-primary {
            color: var(--text-main) !important;
        }

        .text-adaptive-secondary {
            color: var(--text-muted) !important;
        }

        /* --- UTILS GLOBAL (BORDER SOFT) --- */
        .border-bottom-soft {
            border-bottom: 1px solid var(--border-soft-color) !important;
        }

        .border-top-soft {
            border-top: 1px solid var(--border-soft-color) !important;
        }

        /* --- GLASS CARD SAWIT GLOBAL --- */
        .glass-card-sawit {
            background: rgba(255, 255, 255, 0.75) !important;
            border: 1px solid rgba(46, 125, 50, 0.15) !important;
            backdrop-filter: blur(15px);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }

        [data-theme="dark"] .glass-card-sawit {
            background: rgba(30, 30, 30, 0.7) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px);
        }

        /* --- NAVBAR GLASSY (FIXED) --- */
        .navbar-glass {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: var(--glass-shadow);
            transition: all 0.3s ease;
        }

        /* --- CARD GLASSY DEFAULT --- */
        .glass-card {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08) !important;
            color: var(--text-main);
        }

        /* --- DAUN JATUH (BACKGROUND) --- */
        .falling-leaves-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
        }

        .leaf {
            position: absolute;
            top: -10%;
            animation: fall-global linear infinite;
            opacity: 0.6;
        }

        .glowing-leaf i {
            filter: drop-shadow(0 0 5px currentColor);
        }

        @keyframes fall-global {
            0% {
                transform: translateY(-10vh) translateX(0) rotate(0deg) scale(0.8);
                opacity: 0;
            }

            10% {
                opacity: 0.8;
            }

            90% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(110vh) translateX(20px) rotate(360deg) scale(1);
                opacity: 0;
            }
        }

        /* --- COMPONENTS --- */
        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--accent-green) !important;
        }

        .theme-toggle-btn {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 1.2rem;
            color: var(--text-main);
            padding: 5px;
        }

        .theme-toggle-btn:hover {
            transform: rotate(15deg);
            color: var(--accent-green);
        }

        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            background-color: #25D366;
            color: #FFF;
            border-radius: 50%;
            text-align: center;
            font-size: 28px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            color: white;
        }

        /* Mobile Adjustments */
        @media (max-width: 991px) {
            .whatsapp-float {
                bottom: 90px;
                right: 20px;
            }

            .navbar-bottom-glass {
                background: var(--glass-bg) !important;
                backdrop-filter: blur(10px);
                border-top: 1px solid var(--glass-border) !important;
            }
        }

        /* === CUSTOM PAGINATION SAWITKU (GLASSY STYLE) === */

        /* Reset Container Pagination */
        /* PAGINATION CUSTOM SAWITKU */
        .pagination {
            justify-content: center;
            gap: 8px;
            margin-top: 1rem;
            margin-bottom: 2rem;
        }

        .page-link {
            border-radius: 50% !important;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: #64748b;
            background-color: #fff;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .page-link:focus {
            box-shadow: none;
            outline: none;
        }

        .page-item:not(.active) .page-link:hover {
            background-color: #f0fdf4;
            color: #16a34a;
            border-color: #bbf7d0;
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #2E7D32 0%, #66BB6A 100%) !important;
            color: white !important;
            border: none;
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
            transform: scale(1.1);
            z-index: 2;
        }

        .page-item.disabled .page-link {
            background-color: transparent;
            color: #cbd5e1;
            border-color: transparent;
            box-shadow: none;
            cursor: not-allowed;
            opacity: 0.6;
        }

        [data-theme="dark"] .page-link {
            background-color: #1e293b;
            color: #94a3b8;
            border-color: rgba(255, 255, 255, 0.05);
        }

        [data-theme="dark"] .page-item:not(.active) .page-link:hover {
            background-color: #064e3b;
            color: #4ade80;
            border-color: #059669;
        }

        [data-theme="dark"] .page-item.active .page-link {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%) !important;
            color: #000 !important;
            box-shadow: 0 0 15px rgba(34, 197, 94, 0.5);
        }

        /* Ikon Panah Pagination */
    </style>
</head>

<body>

    {{-- === BACKGROUND DAUN === --}}
    <div class="falling-leaves-container" id="globalLeaves">
        @for ($i = 0; $i < 30; $i++)
            @php
                $colors = ['#4CAF50', '#8BC34A', '#FFC107', '#FF9800', '#AED581'];
                $randomColor = $colors[array_rand($colors)];
                $icons = ['fa-leaf', 'fa-seedling', 'fa-tree', 'fa-cloud-sun'];
                $left = rand(0, 100);
                $duration = rand(15, 30);
                $delay = rand(0, 20);
                $size = rand(15, 35);
            @endphp
            <div class="leaf glowing-leaf"
                style="
                color: {{ $randomColor }}; 
                left: {{ $left }}%;
                animation-duration: {{ $duration }}s; 
                animation-delay: -{{ $delay }}s; 
                font-size: {{ $size }}px; 
                text-shadow: 0 0 5px {{ $randomColor }};
            ">
                <i class="fas {{ $icons[array_rand($icons)] }}"></i>
            </div>
        @endfor
    </div>

    {{-- === NAVBAR ATAS (FIXED & GLASSY) === --}}
    <nav class="navbar navbar-expand-lg fixed-top navbar-glass py-3 z-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2"
                href="{{ Auth::check() && Auth::user()->role == 'admin' ? route('admin.dashboard') : (Auth::check() ? route('guest.dashboard') : route('home')) }}">

                {{-- LOGO DINAMIS --}}
                @if (isset($appSetting) && $appSetting->logo)
                    <div class="d-flex align-items-center justify-content-center rounded-circle overflow-hidden shadow-sm bg-white"
                        style="width: 40px; height: 40px; padding: 2px;">
                        <img src="{{ asset('storage/' . $appSetting->logo) }}" alt="Logo"
                            style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    </div>
                @else
                    <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle shadow-sm"
                        style="width: 35px; height: 35px;">
                        <i class="fas fa-seedling"></i>
                    </div>
                @endif

                <span>{{ $appSetting->app_name ?? 'SawitKu' }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="fas fa-bars fs-4" style="color: var(--text-main);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2 gap-lg-4 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <button class="theme-toggle-btn" id="themeToggle" title="Ganti Mode">
                            <i class="fas fa-sun" id="themeIcon"></i>
                        </button>
                    </li>

                    @auth
                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item"><a href="{{ route('admin.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                            </li>
                            <li class="nav-item"><a href="{{ route('admin.users.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
                            </li>
                            <li class="nav-item"><a href="{{ route('admin.keuangan.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.keuangan.*') ? 'active' : '' }}">Keuangan</a>
                            </li>
                            <li class="nav-item"><a href="{{ route('admin.settings.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">Settings</a>
                            </li>
                        @elseif(Auth::user()->role == 'mitra')
                            <li class="nav-item"><a href="{{ route('mitra.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('mitra.dashboard') ? 'active' : '' }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item"><a href="{{ route('guest.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}">Dashboard</a>
                            </li>
                            <li class="nav-item"><a href="{{ route('catatan-keuangan.index') }}"
                                    class="nav-link {{ request()->routeIs('catatan-keuangan.index') ? 'active' : '' }}">Transaksi</a>
                            </li>
                            <li class="nav-item"><a href="{{ route('catatan-keuangan.laporan') }}"
                                    class="nav-link {{ request()->routeIs('catatan-keuangan.laporan') ? 'active' : '' }}">Laporan</a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle fw-bold text-success" href="#" role="button"
                                data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2 glass-card">

                                {{-- 1. MENU PROFIL --}}
                                <li>
                                    <a href="{{ route('profile.edit') }}"
                                        class="dropdown-item text-adaptive-primary fw-bold rounded-3 px-3 py-2 hover-lift-sm">
                                        <i class="fas fa-user-cog me-2"></i> Profil Saya
                                    </a>
                                </li>

                                {{-- 2. DIVIDER (GARIS PEMBATAS) --}}
                                <li>
                                    <hr class="dropdown-divider bg-secondary opacity-25">
                                </li>

                                {{-- 3. TOMBOL LOGOUT --}}
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item text-danger fw-bold rounded-3 px-3 py-2">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a href="{{ route('login') }}" class="nav-link fw-bold">Masuk</a></li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}"
                                class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- === NAVBAR BAWAH MOBILE (GLASSY) === --}}
    @auth
        <nav class="navbar fixed-bottom navbar-bottom-glass d-block d-lg-none p-0 shadow-lg z-3">
            <div class="container-fluid d-flex justify-content-around py-2">
                <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : (Auth::user()->role == 'mitra' ? route('mitra.dashboard') : route('guest.dashboard')) }}"
                    class="text-decoration-none text-center {{ request()->routeIs('*.dashboard') ? 'text-success' : 'text-secondary' }}">
                    <i class="fas fa-home fs-4 mb-1"></i>
                    <span class="d-block small" style="font-size: 10px;">Home</span>
                </a>

                @if (Auth::user()->role == 'student' || Auth::user()->role == 'guest')
                    <a href="{{ route('catatan-keuangan.index') }}"
                        class="text-decoration-none text-center {{ request()->routeIs('catatan-keuangan.*') ? 'text-success' : 'text-secondary' }}">
                        <i class="fas fa-wallet fs-4 mb-1"></i>
                        <span class="d-block small" style="font-size: 10px;">Keuangan</span>
                    </a>
                @endif

                <a href="#" class="text-decoration-none text-center text-secondary"
                    onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                    <i class="fas fa-sign-out-alt fs-4 mb-1"></i>
                    <span class="d-block small" style="font-size: 10px;">Keluar</span>
                </a>
                <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </nav>
    @endauth

    {{-- === KONTEN UTAMA (Dengan Padding Top) === --}}
    <main class="flex-grow-1" style="padding-top: 90px; padding-bottom: 20px;">
        @yield('content')
    </main>

    {{-- === FOOTER SEAMLESS === --}}
    <footer class="text-center py-4 position-relative z-3 mt-auto"
        style="background: var(--footer-gradient); border: none;">
        <div class="container">
            <small class="text-muted fw-medium opacity-75" style="font-size: 13px;">
                &copy; {{ date('Y') }} {{ $appSetting->app_name ?? 'SawitKu' }}. All rights reserved.
            </small>
        </div>
    </footer>

    {{-- WHATSAPP FLOAT --}}
    <a href="https://wa.me/6285263678310" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // --- LOGIKA TEMA ---
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const htmlElement = document.documentElement;

        const savedTheme = localStorage.getItem('theme') || 'light';
        applyTheme(savedTheme);

        function applyTheme(theme) {
            htmlElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);

            if (theme === 'dark') {
                themeIcon.className = 'fas fa-moon';
            } else {
                themeIcon.className = 'fas fa-sun';
            }
        }

        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const currentTheme = htmlElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                applyTheme(newTheme);
            });
        }

        // --- SWEETALERT (FLASH MESSAGES) ---
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                background: 'var(--bg-card)',
                color: 'var(--text-main)',
                confirmButtonColor: '#2E7D32',
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
                background: 'var(--bg-card)',
                color: 'var(--text-main)',
                confirmButtonColor: '#d33'
            });
        @endif

        // --- KONFIRMASI DELETE ---
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-confirm');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    Swal.fire({
                        title: 'Yakin hapus?',
                        text: "Data tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        background: 'var(--bg-card)',
                        color: 'var(--text-main)',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>
