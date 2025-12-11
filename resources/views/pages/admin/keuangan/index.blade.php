@extends('layouts.guest.app')

@section('title', 'Master Data Keuangan')

@section('content')

{{-- WRAPPER UTAMA --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container-fluid px-4 py-5 position-relative z-2">
        
        {{-- HEADER PAGE --}}
        <div class="d-flex justify-content-between align-items-center mb-5 animate-fade-down">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold small mb-2 d-block hover-scale-sm" style="text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
                <h2 class="fw-bold text-adaptive-primary mb-0" style="text-shadow: 0 0 15px rgba(255,255,255,0.4);">
                    Master Data Keuangan
                </h2>
                <p class="text-adaptive-secondary mb-0 fw-medium">Monitoring & Rapor Keuangan seluruh petani.</p>
            </div>
        </div>

        {{-- RINGKASAN GLOBAL (GLASSY) --}}
        <div class="row g-4 mb-5 animate-fade-up">
            
            {{-- Total Uang Masuk --}}
            <div class="col-md-4">
                <div class="card glass-card-sawit border-0 p-4 position-relative overflow-hidden shadow-xl hover-lift-sm">
                    <div class="position-relative z-2">
                        <h6 class="text-adaptive-secondary text-uppercase small fw-bold ls-1 mb-2">Total Uang Masuk</h6>
                        <h3 class="text-success fw-bolder mb-0 display-6">Rp {{ number_format($systemMasuk, 0, ',', '.') }}</h3>
                    </div>
                    <i class="fas fa-arrow-up position-absolute bottom-0 end-0 text-success opacity-25 display-3 me-3 mb-2"></i>
                </div>
            </div>
            
            {{-- Total Uang Keluar --}}
            <div class="col-md-4">
                <div class="card glass-card-sawit border-0 p-4 position-relative overflow-hidden shadow-xl hover-lift-sm">
                    <div class="position-relative z-2">
                        <h6 class="text-adaptive-secondary text-uppercase small fw-bold ls-1 mb-2">Total Uang Keluar</h6>
                        <h3 class="text-danger fw-bolder mb-0 display-6">Rp {{ number_format($systemKeluar, 0, ',', '.') }}</h3>
                    </div>
                    <i class="fas fa-arrow-down position-absolute bottom-0 end-0 text-danger opacity-25 display-3 me-3 mb-2"></i>
                </div>
            </div>
            
            {{-- Saldo Bersih Sistem --}}
            <div class="col-md-4">
                <div class="card border-0 p-4 position-relative overflow-hidden shadow-xl hover-lift-sm" 
                     style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border: 1px solid rgba(255,255,255,0.1);">
                    <div class="position-relative z-2">
                        <h6 class="text-white-50 text-uppercase small fw-bold ls-1 mb-2">Saldo Bersih Sistem</h6>
                        <h3 class="text-white fw-bolder mb-0 display-6">Rp {{ number_format($systemSaldo, 0, ',', '.') }}</h3>
                    </div>
                    <i class="fas fa-wallet position-absolute bottom-0 end-0 text-white opacity-10 display-3 me-3 mb-2"></i>
                </div>
            </div>
        </div>

        {{-- === FILTER & SEARCH SECTION (GLASSY) === --}}
        <div class="row mb-4 animate-fade-up" style="animation-delay: 0.1s;">
            <div class="col-12">
                <form method="GET" action="{{ route('admin.keuangan.index') }}">
                    @if(request('page')) <input type="hidden" name="page" value="{{ request('page') }}"> @endif

                    <div class="glass-card-sawit p-4 rounded-4 shadow-sm">
                        <div class="row g-3 align-items-end">
                            {{-- 1. FILTER STATUS --}}
                            <div class="col-md-3">
                                <label class="text-adaptive-secondary small fw-bold mb-2 text-uppercase ls-1">Filter Status</label>
                                <div class="input-group bg-glass-input rounded-pill overflow-hidden shadow-sm">
                                    <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                        <i class="fas fa-filter"></i>
                                    </span>
                                    <select name="status_keuangan" class="form-select border-0 bg-transparent text-adaptive-primary fw-bold shadow-none" 
                                            onchange="this.form.submit()" style="cursor: pointer;">
                                        <option value="" class="text-dark">Semua Status</option>
                                        <option value="sultan" {{ request('status_keuangan') == 'sultan' ? 'selected' : '' }} class="text-dark">Sultan 👑</option>
                                        <option value="sehat" {{ request('status_keuangan') == 'sehat' ? 'selected' : '' }} class="text-dark">Sehat</option>
                                        <option value="defisit" {{ request('status_keuangan') == 'defisit' ? 'selected' : '' }} class="text-dark">Defisit ⚠️</option>
                                    </select>
                                </div>
                            </div>

                            {{-- 2. SEARCH INPUT --}}
                            <div class="col-md-5">
                                <label class="text-adaptive-secondary small fw-bold mb-2 text-uppercase ls-1">Cari Petani</label>
                                <div class="input-group bg-glass-input rounded-pill overflow-hidden shadow-sm">
                                    <input type="text" name="search" 
                                           class="form-control border-0 bg-transparent ps-3 text-adaptive-primary fw-bold placeholder-muted"
                                           placeholder="Nama atau Email..." value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-link text-success border-0 pe-3">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- 3. TOMBOL RESET --}}
                            @if(request('search') || request('status_keuangan'))
                            <div class="col-md-2">
                                <a href="{{ route('admin.keuangan.index') }}" class="btn btn-light text-danger w-100 border rounded-pill fw-bold hover-scale-sm shadow-sm">
                                    <i class="fas fa-times me-2"></i> Reset
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL RINCIAN (GLASSY & CLEAN) --}}
        <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up" style="animation-delay: 0.2s;">
            {{-- HEADER TABEL: BORDER SOFT --}}
            <div class="card-header bg-transparent border-bottom-soft p-4">
                <h5 class="text-adaptive-primary mb-0 fw-bold"><i class="fas fa-list-ul me-2 text-warning"></i> Rincian Per Petani</h5>
            </div>
            
            <div class="table-responsive">
                <table class="table align-middle mb-0 bg-transparent table-hover">
                    <thead class="bg-glass-input">
                        <tr>
                            <th class="py-4 ps-4 text-success x-small text-uppercase fw-bold ls-1">Nama Petani</th>
                            <th class="py-4 text-end text-success x-small text-uppercase fw-bold ls-1">Pemasukan</th>
                            <th class="py-4 text-end text-success x-small text-uppercase fw-bold ls-1">Pengeluaran</th>
                            <th class="py-4 text-end text-success x-small text-uppercase fw-bold ls-1">Saldo Bersih</th>
                            <th class="py-4 text-center text-success x-small text-uppercase fw-bold ls-1">Status Keuangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($petaniList as $petani)
                            @php
                                $saldo = $petani->total_masuk - $petani->total_keluar;
                                
                                // Logika Status
                                if ($saldo > 5000000) {
                                    $status_badge = 'bg-success bg-opacity-25 text-success border-success'; 
                                    $status_text = 'Sultan 👑';
                                } elseif ($saldo > 0) {
                                    $status_badge = 'bg-info bg-opacity-25 text-info border-info'; 
                                    $status_text = 'Sehat';
                                } elseif ($saldo < 0) {
                                    $status_badge = 'bg-danger bg-opacity-25 text-danger border-danger'; 
                                    $status_text = 'Defisit ⚠️';
                                } else {
                                    $status_badge = 'bg-secondary bg-opacity-25 text-secondary border-secondary'; 
                                    $status_text = 'Kosong';
                                }
                                
                                $initial = strtoupper(substr($petani->name, 0, 1));
                            @endphp
                            
                            {{-- ROW TABEL: BORDER SOFT --}}
                            <tr class="border-bottom-soft" style="transition: all 0.2s;">
                                {{-- NAMA PETANI --}}
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3 fw-bold text-white shadow-sm bg-gradient-green" 
                                             style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; border-radius: 50%;">
                                            {{ $initial }}
                                        </div>
                                        <div>
                                            <span class="d-block fw-bold text-adaptive-primary">{{ $petani->name }}</span>
                                            <small class="text-adaptive-secondary opacity-75">{{ $petani->email }}</small>
                                        </div>
                                    </div>
                                </td>

                                {{-- ANGKA KEUANGAN --}}
                                <td class="text-end text-success fw-bold">+ Rp {{ number_format($petani->total_masuk, 0, ',', '.') }}</td>
                                <td class="text-end text-danger fw-bold">- Rp {{ number_format($petani->total_keluar, 0, ',', '.') }}</td>
                                <td class="text-end fw-bolder text-adaptive-primary fs-6">
                                    Rp {{ number_format($saldo, 0, ',', '.') }}
                                </td>

                                {{-- STATUS BADGE --}}
                                <td class="text-center">
                                    <span class="badge {{ $status_badge }} border border-opacity-25 rounded-pill px-3 py-2 shadow-sm text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                        {{ $status_text }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fas fa-search-dollar fa-3x mb-3 opacity-25"></i>
                                    <p>Tidak ada data petani yang sesuai filter.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION: BORDER SOFT --}}
            <div class="px-4 py-3 border-top-soft d-flex justify-content-center">
                {{ $petaniList->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<style>
    /* --- CSS KONSISTEN DENGAN TEMA SAWITKU MODERN --- */
    
    .text-adaptive-primary { color: var(--text-main) !important; }
    .text-adaptive-secondary { color: var(--text-muted) !important; }

    /* GLASS CARD SAWIT (BORDER DIHALUSKAN) */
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

    /* BORDER HALUS (Transparan Abu-abu) */
    .border-bottom-soft { border-bottom: 1px solid rgba(128, 128, 128, 0.15) !important; }
    .border-top-soft { border-top: 1px solid rgba(128, 128, 128, 0.15) !important; }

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

    /* UTILS */
    .ls-1 { letter-spacing: 1px; }
    .x-small { font-size: 0.75rem; }
    .placeholder-muted::placeholder { color: #aaa; }
    .hover-lift-sm:hover { transform: translateY(-5px); transition: 0.3s; }
    .hover-scale-sm:hover { transform: scale(1.05); transition: 0.3s; }
    .bg-gradient-green { background: linear-gradient(135deg, #43A047, #2E7D32); }

    /* Animasi */
    .animate-fade-down { animation: fadeInDown 0.8s ease-out forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection