@extends('layouts.guest.app')

@section('title', 'Edit Transaksi')

@section('content')

{{-- WRAPPER UTAMA (Tanpa background statis) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container position-relative z-2 py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                
                {{-- Tombol Kembali --}}
                <div class="mb-4 animate-fade-down">
                    <a href="{{ route('catatan-keuangan.index') }}" class="text-decoration-none text-white fw-bold d-inline-flex align-items-center hover-scale-small" style="text-shadow: 0 1px 2px rgba(0,0,0,0.3);">
                        <div class="icon-box-sm bg-white shadow-sm rounded-circle me-2 text-success d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                            <i class="fas fa-arrow-left"></i>
                        </div>
                        Batal & Kembali
                    </a>
                </div>

                {{-- KARTU FORM UTAMA (GLASSY SAWIT) --}}
                <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-zoom-in position-relative">
                    
                    {{-- Aksen Garis Atas --}}
                    <div class="position-absolute top-0 start-0 w-100 bg-gradient-sawit" style="height: 8px;"></div>

                    <div class="card-body p-4 p-md-5">
                        
                        {{-- Header Form --}}
                        <div class="text-center mb-5">
                            <div class="d-inline-flex align-items-center justify-content-center bg-gradient-sawit text-white rounded-circle mb-3 shadow-lg hover-bounce" 
                                 style="width: 80px; height: 80px; font-size: 2.5rem;">
                                <i class="fas fa-edit"></i>
                            </div>
                            <h3 class="fw-bold text-adaptive-primary mb-1">Edit Transaksi</h3>
                            <p class="text-adaptive-secondary small">Perbaiki data panen atau pengeluaran Anda.</p>
                        </div>

                        {{-- Form Input --}}
                        <form action="{{ route('catatan-keuangan.update', $catatan->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            {{-- 1. INPUT JENIS TRANSAKSI --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold text-success small text-uppercase ls-1">Jenis Transaksi</label>
                                <div class="row g-3">
                                    {{-- Pemasukan --}}
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis" id="pemasukan" value="pemasukan" {{ old('jenis', $catatan->jenis) == 'pemasukan' ? 'checked' : '' }} required>
                                        <label class="btn btn-outline-success border-2 bg-glass-input w-100 py-3 rounded-4 fw-bold d-flex flex-column align-items-center gap-2 h-100 card-select transition-all" for="pemasukan">
                                            <div class="icon-box bg-success bg-opacity-25 text-success rounded-circle mb-1 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-leaf"></i>
                                            </div>
                                            <span>Pemasukan</span>
                                        </label>
                                    </div>
                                    {{-- Pengeluaran --}}
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis" id="pengeluaran" value="pengeluaran" {{ old('jenis', $catatan->jenis) == 'pengeluaran' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-warning border-2 bg-glass-input w-100 py-3 rounded-4 fw-bold d-flex flex-column align-items-center gap-2 h-100 card-select transition-all" for="pengeluaran">
                                            <div class="icon-box bg-warning bg-opacity-25 text-warning rounded-circle mb-1 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-tools"></i>
                                            </div>
                                            <span>Pengeluaran</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- 2. INPUT TANGGAL --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold text-success small text-uppercase ls-1">Tanggal</label>
                                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                    <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                        <i class="far fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" name="tanggal" 
                                           class="form-control border-0 bg-transparent ps-2 py-3 fw-bold text-adaptive-primary" 
                                           value="{{ old('tanggal', $catatan->tanggal) }}" 
                                           required style="cursor: pointer;">
                                </div>
                            </div>

                            {{-- 3. INPUT DESKRIPSI --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold text-success small text-uppercase ls-1">Keterangan</label>
                                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                    <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                        <i class="fas fa-pen"></i>
                                    </span>
                                    <input type="text" name="deskripsi" 
                                           class="form-control border-0 bg-transparent ps-2 py-3 fw-bold text-adaptive-primary" 
                                           placeholder="Contoh: Jual TBS 2 Ton" 
                                           value="{{ old('deskripsi', $catatan->deskripsi) }}" required>
                                </div>
                            </div>

                            {{-- 4. INPUT NOMINAL --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold text-success small text-uppercase ls-1">Nominal (Rupiah)</label>
                                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-glass-input">
                                    <span class="input-group-text bg-gradient-sawit text-white border-0 ps-3 fw-bold">
                                        Rp
                                    </span>
                                    <input type="number" name="nominal" 
                                           class="form-control border-0 bg-transparent ps-2 py-3 fw-bold text-adaptive-primary fs-5" 
                                           placeholder="0" value="{{ old('nominal', $catatan->nominal) }}" required>
                                </div>
                            </div>

                            {{-- 5. INPUT BUKTI --}}
                            <div class="mb-5">
                                <label class="form-label fw-bold text-success small text-uppercase ls-1">Bukti Foto (Opsional)</label>
                                <div class="upload-area bg-glass-input border-2 border-dashed rounded-4 p-4 text-center position-relative transition-all" style="border-color: rgba(46, 125, 50, 0.3);">
                                    <div class="upload-icon mb-2 text-success opacity-50">
                                        <i class="fas fa-cloud-upload-alt fa-3x"></i>
                                    </div>
                                    <p class="text-adaptive-primary small mb-0 fw-bold">Klik untuk ganti foto</p>
                                    <input type="file" name="bukti" class="form-control position-absolute top-0 start-0 h-100 w-100 opacity-0" style="cursor: pointer;" onchange="previewFile(this)">
                                    
                                    <div id="file-preview" class="mt-2 d-none">
                                        <span class="badge bg-success bg-opacity-25 text-success rounded-pill px-3 py-2">
                                            <i class="fas fa-check me-1"></i> <span id="file-name"></span>
                                        </span>
                                    </div>

                                    {{-- Tampilkan Bukti Lama --}}
                                    @if($catatan->bukti)
                                        <div class="mt-3 p-2 bg-white rounded-3 shadow-sm border d-inline-block position-relative z-2">
                                            <a href="{{ asset('storage/' . $catatan->bukti) }}" target="_blank" class="text-decoration-none fw-bold text-success d-flex align-items-center justify-content-center gap-2 small">
                                                <i class="fas fa-image"></i> Lihat Bukti Lama
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- TOMBOL SIMPAN --}}
                            <button type="submit" class="btn btn-gradient-sawit w-100 py-3 rounded-pill fw-bold shadow-lg hover-lift position-relative overflow-hidden">
                                <span class="position-relative z-2"><i class="fas fa-save me-2"></i> SIMPAN PERUBAHAN</span>
                                <div class="shine-effect"></div>
                            </button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewFile(input) {
        const previewDiv = document.getElementById('file-preview');
        const nameSpan = document.getElementById('file-name');
        if (input.files && input.files[0]) {
            nameSpan.innerText = input.files[0].name;
            previewDiv.classList.remove('d-none');
        }
    }
</script>

<style>
    /* --- CSS SELARAS DENGAN ADMIN/MITRA --- */
    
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

    /* CARD SELECT (RADIO) */
    .btn-check:checked + .btn-outline-success {
        background-color: #E8F5E9; color: #2E7D32; border-color: #2E7D32;
        box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2); transform: translateY(-2px);
    }
    .btn-check:checked + .btn-outline-warning {
        background-color: #FFF3E0; color: #EF6C00; border-color: #EF6C00;
        box-shadow: 0 4px 12px rgba(239, 108, 0, 0.2); transform: translateY(-2px);
    }
    .card-select:hover { transform: translateY(-2px); }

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

    /* UPLOAD AREA HOVER */
    .upload-area:hover {
        background-color: rgba(255,255,255,0.8);
        border-color: #2E7D32 !important;
    }

    /* UTILS */
    .ls-1 { letter-spacing: 1px; }
    .x-small { font-size: 0.75rem; }
    .hover-lift:hover { transform: translateY(-3px); transition: 0.3s; }
    .hover-bounce:hover { animation: bounce 1s infinite; }
    @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }

    /* Shine Animation */
    .shine-effect { 
        position: absolute; top: 0; left: -100%; width: 50%; height: 100%; 
        background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%); 
        transform: skewX(-25deg); animation: shine 3s infinite; 
    }
    @keyframes shine { 100% { left: 200%; } }

    /* Animasi Page */
    .animate-fade-down { animation: fadeInDown 0.8s ease-out forwards; }
    .animate-zoom-in { animation: zoomIn 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; opacity: 0; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes zoomIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
</style>
@endsection