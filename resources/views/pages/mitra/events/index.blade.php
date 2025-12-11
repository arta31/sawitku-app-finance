@extends('layouts.guest.app')

@section('title', 'Event Saya')

@section('content')

{{-- WRAPPER UTAMA (Tanpa background statis, agar daun terlihat) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container px-4 py-5 position-relative z-2">

        {{-- HEADER CARD (GLASSY & SAMAR-SAMAR) --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 animate-fade-down glass-card-sawit p-4 rounded-5 shadow-lg position-relative overflow-hidden">
            {{-- Aksen Garis Atas --}}
            <div class="position-absolute top-0 start-0 w-100 bg-gradient-sawit" style="height: 6px;"></div>

            <div class="d-flex align-items-center gap-4 mb-3 mb-md-0 position-relative z-2">
                <div class="icon-box bg-gradient-sawit text-white rounded-circle shadow-lg animate-pulse"
                    style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-calendar-check fa-2x"></i>
                </div>
                <div>
                    <h2 class="fw-bold text-adaptive-primary mb-1" style="text-shadow: 0 0 20px rgba(255,255,255,0.5);">Event Saya</h2>
                    <p class="text-adaptive-secondary fs-6 fw-normal mb-0">
                        Kelola event promosi & penyuluhan Anda.
                    </p>
                </div>
            </div>

            <a href="{{ route('mitra.events.create') }}"
                class="btn btn-lg btn-gradient-sawit rounded-pill px-5 py-3 shadow-lg fw-bold hover-lift position-relative overflow-hidden z-2">
                <span class="position-relative z-2"><i class="fas fa-plus-circle me-2"></i> Ajukan Event</span>
                <div class="shine-effect"></div>
            </a>
        </div>

        {{-- === BAGIAN FILTER & SEARCH (GLASSY INPUTS) === --}}
        <div class="row mb-4 animate-fade-down" style="animation-delay: 0.1s;">
            <div class="col-md-12">
                <form method="GET" action="{{ route('mitra.events.index') }}">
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
                                    <select name="status" class="form-select border-0 bg-transparent text-adaptive-primary fw-bold shadow-none" 
                                            onchange="this.form.submit()" style="cursor: pointer;">
                                        <option value="" class="text-dark">Semua Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }} class="text-dark">Pending</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }} class="text-dark">Approved</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }} class="text-dark">Rejected</option>
                                    </select>
                                </div>
                            </div>

                            {{-- 2. SEARCH INPUT --}}
                            <div class="col-md-5">
                                <label class="text-adaptive-secondary small fw-bold mb-2 text-uppercase ls-1">Cari Event</label>
                                <div class="input-group bg-glass-input rounded-pill overflow-hidden shadow-sm">
                                    <input type="text" name="search" 
                                           class="form-control border-0 bg-transparent ps-3 text-adaptive-primary fw-bold placeholder-muted"
                                           placeholder="Nama Event atau Lokasi..."
                                           value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-link text-success border-0 pe-3">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- 3. TOMBOL RESET --}}
                            @if(request('search') || request('status'))
                            <div class="col-md-2">
                                <a href="{{ route('mitra.events.index') }}" class="btn btn-light text-danger w-100 border rounded-pill fw-bold hover-scale-sm shadow-sm">
                                    <i class="fas fa-times me-2"></i> Reset
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- ALERT SUCCESS --}}
        @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center glass-card-sawit animate-fade-up"
            style="background: rgba(46, 125, 50, 0.15) !important;">
            <div class="bg-success text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                <i class="fas fa-check"></i>
            </div>
            <div class="fw-medium text-success">{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- CARD TABEL EVENT (GLASSY) --}}
        <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up" style="animation-delay: 0.2s;">
            <div class="table-responsive">
                <table class="table align-middle mb-0 bg-transparent table-hover">
                    <thead class="bg-glass-input">
                        <tr>
                            <th class="ps-4 py-4 text-success x-small text-uppercase fw-bold ls-1">Detail Event</th>
                            <th class="py-4 text-success x-small text-uppercase fw-bold ls-1">Jadwal & Lokasi</th>
                            <th class="py-4 text-center text-success x-small text-uppercase fw-bold ls-1">Status</th>
                            <th class="text-end pe-4 py-4 text-success x-small text-uppercase fw-bold ls-1">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($events as $event)
                        <tr style="transition: all 0.2s; border-bottom: 1px solid rgba(0,0,0,0.05);">
                            {{-- NAMA & DESKRIPSI --}}
                            <td class="ps-4 py-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-adaptive-primary fs-5 mb-1" style="text-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                                        {{ $event->nama_event }}
                                    </span>
                                    <small class="text-adaptive-secondary text-truncate opacity-75" style="max-width: 250px;">
                                        {{ $event->deskripsi ?? 'Tidak ada deskripsi' }}
                                    </small>
                                </div>
                            </td>

                            {{-- TANGGAL & LOKASI --}}
                            <td class="py-4">
                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex align-items-center text-adaptive-primary small fw-bold">
                                        <div class="icon-tiny bg-success bg-opacity-10 text-success rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:24px;height:24px;">
                                            <i class="far fa-calendar-alt"></i>
                                        </div>
                                        <span>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</span>
                                    </div>
                                    <div class="d-flex align-items-center text-adaptive-secondary small">
                                        <div class="icon-tiny bg-danger bg-opacity-10 text-danger rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:24px;height:24px;">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <span>{{ $event->lokasi }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td class="text-center py-4">
                                @if ($event->status === 'approved')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2 shadow-sm">
                                    <i class="fas fa-check-circle me-1"></i> Disetujui
                                </span>
                                @elseif ($event->status === 'rejected')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-2 shadow-sm">
                                    <i class="fas fa-times-circle me-1"></i> Ditolak
                                </span>
                                @else
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3 py-2 shadow-sm">
                                    <i class="fas fa-clock me-1"></i> Pending
                                </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="text-end pe-4 py-4">
                                <div class="d-flex justify-content-end gap-2">
                                    @if ($event->status === 'pending' || $event->status === 'rejected')
                                    <a href="{{ route('mitra.events.edit', $event->id) }}"
                                        class="btn btn-icon btn-light text-primary shadow-sm rounded-circle hover-scale"
                                        style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"
                                        title="Edit Event">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    @endif

                                    <form action="{{ route('mitra.events.destroy', $event->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-icon btn-light text-danger shadow-sm rounded-circle delete-confirm hover-scale"
                                            style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;"
                                            title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center py-4 opacity-50">
                                    <i class="fas fa-folder-open fa-4x mb-3 text-secondary"></i>
                                    <h5 class="text-muted fw-bold">Belum ada event</h5>
                                    <p class="text-muted small mb-3">Mulai ajukan event promosi Anda sekarang.</p>
                                    <a href="{{ route('mitra.events.create') }}" class="btn btn-sm btn-outline-success rounded-pill px-4">
                                        Buat Event Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-4 py-3 border-top border-secondary border-opacity-10 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <p class="mb-0 small text-muted">
                    Menampilkan <span class="fw-bold text-success">{{ $events->firstItem() }}</span> - <span class="fw-bold text-success">{{ $events->lastItem() }}</span> dari <span class="fw-bold">{{ $events->total() }}</span> event
                </p>
                <div>
                    {{ $events->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* --- CSS GLASSMORPHISM SAWIT (SAMA PERSIS DENGAN CREATE) --- */
    
    .text-adaptive-primary { color: var(--text-main) !important; }
    .text-adaptive-secondary { color: var(--text-muted) !important; }
    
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
    .x-small { font-size: 0.75rem; }
    .placeholder-muted::placeholder { color: #aaa; }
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