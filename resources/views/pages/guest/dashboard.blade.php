@extends('layouts.guest.app')

@section('title', 'Dashboard Petani')

@section('content')

{{-- 1. LOGIKA WAKTU & TEMA --}}
@php
    date_default_timezone_set('Asia/Jakarta'); 
    $hour = date('H');
    
    if ($hour >= 5 && $hour < 11) { 
        $greeting = 'Selamat Pagi'; $iconGreet = 'fa-cloud-sun';
    } elseif ($hour >= 11 && $hour < 15) { 
        $greeting = 'Selamat Siang'; $iconGreet = 'fa-sun';
    } elseif ($hour >= 15 && $hour < 18) { 
        $greeting = 'Selamat Sore'; $iconGreet = 'fa-cloud-meatball';
    } else { 
        $greeting = 'Selamat Malam'; $iconGreet = 'fa-moon';
    }
@endphp

{{-- 2. WRAPPER DASHBOARD (Tanpa background statis) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">

    <div class="container position-relative z-2 py-4">
        
        {{-- KARTU SAPAAN (GLASSY SAWIT) --}}
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center mb-4 animate-fade-down glass-card-sawit p-5 rounded-5 hover-lift position-relative overflow-hidden shadow-lg">
            
            {{-- Icon Latar Belakang --}}
            <div class="position-absolute top-0 end-0 p-3 opacity-10 pe-none">
                <i class="fas {{ $iconGreet }}" style="font-size: 8rem; color: var(--accent-green); transform: translate(20px, -20px) rotate(10deg);"></i>
            </div>

            <div class="text-center text-lg-start mb-4 mb-lg-0 position-relative z-2">
                <div class="d-inline-flex align-items-center badge bg-sawit-gold text-dark mb-3 rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="far fa-calendar-alt me-2"></i> {{ date('d F Y') }}
                </div>
                <h1 class="fw-bold text-adaptive-primary mb-1 d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start gap-2 display-6" style="text-shadow: 0 0 20px rgba(255,255,255,0.6);">
                    <span>{{ $greeting }},</span>
                    <span class="text-highlight-sawit position-relative px-2">{{ Str::limit(Auth::user()->name, 15) }}!</span>
                </h1>
                <p class="text-adaptive-secondary mb-0 fs-6 fw-medium">Semoga hasil panen sawit hari ini melimpah ruah.</p>
            </div>
            
            <div class="d-flex gap-2 position-relative z-2">
                <a href="{{ route('catatan-keuangan.create') }}" class="btn btn-lg btn-gradient-sawit rounded-pill px-5 py-3 shadow-lg fw-bold hover-scale d-flex align-items-center gap-3">
                    <span class="bg-white bg-opacity-25 rounded-circle p-1 d-flex"><i class="fas fa-plus text-white"></i></span>
                    <span>Catat Transaksi</span>
                </a>
            </div>
        </div>

        {{-- SLIDER INFO/PROMO --}}
        <div class="row mb-5 animate-fade-up">
            <div class="col-12">
                <h6 class="fw-bold text-adaptive-primary mb-3 px-2 text-uppercase ls-1 small"><i class="fas fa-bullhorn text-warning me-2"></i> Info & Promo Terbaru</h6>
                
                <div id="eventCarousel" class="carousel slide shadow-lg rounded-5 overflow-hidden glass-card-sawit" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @foreach($events as $key => $event)
                            <button type="button" data-bs-target="#eventCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}" aria-current="true"></button>
                        @endforeach
                    </div>

                    <div class="carousel-inner">
                        @forelse($events as $key => $event)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                <div class="card border-0 w-100 text-white" 
                                     style="background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 100%); min-height: 220px;">
                                    
                                    <div class="row g-0 h-100 align-items-center">
                                        <div class="col-md-3 d-none d-md-flex justify-content-center align-items-center bg-black bg-opacity-10 h-100" style="min-height: 220px;">
                                             <div class="animate-pulse">
                                                 <i class="fas fa-ticket-alt fa-5x opacity-50"></i>
                                             </div>
                                        </div>
                                        
                                        <div class="col-md-9">
                                            <div class="card-body p-4 p-md-5 position-relative z-2">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <span class="badge bg-warning text-dark fw-bold shadow-sm">
                                                        <i class="far fa-calendar-alt me-1"></i> {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}
                                                    </span>
                                                    <small class="text-white bg-dark bg-opacity-25 px-3 py-1 rounded-pill">
                                                        <i class="fas fa-map-marker-alt me-1"></i> {{ Str::limit($event->lokasi, 20) }}
                                                    </small>
                                                </div>
                                                
                                                <h2 class="fw-bold mb-2">{{ $event->nama_event }}</h2>
                                                
                                                <p class="card-text opacity-90 mb-0 d-none d-md-block fs-6" style="line-height: 1.5;">
                                                    {{ Str::limit($event->deskripsi, 120) }}
                                                </p>
                                                <p class="card-text opacity-90 mb-0 d-md-none small">
                                                    {{ Str::limit($event->deskripsi, 60) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {{-- Dekorasi Belakang --}}
                                    <div class="position-absolute bottom-0 end-0 p-3 opacity-10 pe-none">
                                        <i class="fas fa-leaf fa-8x" style="transform: rotate(-20deg) translate(20px, 20px);"></i>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="carousel-item active">
                                <div class="card border-0 w-100 bg-secondary text-white text-center py-5">
                                    <div class="card-body">
                                        <i class="fas fa-info-circle fa-4x mb-3 opacity-50"></i>
                                        <h5>Belum ada promo atau event terbaru saat ini.</h5>
                                        <p class="small opacity-75">Nantikan informasi menarik dari mitra kami!</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    
                    <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- STATISTIK & GRAFIK --}}
        <div class="row g-4 mb-5">
            <div class="col-lg-8 animate-fade-up" style="animation-delay: 0.2s;">
                <div class="row g-4 h-100">
                    {{-- Pemasukan --}}
                    <div class="col-md-6">
                        <div class="card glass-card-sawit border-0 shadow-sm rounded-5 overflow-hidden h-100 position-relative hover-lift-sm">
                            <div class="card-body p-4 position-relative z-2 d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center gap-3 mb-4">
                                    <div class="icon-box-md bg-success bg-opacity-10 text-success rounded-4 shadow-sm">
                                        <i class="fas fa-arrow-trend-up fa-lg"></i>
                                    </div>
                                    <h6 class="text-uppercase fw-bold text-adaptive-secondary ls-1 mb-0">Pemasukan</h6>
                                </div>
                                <h2 class="fw-bolder text-success mb-0">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
                            </div>
                            {{-- Dekorasi --}}
                            <div class="position-absolute bottom-0 start-0 w-100 bg-success" style="height: 6px;"></div>
                            <i class="fas fa-coins position-absolute top-0 end-0 opacity-10 p-4 text-success" style="font-size: 5rem; transform: rotate(-20deg);"></i>
                        </div>
                    </div>

                    {{-- Pengeluaran --}}
                    <div class="col-md-6">
                        <div class="card glass-card-sawit border-0 shadow-sm rounded-5 overflow-hidden h-100 position-relative hover-lift-sm">
                            <div class="card-body p-4 position-relative z-2 d-flex flex-column justify-content-between">
                                <div class="d-flex align-items-center gap-3 mb-4">
                                    <div class="icon-box-md bg-danger bg-opacity-10 text-danger rounded-4 shadow-sm">
                                        <i class="fas fa-arrow-trend-down fa-lg"></i>
                                    </div>
                                    <h6 class="text-uppercase fw-bold text-adaptive-secondary ls-1 mb-0">Pengeluaran</h6>
                                </div>
                                <h2 class="fw-bolder text-danger mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
                            </div>
                            {{-- Dekorasi --}}
                            <div class="position-absolute bottom-0 start-0 w-100 bg-danger" style="height: 6px;"></div>
                            <i class="fas fa-receipt position-absolute top-0 end-0 opacity-10 p-4 text-danger" style="font-size: 5rem; transform: rotate(-20deg);"></i>
                        </div>
                    </div>

                    {{-- Saldo Akhir (Card Gelap untuk Kontras) --}}
                    <div class="col-12 mt-4">
                        <div class="card border-0 shadow-lg rounded-5 overflow-hidden text-white position-relative p-5 card-balance" 
                             style="background: linear-gradient(135deg, #1B5E20 0%, #004D40 100%);">
                            
                            {{-- Pola Background --}}
                            <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.8) 1px, transparent 0); background-size: 20px 20px;"></div>
                            
                            <div class="position-absolute top-0 end-0 opacity-25 p-4 pe-none">
                                <i class="fas fa-wallet fa-6x text-white" style="transform: rotate(-15deg);"></i>
                            </div>
                            
                            <div class="position-relative z-2">
                                <p class="mb-2 text-white text-opacity-75 text-uppercase ls-2 fw-bold small">Sisa Saldo Saat Ini</p>
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end">
                                    <h1 class="fw-bolder mb-3 mb-md-0 display-4 text-white">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</h1>
                                     <div class="badge bg-white bg-opacity-20 text-white rounded-pill px-4 py-2 fw-bold d-flex align-items-center shadow-sm backdrop-blur">
                                        <i class="fas fa-shield-alt me-2"></i> Keuangan Aman
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- GRAFIK PIE CHART (GLASSY) --}}
            <div class="col-lg-4 animate-fade-up" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm rounded-5 h-100 glass-card-sawit">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="fw-bold text-adaptive-primary mb-0"><i class="fas fa-chart-pie text-success me-2"></i>Analisis Keuangan</h5>
                    </div>
                    <div class="card-body d-flex flex-column align-items-center justify-content-center position-relative pb-5">
                        @if($totalPemasukan > 0 || $totalPengeluaran > 0)
                            <div class="chart-container position-relative" style="height: 250px; width: 100%;">
                                <canvas id="financialChart"></canvas>
                                <div class="position-absolute top-50 start-50 translate-middle text-center pe-none">
                                     <small class="text-secondary fw-bold d-block">Total Transaksi</small>
                                     <span class="fw-bolder text-adaptive-primary fs-5">{{ $riwayatTerakhir->total() }} Data</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center opacity-50 py-5 animate-bounce-slow">
                                <i class="fas fa-chart-pie fa-5x mb-3 text-secondary"></i>
                                <p class="fw-medium text-adaptive-primary">Belum ada data.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- AKTIVITAS TERAKHIR (GLASSY) --}}
        <div class="row g-4 animate-fade-up" style="animation-delay: 0.4s;">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-5 glass-card-sawit overflow-hidden mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-adaptive-primary mb-0">
                            <i class="fas fa-history text-success me-2"></i> Aktivitas Terakhir
                        </h5>
                        <a href="{{ route('catatan-keuangan.index') }}" class="btn btn-sm btn-light rounded-pill px-3 fw-bold text-success hover-scale shadow-sm border-0">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="card-body p-4">
                        <div class="timeline ps-2">
                            @forelse($riwayatTerakhir as $item)
                                <div class="timeline-item pb-4 position-relative z-1">
                                    <div class="timeline-line position-absolute h-100 bg-secondary bg-opacity-25 rounded-pill" style="width: 3px; left: 24px; top: 20px; z-index: -1;"></div>
                                    <div class="d-flex align-items-start">
                                        {{-- Ikon --}}
                                        <div class="timeline-icon flex-shrink-0 me-4 bg-white rounded-circle p-1 shadow-sm" style="z-index: 2;">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow-inner" 
                                                 style="width: 45px; height: 45px; background: {{ $item->jenis == 'pemasukan' ? '#E8F5E9' : '#FFEBEE' }}; color: {{ $item->jenis == 'pemasukan' ? '#2E7D32' : '#D32F2F' }}">
                                                <i class="fas {{ $item->jenis == 'pemasukan' ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                                            </div>
                                        </div>
                                        
                                        {{-- Konten --}}
                                        <div class="flex-grow-1 p-3 rounded-4 bg-glass-input shadow-sm hover-lift-sm transition-all border border-light">
                                            <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                                                <h6 class="fw-bold text-adaptive-primary mb-0 text-break">{{ $item->deskripsi }}</h6>
                                                <span class="badge rounded-pill px-3 py-2 fw-bold {{ $item->jenis == 'pemasukan' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                                                    {{ $item->jenis == 'pemasukan' ? '+' : '-' }} Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-secondary fw-medium">
                                                    <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($item->tanggal)->diffForHumans() }}
                                                </small>
                                                @if($item->bukti)
                                                    <span class="text-primary small fw-bold"><i class="fas fa-paperclip me-1"></i> Bukti</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted animate-bounce-slow">
                                    <i class="fas fa-clipboard-list fa-4x mb-3 opacity-50"></i>
                                    <p class="fw-medium text-adaptive-primary">Belum ada aktivitas.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    
                    {{-- TOMBOL PAGINATION --}}
                    <div class="p-3 border-top border-secondary border-opacity-10 d-flex justify-content-center">
                        {{ $riwayatTerakhir->appends(request()->except('page_activity'))->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('financialChart');
        if(ctx) {
            const getTextColor = () => {
                return getComputedStyle(document.documentElement).getPropertyValue('--text-main').trim();
            };

            const financialChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Pemasukan', 'Pengeluaran'],
                    datasets: [{
                        data: [{{ $totalPemasukan }}, {{ $totalPengeluaran }}],
                        backgroundColor: ['#2E7D32', '#D32F2F'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, layout: { padding: 20 },
                    plugins: {
                        legend: { position: 'bottom', labels: { color: getTextColor(), usePointStyle: true, padding: 25, font: { family: "'Be Vietnam Pro', sans-serif", size: 13, weight: '600' } } },
                        tooltip: { displayColors: false }
                    },
                    cutout: '75%',
                    animation: { animateScale: true, animateRotate: true }
                }
            });
        }
    });
</script>

<style>
    /* --- CSS ADAPTIF KHUSUS DASHBOARD PETANI (SAMA DENGAN ADMIN) --- */
    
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

    /* GLASS INPUT / LIST ITEM */
    .bg-glass-input {
        background: rgba(255, 255, 255, 0.5); 
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    [data-theme="dark"] .bg-glass-input {
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* UTILS & GRADIENT */
    .bg-sawit-gold { background: #FFC107; }
    .text-highlight-sawit { color: #2E7D32; font-weight: 800; }
    [data-theme="dark"] .text-highlight-sawit { color: #FFD700; text-shadow: 0 0 10px rgba(255,215,0,0.5); }
    
    .btn-gradient-sawit {
        background: linear-gradient(135deg, #2E7D32 0%, #66BB6A 100%);
        border: none; color: white; transition: 0.3s;
    }
    .btn-gradient-sawit:hover {
        transform: translateY(-3px); box-shadow: 0 10px 20px rgba(46, 125, 50, 0.4); color: white;
    }

    .icon-box-md { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .ls-1 { letter-spacing: 1px; }
    .hover-lift-sm:hover { transform: translateY(-5px); transition: 0.3s; }
    .backdrop-blur { backdrop-filter: blur(5px); }
    
    /* Animasi */
    .animate-fade-down { animation: fadeInDown 0.8s forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s forwards; }
    .animate-bounce-slow { animation: bounce 3s infinite; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    
    /* Timeline Fix */
    .timeline-item:last-child .timeline-line { display: none; }
</style>
@endsection