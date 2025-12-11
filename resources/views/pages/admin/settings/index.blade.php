@extends('layouts.guest.app')

@section('title', 'Pengaturan Aplikasi')

@section('content')

{{-- WRAPPER UTAMA --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container px-4 py-5 position-relative z-2">
        
        {{-- HEADER PAGE --}}
        <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-down">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold small mb-2 d-block hover-scale-sm" style="text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
                <h2 class="fw-bold text-adaptive-primary mb-0" style="text-shadow: 0 0 15px rgba(255,255,255,0.4);">
                    Pengaturan Aplikasi
                </h2>
            </div>
        </div>

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center glass-card-sawit animate-fade-up"
                 style="background: rgba(46, 125, 50, 0.15) !important;">
                <div class="bg-success text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                    <i class="fas fa-check"></i>
                </div>
                <div class="fw-medium text-success">{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 glass-card-sawit animate-fade-up"
                 style="background: rgba(220, 53, 69, 0.15) !important;">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-danger text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="fw-bold text-danger">Ada kesalahan input:</div>
                </div>
                <ul class="mb-0 text-danger small ps-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up">
                    
                    {{-- Aksen Garis Atas --}}
                    <div class="position-absolute top-0 start-0 w-100 bg-gradient-sawit" style="height: 6px;"></div>

                    <div class="card-body p-5">
                        
                        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- PREVIEW LOGO (BULAT SEMPURNA) --}}
                            <div class="text-center mb-5">
                                <div class="logo-preview-box mx-auto mb-3 d-flex align-items-center justify-content-center bg-white rounded-circle shadow-lg position-relative" 
                                     style="width: 150px; height: 150px; overflow: hidden; border: 4px solid rgba(255,255,255,0.8);">
                                    
                                    @if(isset($appSetting) && $appSetting->logo)
                                        {{-- PERBAIKAN DI SINI: object-fit: cover agar gambar memenuhi lingkaran --}}
                                        <img src="{{ asset('storage/' . $appSetting->logo) }}" 
                                             alt="Logo" 
                                             class="w-100 h-100" 
                                             style="object-fit: cover;"> 
                                    @else
                                        <i class="fas fa-seedling fa-4x text-success"></i>
                                    @endif
                                    
                                    {{-- Efek Kilau Halus --}}
                                    <div class="position-absolute w-100 h-100 rounded-circle" 
                                         style="background: linear-gradient(135deg, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0) 60%); pointer-events: none; top: 0; left: 0;">
                                    </div>
                                </div>
                                <p class="text-adaptive-secondary small fw-bold text-uppercase ls-1">Logo Saat Ini</p>
                            </div>

                            {{-- TABS NAVIGATION --}}
                            <ul class="nav nav-pills nav-fill mb-4 p-1 rounded-pill bg-glass-input shadow-sm" id="settingTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active fw-bold rounded-pill py-2" id="nama-tab" data-bs-toggle="pill" data-bs-target="#tab-nama" type="button" role="tab">
                                        <i class="fas fa-tags me-2"></i> Nama & Branding
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link fw-bold rounded-pill py-2" id="logo-tab" data-bs-toggle="pill" data-bs-target="#tab-logo" type="button" role="tab">
                                        <i class="fas fa-image me-2"></i> Logo & Ikon
                                    </button>
                                </li>
                            </ul>

                            {{-- TAB CONTENT --}}
                            <div class="tab-content" id="settingTabsContent">
                                
                                {{-- TAB 1: NAMA & BRANDING --}}
                                <div class="tab-pane fade show active p-2" id="tab-nama" role="tabpanel">
                                    <div class="mb-4">
                                        <label class="form-label text-success small fw-bold ls-1">NAMA APLIKASI</label>
                                        <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                            <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                                <i class="fas fa-font"></i>
                                            </span>
                                            <input type="text" name="app_name" 
                                                   class="form-control border-0 bg-transparent ps-2 fw-bold text-adaptive-primary" 
                                                   value="{{ $appSetting->app_name ?? 'SawitKu' }}" required>
                                        </div>
                                    </div>
                                    <p class="text-adaptive-secondary small text-center">
                                        <i class="fas fa-info-circle me-1"></i> Nama ini akan muncul di Navbar dan judul halaman web.
                                    </p>
                                </div>

                                {{-- TAB 2: LOGO & IKON --}}
                                <div class="tab-pane fade p-2" id="tab-logo" role="tabpanel">
                                    <div class="mb-4">
                                        <label class="form-label text-success small fw-bold ls-1">UPLOAD LOGO BARU</label>
                                        <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                            <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                            </span>
                                            <input type="file" name="logo" 
                                                   class="form-control border-0 bg-transparent ps-2 text-adaptive-primary"
                                                   accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                        </div>
                                        <small class="text-adaptive-secondary x-small ms-3 mt-1 d-block">*Format: PNG/JPG/SVG. Max 2MB.</small>
                                    </div>
                                    
                                    @if($appSetting->logo)
                                    <div class="alert alert-info border-0 bg-opacity-10 bg-info text-info rounded-4 small py-2 px-3 d-flex align-items-center">
                                        <i class="fas fa-info-circle me-2"></i> Logo lama tersimpan. File baru akan menimpanya.
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            {{-- TOMBOL SIMPAN --}}
                            <div class="d-grid mt-5">
                                <button type="submit" class="btn btn-gradient-sawit py-3 rounded-pill fw-bold shadow-lg hover-lift position-relative overflow-hidden">
                                    <span class="position-relative z-2 fs-5"><i class="fas fa-save me-2"></i> SIMPAN PENGATURAN</span>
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
    /* --- CSS KONSISTEN DENGAN TEMA SAWITKU MODERN --- */
    
    .text-adaptive-primary { color: var(--text-main) !important; }
    .text-adaptive-secondary { color: var(--text-muted) !important; }
    
    /* GLASS CARD SAWIT */
    .glass-card-sawit {
        background: rgba(255, 255, 255, 0.75) !important; 
        border: 1px solid rgba(255, 255, 255, 0.6) !important; 
        backdrop-filter: blur(15px); 
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    }
    [data-theme="dark"] .glass-card-sawit {
        background: rgba(30, 30, 30, 0.7) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(15px);
    }

    /* INPUT FIELD GLASSY */
    .bg-glass-input {
        background: rgba(255, 255, 255, 0.5); 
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

    /* NAV PILLS CUSTOM (Tabs) */
    .nav-pills .nav-link {
        color: var(--text-muted);
        transition: all 0.3s;
    }
    .nav-pills .nav-link.active {
        background-color: var(--accent-green);
        color: white !important;
        box-shadow: 0 4px 10px rgba(46, 125, 50, 0.3);
    }
    .nav-pills .nav-link:hover:not(.active) {
        background-color: rgba(46, 125, 50, 0.1);
        color: var(--accent-green);
    }

    /* GRADIENT & BUTTONS */
    .bg-gradient-sawit { background: linear-gradient(90deg, #FFC107 0%, #2E7D32 100%); }
    
    .btn-gradient-sawit {
        background: linear-gradient(135deg, #2E7D32 0%, #66BB6A 100%);
        border: none; color: white; transition: 0.3s;
    }
    .btn-gradient-sawit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(46, 125, 50, 0.4);
        color: white;
    }

    /* UTILS */
    .ls-1 { letter-spacing: 1px; }
    .x-small { font-size: 0.75rem; }
    .hover-lift:hover { transform: translateY(-3px); transition: 0.3s; }
    .hover-scale-sm:hover { transform: scale(1.05); transition: 0.3s; }

    /* Shine Animation */
    .shine-effect { 
        position: absolute; top: 0; left: -100%; width: 50%; height: 100%; 
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%); 
        transform: skewX(-25deg); animation: shine 3s infinite; 
    }
    @keyframes shine { 100% { left: 200%; } }

    /* Page Animations */
    .animate-fade-down { animation: fadeInDown 0.8s ease-out forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection