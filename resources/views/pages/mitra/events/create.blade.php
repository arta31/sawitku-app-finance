@extends('layouts.guest.app')

@section('title', 'Ajukan Event Baru')

@section('content')

    {{-- WRAPPER UTAMA (Tanpa background statis, agar daun terlihat) --}}
    <div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
        <div class="container px-4 py-5 position-relative z-2">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    {{-- HEADER PAGE --}}
                    <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-down">
                        <div>
                            <a href="{{ route('mitra.events.index') }}"
                                class="text-white text-decoration-none fw-bold small mb-2 d-block hover-scale-sm"
                                style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke List
                            </a>
                            {{-- Judul dengan Shadow agar kontras dengan daun --}}
                            <h2 class="fw-bold text-adaptive-primary mb-0"
                                style="text-shadow: 0 0 20px rgba(255,255,255,0.5);">
                                Formulir Pengajuan Event
                            </h2>
                        </div>
                    </div>

                    {{-- CARD FORM (GLASSY & SAMAR-SAMAR) --}}
                    <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up">

                        {{-- Aksen Garis Atas --}}
                        <div class="position-absolute top-0 start-0 w-100 bg-gradient-sawit" style="height: 8px;"></div>

                        <div class="card-body p-5">
                            {{-- FORM create.blade.php --}}

                            <form action="{{ route('mitra.events.store') }}" method="POST">
                                @csrf

                                {{-- 1. NAMA EVENT --}}
                                <div class="mb-4">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Nama Event /
                                        Promo</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text input-group-text-glass ps-3">
                                            <i class="fas fa-tag"></i>
                                        </span>
                                        <input type="text" name="nama_event"
                                            class="form-control form-control-glass border-start-0 ps-2"
                                            placeholder="Contoh: Diskon Pupuk 50%" required>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    {{-- 2. TANGGAL --}}
                                    <div class="col-md-6">
                                        <label class="form-label text-success small fw-bold text-uppercase ls-1">Tanggal
                                            Pelaksanaan</label>
                                        <div class="input-group shadow-sm rounded-pill overflow-hidden">
                                            <span class="input-group-text input-group-text-glass ps-3">
                                                <i class="far fa-calendar-alt"></i> {{-- Icon Kalender --}}
                                            </span>
                                            <input type="date" name="tanggal"
                                                class="form-control form-control-glass border-start-0 ps-2" required
                                                style="cursor: pointer;">
                                        </div>
                                    </div>

                                    {{-- 3. LOKASI --}}
                                    <div class="col-md-6">
                                        <label
                                            class="form-label text-success small fw-bold text-uppercase ls-1">Lokasi</label>
                                        <div class="input-group shadow-sm rounded-pill overflow-hidden">
                                            <span class="input-group-text input-group-text-glass ps-3">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </span>
                                            <input type="text" name="lokasi"
                                                class="form-control form-control-glass border-start-0 ps-2"
                                                placeholder="Nama Tempat / Online" required>
                                        </div>
                                    </div>
                                </div>

                                {{-- 4. DESKRIPSI --}}
                                <div class="mb-5">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Deskripsi
                                        Lengkap</label>
                                    <div class="input-group shadow-sm rounded-4 overflow-hidden">
                                        <span class="input-group-text input-group-text-glass ps-3 align-items-start pt-3">
                                            <i class="fas fa-align-left"></i>
                                        </span>
                                        <textarea name="deskripsi" class="form-control form-control-glass border-start-0 ps-2 py-3" rows="4"
                                            placeholder="Jelaskan detail acara atau promo Anda..." required></textarea>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit"
                                        class="btn btn-gradient-success py-3 rounded-pill fw-bold shadow-lg hover-scale position-relative overflow-hidden">
                                        <span class="position-relative z-2"><i class="fas fa-paper-plane me-2"></i> AJUKAN
                                            SEKARANG</span>
                                        <div class="shine-effect"></div>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        /* --- CSS GLASSMORPHISM SAWIT (SAMA PERSIS DENGAN ADMIN) --- */

        .text-adaptive-primary {
            color: var(--text-main) !important;
        }

        /* GLASS CARD yang lebih transparan ("Samar-samar") */
        .glass-card-sawit {
            /* Light Mode: Putih Transparan (0.75) agar daun terlihat + Blur Kuat */
            background: rgba(255, 255, 255, 0.75) !important;
            border: 1px solid rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(15px);
            /* Efek Blur di belakang kartu */
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }

        [data-theme="dark"] .glass-card-sawit {
            /* Dark Mode: Hitam Transparan */
            background: rgba(30, 30, 30, 0.7) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px);
        }

        /* INPUT FIELD GLASSY (Agar tidak menutupi efek kartu) */
        .bg-glass-input {
            background: rgba(255, 255, 255, 0.5);
            /* Setengah transparan */
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        [data-theme="dark"] .bg-glass-input {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .bg-glass-input:focus-within {
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 0 4px rgba(46, 125, 50, 0.15) !important;
            border-color: var(--accent-green);
        }

        [data-theme="dark"] .bg-glass-input:focus-within {
            background: rgba(0, 0, 0, 0.6);
        }

        /* GRADIENT SAWIT */
        .bg-gradient-sawit {
            background: linear-gradient(90deg, #FFC107 0%, #2E7D32 100%);
        }

        .btn-gradient-sawit {
            background: linear-gradient(135deg, #2E7D32 0%, #66BB6A 100%);
            border: none;
            color: white;
            transition: 0.3s;
        }

        .btn-gradient-sawit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(46, 125, 50, 0.4);
            color: white;
        }

        /* UTILS */
        .ls-1 {
            letter-spacing: 1px;
        }

        .hover-lift:hover {
            transform: translateY(-3px);
        }

        .hover-scale-sm:hover {
            transform: scale(1.05);
            transition: 0.3s;
        }

        /* Shine Animation Button */
        .shine-effect {
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 50%, rgba(255, 255, 255, 0) 100%);
            transform: skewX(-25deg);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            100% {
                left: 200%;
            }
        }

        /* Page Animations */
        .animate-fade-down {
            animation: fadeInDown 0.8s ease-out forwards;
        }

        .animate-fade-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection
