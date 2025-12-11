@extends('layouts.guest.app')

@section('title', 'Tambah User Baru')

@section('content')

{{-- WRAPPER UTAMA (Tanpa background statis) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container px-4 py-5 position-relative z-2">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                {{-- HEADER PAGE --}}
                <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-down">
                    <div>
                        <a href="{{ route('admin.users.index') }}" class="text-white text-decoration-none fw-bold small mb-2 d-block hover-scale-sm" style="text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke List
                        </a>
                        <h2 class="fw-bold text-adaptive-primary mb-0" style="text-shadow: 0 0 15px rgba(255,255,255,0.4);">
                            Tambah Pengguna Baru
                        </h2>
                        <p class="text-adaptive-secondary mb-0 small">Buat akun untuk Petani, Mitra, atau Admin baru.</p>
                    </div>
                    <div class="icon-box-lg bg-success bg-opacity-25 text-success rounded-circle shadow-lg animate-pulse d-none d-md-flex" style="width: 60px; height: 60px; align-items: center; justify-content: center;">
                        <i class="fas fa-user-plus fa-2x"></i>
                    </div>
                </div>

                {{-- CARD FORM (GLASSY SAWIT) --}}
                <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up">
                    
                    {{-- Aksen Garis Atas --}}
                    <div class="position-absolute top-0 start-0 w-100 bg-gradient-sawit" style="height: 6px;"></div>

                    <div class="card-body p-5">
                        <form action="{{ route('admin.users.store') }}" method="POST">
                            @csrf
                            
                            {{-- BARIS 1: NAMA & EMAIL --}}
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Nama Lengkap</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                        <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" name="name" 
                                               class="form-control border-0 bg-transparent ps-2 fw-bold text-adaptive-primary" 
                                               placeholder="Nama User" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Email</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                        <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" name="email" 
                                               class="form-control border-0 bg-transparent ps-2 fw-bold text-adaptive-primary" 
                                               placeholder="email@contoh.com" required>
                                    </div>
                                </div>
                            </div>

                            {{-- BARIS 2: PASSWORD & KONTAK --}}
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Password Default</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input opacity-75">
                                        <span class="input-group-text border-0 bg-transparent ps-3 text-muted">
                                            <i class="fas fa-key"></i>
                                        </span>
                                        <input type="text" name="password" 
                                               class="form-control border-0 bg-transparent ps-2 text-muted fst-italic" 
                                               value="password123" readonly>
                                    </div>
                                    <small class="text-adaptive-secondary x-small ms-2">*User bisa mengubahnya nanti.</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Kontak (HP)</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                        <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                            <i class="fas fa-phone"></i>
                                        </span>
                                        <input type="text" name="kontak" 
                                               class="form-control border-0 bg-transparent ps-2 fw-bold text-adaptive-primary" 
                                               placeholder="0812...">
                                    </div>
                                </div>
                            </div>

                            {{-- BARIS 3: ROLE & STATUS --}}
                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Role (Peran)</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                        <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                            <i class="fas fa-id-badge"></i>
                                        </span>
                                        <select name="role" class="form-select border-0 bg-transparent ps-2 fw-bold text-adaptive-primary" style="cursor: pointer;">
                                            <option value="petani" class="text-dark">🌱 Petani (User Biasa)</option>
                                            <option value="mitra" class="text-dark">🤝 Mitra (Partner)</option>
                                            <option value="admin" class="text-dark">🛡️ Administrator</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-success small fw-bold text-uppercase ls-1">Status Akun</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                        <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                            <i class="fas fa-toggle-on"></i>
                                        </span>
                                        <select name="status_akun" class="form-select border-0 bg-transparent ps-2 fw-bold text-adaptive-primary" style="cursor: pointer;">
                                            <option value="aktif" class="text-dark">✅ Aktif</option>
                                            <option value="pending" class="text-dark">⏳ Pending</option>
                                            <option value="blokir" class="text-dark">🚫 Blokir</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- TOMBOL SIMPAN --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-gradient-sawit py-3 rounded-pill fw-bold shadow-lg hover-lift position-relative overflow-hidden">
                                    <span class="position-relative z-2 fs-5"><i class="fas fa-save me-2"></i> SIMPAN DATA PENGGUNA</span>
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
    /* --- CSS SAMA DENGAN MITRA EVENTS (KONSISTENSI) --- */
    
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

    /* GRADIENT SAWIT */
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

    /* Animasi */
    .animate-fade-down { animation: fadeInDown 0.8s ease-out forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection