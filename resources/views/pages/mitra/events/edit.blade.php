@extends('layouts.guest.app')

@section('title', 'Edit Event')

@section('content')

{{-- WRAPPER UTAMA (Tanpa background statis, agar daun terlihat) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container px-4 py-5 position-relative z-2">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                {{-- HEADER PAGE --}}
                <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-down">
                    <div>
                        <a href="{{ route('mitra.events.index') }}" class="text-white text-decoration-none fw-bold small mb-2 d-block hover-scale-sm" style="text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke List
                        </a>
                        {{-- Judul dengan Shadow agar kontras dengan daun --}}
                        <h2 class="fw-bold text-adaptive-primary mb-0" style="text-shadow: 0 0 20px rgba(255,255,255,0.5);">
                            Edit Kegiatan
                        </h2>
                    </div>
                </div>

                {{-- CARD FORM (GLASSY & SAMAR-SAMAR) --}}
                <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up">
                    
                    {{-- Aksen Garis Atas --}}
                    <div class="position-absolute top-0 start-0 w-100 bg-gradient-sawit" style="height: 8px;"></div>
                    
                    <div class="card-body p-5">
                        <form action="{{ route('mitra.events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- 1. NAMA EVENT --}}
                            <div class="mb-4">
                                <label for="nama_event" class="form-label text-success fw-bold small text-uppercase ls-1">Nama Event / Promo</label>
                                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                    <span class="input-group-text border-0 bg-transparent ps-4 text-success">
                                        <i class="fas fa-bullhorn"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control border-0 bg-transparent ps-2 py-3 fw-bold text-adaptive-primary" 
                                           id="nama_event" 
                                           name="nama_event" 
                                           value="{{ old('nama_event', $event->nama_event) }}" 
                                           placeholder="Contoh: Penyuluhan Sawit Lestari" 
                                           required>
                                </div>
                                @error('nama_event')
                                    <small class="text-danger ps-3">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row g-4 mb-4">
                                {{-- 2. TANGGAL --}}
                                <div class="col-md-6">
                                    <label for="tanggal" class="form-label text-success fw-bold small text-uppercase ls-1">Tanggal Pelaksanaan</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                        <span class="input-group-text border-0 bg-transparent ps-4 text-success">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                        <input type="date" 
                                               class="form-control border-0 bg-transparent ps-2 py-3 fw-bold text-adaptive-primary" 
                                               id="tanggal" 
                                               name="tanggal" 
                                               value="{{ old('tanggal', $event->tanggal) }}" 
                                               required 
                                               style="cursor: pointer;">
                                    </div>
                                    @error('tanggal')
                                        <small class="text-danger ps-3">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- 3. LOKASI --}}
                                <div class="col-md-6">
                                    <label for="lokasi" class="form-label text-success fw-bold small text-uppercase ls-1">Lokasi</label>
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                        <span class="input-group-text border-0 bg-transparent ps-4 text-danger">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control border-0 bg-transparent ps-2 py-3 fw-bold text-adaptive-primary" 
                                               id="lokasi" 
                                               name="lokasi" 
                                               value="{{ old('lokasi', $event->lokasi) }}" 
                                               placeholder="Nama Gedung / Desa" 
                                               required>
                                    </div>
                                    @error('lokasi')
                                        <small class="text-danger ps-3">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            {{-- 4. DESKRIPSI --}}
                            <div class="mb-5">
                                <label for="deskripsi" class="form-label text-success fw-bold small text-uppercase ls-1">Deskripsi Lengkap</label>
                                <div class="input-group shadow-sm rounded-4 overflow-hidden bg-glass-input">
                                    <span class="input-group-text border-0 bg-transparent ps-4 pt-3 align-items-start text-muted">
                                        <i class="fas fa-align-left"></i>
                                    </span>
                                    <textarea class="form-control border-0 bg-transparent ps-2 py-3 text-adaptive-primary" 
                                              id="deskripsi" 
                                              name="deskripsi" 
                                              rows="5" 
                                              placeholder="Tuliskan detail lengkap acara di sini..." 
                                              required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                                </div>
                                @error('deskripsi')
                                    <small class="text-danger ps-3">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="d-flex justify-content-end gap-3 pt-4 border-top border-secondary border-opacity-10">
                                <a href="{{ route('mitra.events.index') }}" class="btn btn-light rounded-pill px-4 py-3 fw-bold text-secondary hover-scale-sm shadow-sm">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-gradient-sawit py-3 rounded-pill px-5 fw-bold shadow-lg hover-lift position-relative overflow-hidden">
                                    <span class="position-relative z-2 fs-5"><i class="fas fa-save me-2"></i> SIMPAN PERUBAHAN</span>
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
    /* --- CSS GLASSMORPHISM SAWIT (SAMA PERSIS DENGAN CREATE/INDEX) --- */
    
    .text-adaptive-primary { color: var(--text-main) !important; }
    
    /* GLASS CARD yang lebih transparan ("Samar-samar") */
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
    .hover-lift:hover { transform: translateY(-3px); transition: 0.3s; }
    .hover-scale-sm:hover { transform: scale(1.05); transition: 0.3s; }

    /* Shine Animation */
    .shine-effect { 
        position: absolute; top: 0; left: -100%; width: 50%; height: 100%; 
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%); 
        transform: skewX(-25deg); animation: shine 3s infinite; 
    }
    @keyframes shine { 100% { left: 200%; } }

    /* Animasi Page */
    .animate-fade-down { animation: fadeInDown 0.8s ease-out forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection