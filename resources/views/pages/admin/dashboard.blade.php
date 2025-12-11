@extends('layouts.guest.app')

@section('title', 'Admin Command Center')

@section('content')

{{-- 1. LOGIKA WAKTU --}}
@php
    date_default_timezone_set('Asia/Jakarta'); 
    $hour = date('H');
    $is_day = ($hour >= 5 && $hour < 18);
    
    if ($is_day) {
        $greeting = ($hour < 11) ? 'Selamat Pagi' : (($hour < 15) ? 'Selamat Siang' : 'Selamat Sore'); 
    } else { 
        $greeting = 'Selamat Malam'; 
    }
@endphp

{{-- 2. WRAPPER DASHBOARD --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    
    <div class="container-fluid px-4 py-5 position-relative z-2">
        
        {{-- HEADER DASHBOARD --}}
        <div class="d-flex justify-content-between align-items-end mb-5 animate-fade-down">
            <div>
                {{-- Badge Status --}}
                <div class="badge bg-gold-gradient mb-2 text-white fw-bold px-3 py-2 rounded-pill shadow-sm">
                    <i class="fas fa-crown me-2"></i> ADMINISTRATOR
                </div>
                
                {{-- Greeting --}}
                <h1 class="fw-bold display-6 header-sawit-text">
                    {{ $greeting }}, <span class="text-highlight-sawit">{{ Auth::user()->name }}</span>
                </h1>
                <p class="text-adaptive-secondary mb-0 fw-medium">Ringkasan ekosistem SawitKu secara real-time.</p>
            </div>
            
            <div class="text-end header-sawit-text">
                <h2 class="fw-bold mb-0">{{ date('H:i') }} <small class="fs-6 fw-normal">WIB</small></h2>
                <small class="text-success fw-bold"><i class="fas fa-circle fa-xs me-1 blink"></i> System Online</small>
            </div>
        </div>

        {{-- KARTU STATISTIK UTAMA --}}
        <div class="row g-4 mb-5">
            @php 
                $cards = ['Petani' => 'users', 'Mitra' => 'handshake', 'Event' => 'calendar-alt', 'Transaksi' => 'file-invoice-dollar']; 
                $totals = [$totalPetani, $totalMitra, $totalEvent, $totalCatatan]; 
                $colors = ['success', 'info', 'purple', 'warning']; 
            @endphp

            @foreach ($cards as $title => $icon)
                @php $i = $loop->index; @endphp
                <div class="col-md-3 animate-fade-up" style="animation-delay: {{ ($i + 1) * 0.1 }}s;">
                    <div class="card glass-card-sawit border-0 h-100 shadow-sawit hover-lift-sm">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="icon-box bg-{{ $colors[$i] }}-subtle text-{{ $colors[$i] }} rounded-circle me-3 shadow-sm">
                                <i class="fas fa-{{ $icon }}"></i>
                            </div>
                            <div>
                                <h6 class="text-muted text-uppercase small fw-bold mb-1 opacity-75">Total {{ $title }}</h6>
                                <h3 class="text-adaptive-primary fw-bolder mb-0">{{ $totals[$i] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- KEUANGAN GLOBAL --}}
        <div class="row g-4 mb-5">
            {{-- Pemasukan --}}
            <div class="col-md-6 animate-fade-up" style="animation-delay: 0.5s;">
                <div class="card glass-card-sawit border-0 p-4 position-relative overflow-hidden shadow-sawit">
                    <div class="position-relative z-2">
                        <p class="text-muted text-uppercase small fw-bold mb-2">Total Pemasukan (All Petani)</p>
                        <h2 class="text-success fw-bolder display-5 mb-0 text-shadow-sm">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
                    </div>
                    <i class="fas fa-chart-line position-absolute bottom-0 end-0 text-success opacity-10 display-1 me-4 mb-2"></i>
                </div>
            </div>
            {{-- Pengeluaran --}}
            <div class="col-md-6 animate-fade-up" style="animation-delay: 0.6s;">
                <div class="card glass-card-sawit border-0 p-4 position-relative overflow-hidden shadow-sawit">
                    <div class="position-relative z-2">
                        <p class="text-muted text-uppercase small fw-bold mb-2">Total Pengeluaran (All Petani)</p>
                        <h2 class="text-danger fw-bolder display-5 mb-0 text-shadow-sm">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
                    </div>
                    <i class="fas fa-hand-holding-usd position-absolute bottom-0 end-0 text-danger opacity-10 display-1 me-4 mb-2"></i>
                </div>
            </div>
        </div>

        {{-- AREA TABEL & EVENT --}}
        <div class="row g-4">
            
            {{-- 1. TABEL TRANSAKSI --}}
            <div class="col-lg-6 animate-fade-up" style="animation-delay: 1.0s;">
                <div class="card glass-card-sawit border-0 h-100 shadow-sawit">
                    {{-- Header dengan Border Halus --}}
                    <div class="card-header bg-transparent border-bottom-soft py-3 px-4">
                        <h5 class="text-adaptive-primary fw-bold mb-0">
                            <i class="fas fa-exchange-alt me-2 text-warning"></i> Transaksi Terbaru
                        </h5>
                    </div>
                    
                    <div class="table-responsive flex-grow-1">
                        <table class="table table-hover mb-0 align-middle table-borderless">
                            <thead class="text-muted small fw-bold text-uppercase border-bottom-soft">
                                <tr>
                                    <th class="ps-4 py-3">Petani</th>
                                    <th>Ket</th>
                                    <th>Jenis</th>
                                    <th class="text-end pe-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="text-adaptive-primary">
                                @forelse($transaksiTerbaru as $item)
                                    <tr class="border-bottom-soft">
                                        <td class="ps-4 py-3 fw-bold">{{ $item->user->name }}</td>
                                        <td class="text-muted small">{{ Str::limit($item->deskripsi, 15) }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $item->jenis == 'pemasukan' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                                {{ ucfirst($item->jenis) }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4 fw-bold {{ $item->jenis == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty 
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data.</td></tr> 
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-transparent border-top-soft py-3 d-flex justify-content-center">
                        {{ $transaksiTerbaru->appends(request()->except('transaksi_page'))->links() }}
                    </div>
                </div>
            </div>
            
            {{-- 2. LIST EVENT --}}
            <div class="col-lg-6 animate-fade-up" style="animation-delay: 1.1s;">
                <div class="card glass-card-sawit border-0 h-100 shadow-sawit">
                    <div class="card-header bg-transparent border-bottom-soft py-3 px-4">
                        <h5 class="text-adaptive-primary fw-bold mb-0">
                            <i class="fas fa-calendar-check me-2 text-info"></i> Event Terbaru
                        </h5>
                    </div>

                    <div class="list-group list-group-flush">
                        @forelse($eventTerbaru as $event)
                            <div class="list-group-item bg-transparent border-bottom-soft py-3 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-bold text-adaptive-primary">{{ $event->nama_event }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i> {{ $event->user->name }}
                                    </small>
                                </div>
                                <div>
                                    @php
                                        $status_class = match ($event->status) {
                                            'approved' => 'bg-success-subtle text-success',
                                            'rejected' => 'bg-danger-subtle text-danger',
                                            default => 'bg-warning-subtle text-warning',
                                        };
                                    @endphp
                                    <span class="badge {{ $status_class }} rounded-pill">{{ ucfirst($event->status) }}</span>
                                </div>
                            </div>
                        @empty 
                            <div class="text-center py-5 text-muted"><p>Belum ada event.</p></div> 
                        @endforelse
                    </div>
                    <div class="card-footer bg-transparent border-top-soft py-3 d-flex justify-content-center">
                        {{ $eventTerbaru->appends(request()->except('event_page'))->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* --- CSS KHUSUS DASHBOARD --- */

    /* 1. Warna Teks Adaptif (Light vs Dark) */
    .text-adaptive-primary { color: var(--text-main) !important; }
    .text-adaptive-secondary { color: var(--text-muted) !important; }

    /* 2. Warna Spesifik Tema Sawit (Heading) */
    [data-theme="light"] .header-sawit-text { color: #1B5E20 !important; } 
    [data-theme="dark"] .header-sawit-text { color: #E0E0E0 !important; text-shadow: 0 0 10px rgba(255,255,255,0.2); }

    /* 3. Highlight Nama User */
    [data-theme="light"] .text-highlight-sawit { color: #F9A825; } 
    [data-theme="dark"] .text-highlight-sawit { color: #FFD700; text-shadow: 0 0 8px rgba(255, 215, 0, 0.6); }

    /* 4. Glass Card Sawit (FIXED BORDER COLOR) */
    .glass-card-sawit {
        background: rgba(255, 255, 255, 0.85) !important;
        border: 1px solid rgba(46, 125, 50, 0.15) !important; /* Hijau pudar */
        backdrop-filter: blur(12px);
    }
    [data-theme="dark"] .glass-card-sawit {
        background: rgba(30, 30, 30, 0.85) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important; /* Putih pudar (bukan solid) */
    }

    /* 5. Border Halus Custom (Pengganti garis putih tebal) */
    .border-bottom-soft { border-bottom: 1px solid rgba(128, 128, 128, 0.15) !important; }
    .border-top-soft { border-top: 1px solid rgba(128, 128, 128, 0.15) !important; }

    /* 6. Utility Colors */
    .bg-gold-gradient { background: linear-gradient(135deg, #FFC107, #FF8F00); }
    .text-shadow-sm { text-shadow: 1px 1px 2px rgba(0,0,0,0.1); }
    .icon-box { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    .shadow-sawit { box-shadow: 0 8px 32px rgba(31, 38, 135, 0.07); }
    .hover-lift-sm:hover { transform: translateY(-5px); transition: 0.3s ease; }

    /* Animasi Masuk */
    .animate-fade-down { animation: fadeInDown 0.8s ease-out forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection