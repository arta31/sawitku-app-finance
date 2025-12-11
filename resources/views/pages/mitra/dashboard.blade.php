@extends('layouts.guest.app')

@section('title', 'Dashboard Mitra - SawitKu')

@section('content')

{{-- LOGIKA WAKTU --}}
@php
    date_default_timezone_set('Asia/Jakarta');
    $hour = date('H');
    // Logika Greeting
    if ($hour >= 5 && $hour < 11) { $greeting='Selamat Pagi'; $iconGreet='fa-cloud-sun'; }
    elseif ($hour >= 11 && $hour < 15) { $greeting='Selamat Siang'; $iconGreet='fa-sun'; }
    elseif ($hour >= 15 && $hour < 18) { $greeting='Selamat Sore'; $iconGreet='fa-cloud-meatball'; }
    else { $greeting='Selamat Malam'; $iconGreet='fa-moon'; }
@endphp

{{-- WRAPPER UTAMA (Tanpa Background Hitam, agar daun dari App terlihat) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container px-4 py-5 position-relative z-2">

        {{-- 1. HEADER CARD (Glassmorphism Sawit) --}}
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center mb-5 animate-fade-down glass-card-sawit p-5 rounded-5 shadow-lg overflow-hidden position-relative">
            
            {{-- Icon Latar Belakang Dekoratif --}}
            <div class="position-absolute top-0 end-0 p-3 opacity-10 pe-none">
                <i class="fas {{ $iconGreet }}" style="font-size: 8rem; color: var(--accent-green); transform: translate(20px, -20px) rotate(10deg);"></i>
            </div>

            <div class="text-center text-lg-start mb-4 mb-lg-0 position-relative z-2">
                <div class="d-inline-flex align-items-center badge bg-sawit-gold text-dark mb-3 rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="fas fa-handshake me-2"></i> MITRA SAWITKU
                </div>
                <h1 class="fw-bold header-sawit-text display-6 mb-2">
                    {{ $greeting }}, <span class="text-highlight-sawit">{{ Auth::user()->name }}</span>!
                </h1>
                <p class="text-adaptive-secondary mb-0 fw-medium">
                    Kelola event promosi dan penyuluhan Anda di sini.
                </p>
            </div>

            <div class="position-relative z-2">
                <a href="{{ route('mitra.events.create') }}" class="btn btn-lg btn-gradient-success rounded-pill px-5 py-3 shadow-lg fw-bold hover-scale">
                    <i class="fas fa-plus-circle me-2"></i> Ajukan Event Baru
                </a>
            </div>
        </div>

        {{-- 2. KARTU STATISTIK --}}
        <div class="row g-4 mb-5">
            {{-- Total Pengajuan --}}
            <div class="col-md-3 animate-fade-up" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sawit rounded-5 h-100 glass-card-sawit hover-lift-sm">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-box bg-primary-subtle text-primary rounded-circle me-3 shadow-sm">
                            <i class="fas fa-bullhorn fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase x-small fw-bold mb-1">Total Pengajuan</h6>
                            <h3 class="text-adaptive-primary fw-bold mb-0">{{ $totalEvent }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Disetujui --}}
            <div class="col-md-3 animate-fade-up" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sawit rounded-5 h-100 glass-card-sawit hover-lift-sm border-bottom border-5 border-success">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-box bg-success-subtle text-success rounded-circle me-3 shadow-sm">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase x-small fw-bold mb-1">Disetujui</h6>
                            <h3 class="text-success fw-bold mb-0">{{ $approved }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menunggu --}}
            <div class="col-md-3 animate-fade-up" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sawit rounded-5 h-100 glass-card-sawit hover-lift-sm border-bottom border-5 border-warning">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-box bg-warning-subtle text-warning rounded-circle me-3 shadow-sm">
                            <i class="fas fa-clock fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase x-small fw-bold mb-1">Menunggu</h6>
                            <h3 class="text-warning fw-bold mb-0">{{ $pending }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ditolak --}}
            <div class="col-md-3 animate-fade-up" style="animation-delay: 0.4s;">
                <div class="card border-0 shadow-sawit rounded-5 h-100 glass-card-sawit hover-lift-sm border-bottom border-5 border-danger">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-box bg-danger-subtle text-danger rounded-circle me-3 shadow-sm">
                            <i class="fas fa-times-circle fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-muted text-uppercase x-small fw-bold mb-1">Ditolak</h6>
                            <h3 class="text-danger fw-bold mb-0">{{ $rejected }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. TABEL PENGAJUAN TERAKHIR --}}
        <div class="card border-0 shadow-lg rounded-5 glass-card-sawit overflow-hidden animate-fade-up" style="animation-delay: 0.5s;">
            <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-adaptive-primary mb-0"><i class="fas fa-history me-2 text-success"></i> Pengajuan Terakhir</h5>
                <a href="{{ route('mitra.events.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 bg-transparent table-hover">
                    <thead class="text-secondary x-small text-uppercase border-bottom border-secondary-subtle">
                        <tr>
                            <th class="ps-4 py-3">Nama Event</th>
                            <th class="py-3">Tanggal Acara</th>
                            <th class="py-3">Lokasi</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="text-end pe-4 py-3">Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentEvents as $event)
                        <tr class="border-bottom border-secondary-subtle">
                            <td class="ps-4 py-3">
                                <span class="d-block fw-bold text-adaptive-primary">{{ $event->nama_event }}</span>
                                <small class="text-muted">{{ Str::limit($event->deskripsi, 40) }}</small>
                            </td>
                            <td class="text-adaptive-secondary small">
                                <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}
                            </td>
                            <td class="text-adaptive-secondary small">
                                <i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $event->lokasi }}
                            </td>
                            <td class="text-center">
                                @if($event->status == 'approved')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Tayang</span>
                                @elseif($event->status == 'rejected')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Ditolak</span>
                                @else
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3">Pending</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-muted small">
                                {{ $event->created_at->diffForHumans() }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                <p>Belum ada event yang diajukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 d-flex justify-content-center">
                {{ $recentEvents->appends(request()->except('page_my_event'))->links() }}
            </div>
        </div>

    </div>
</div>

<style>
    /* --- CSS KHUSUS DASHBOARD MITRA (SAMA DENGAN ADMIN) --- */
    
    .text-adaptive-primary { color: var(--text-main) !important; }
    .text-adaptive-secondary { color: var(--text-muted) !important; }

    /* Warna Heading Spesifik */
    [data-theme="light"] .header-sawit-text { color: #1B5E20 !important; }
    [data-theme="dark"] .header-sawit-text { color: #E0E0E0 !important; text-shadow: 0 0 10px rgba(255,255,255,0.2); }
    
    /* Highlight Nama */
    [data-theme="light"] .text-highlight-sawit { color: #2E7D32; }
    [data-theme="dark"] .text-highlight-sawit { color: #FFD700; text-shadow: 0 0 8px rgba(255, 215, 0, 0.6); }

    /* GLASS CARD SAWIT (KONSISTEN) */
    .glass-card-sawit {
        background: rgba(255, 255, 255, 0.85) !important;
        border: 1px solid rgba(46, 125, 50, 0.15) !important;
        backdrop-filter: blur(12px);
        transition: all 0.3s;
    }
    [data-theme="dark"] .glass-card-sawit {
        background: var(--bg-card) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    /* UTILS */
    .bg-sawit-gold { background: #FFC107; }
    .shadow-sawit { box-shadow: 0 8px 32px rgba(31, 38, 135, 0.07); }
    .hover-lift-sm:hover { transform: translateY(-5px); transition: 0.3s ease; }
    .icon-box { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    .x-small { font-size: 0.75rem; }
    
    .btn-gradient-success {
        background: linear-gradient(90deg, #2E7D32 0%, #66BB6A 100%);
        border: none; color: white; transition: 0.3s;
    }
    .btn-gradient-success:hover {
        transform: translateY(-3px); box-shadow: 0 10px 20px rgba(46, 125, 50, 0.3); color: white;
    }

    /* Animasi */
    .animate-fade-down { animation: fadeInDown 0.8s ease-out forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection