@extends('layouts.guest.app')

@section('title', 'Moderasi Event Mitra')

@section('content')

{{-- WRAPPER UTAMA (Tanpa background statis) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container px-4 py-5 position-relative z-2">
        
        {{-- HEADER PAGE --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 animate-fade-down glass-card-sawit p-4 rounded-5 shadow-sm position-relative z-3">
            <div class="d-flex align-items-center gap-4 mb-3 mb-md-0">
                <div class="icon-box-lg bg-gradient-green text-white rounded-circle shadow-lg animate-pulse" 
                     style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-gavel fa-2x"></i>
                </div>
                <div>
                    <h2 class="fw-bold text-adaptive-primary mb-1">Moderasi Konten</h2>
                    <p class="text-adaptive-secondary fs-6 fw-normal mb-0">Setujui atau tolak pengajuan event dari mitra.</p>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <span class="badge bg-white text-secondary border px-3 py-2 rounded-pill shadow-sm">
                    Total: {{ $events->total() }}
                </span>
            </div>
        </div>

        {{-- === FILTER & SEARCH SECTION (GLASSY) === --}}
        <div class="row mb-4 animate-fade-down" style="animation-delay: 0.1s;">
            <div class="col-12">
                <form method="GET" action="{{ route('admin.events.index') }}">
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
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }} class="text-dark">Menunggu</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }} class="text-dark">Disetujui</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }} class="text-dark">Ditolak</option>
                                    </select>
                                </div>
                            </div>

                            {{-- 2. SEARCH INPUT --}}
                            <div class="col-md-5">
                                <label class="text-adaptive-secondary small fw-bold mb-2 text-uppercase ls-1">Cari Event</label>
                                <div class="input-group bg-glass-input rounded-pill overflow-hidden shadow-sm">
                                    <input type="text" name="search" 
                                           class="form-control border-0 bg-transparent ps-3 text-adaptive-primary fw-bold placeholder-muted"
                                           placeholder="Nama atau Lokasi Event..." value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-link text-success border-0 pe-3">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- 3. TOMBOL RESET --}}
                            @if(request('search') || request('status'))
                            <div class="col-md-2">
                                <a href="{{ route('admin.events.index') }}" class="btn btn-light text-danger w-100 border rounded-pill fw-bold hover-scale-sm shadow-sm">
                                    <i class="fas fa-times me-2"></i> Reset
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL EVENT (GLASSY & CLEAN) --}}
        <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up" style="animation-delay: 0.2s;">
            <div class="table-responsive">
                <table class="table align-middle mb-0 bg-transparent table-hover">
                    <thead class="bg-glass-input">
                        <tr>
                            <th class="ps-4 py-4 text-success x-small text-uppercase fw-bold ls-1">Info Event</th>
                            <th class="py-4 text-success x-small text-uppercase fw-bold ls-1">Mitra Pengaju</th>
                            <th class="py-4 text-success x-small text-uppercase fw-bold ls-1">Jadwal & Lokasi</th>
                            <th class="py-4 text-center text-success x-small text-uppercase fw-bold ls-1">Status</th>
                            <th class="text-end pe-4 py-4 text-success x-small text-uppercase fw-bold ls-1" style="min-width: 150px;">Aksi Moderasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                        <tr style="transition: all 0.2s; border-bottom: 1px solid rgba(0,0,0,0.05);">
                            
                            {{-- INFO EVENT --}}
                            <td class="ps-4 py-3">
                                <span class="d-block fw-bold text-adaptive-primary fs-6">{{ $event->nama_event }}</span>
                                <small class="text-adaptive-secondary d-block text-truncate opacity-75" style="max-width: 200px;">{{ $event->deskripsi }}</small>
                            </td>

                            {{-- MITRA --}}
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-gradient-blue rounded-circle me-2 d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width: 32px; height: 32px; font-size: 14px;">
                                        {{ substr($event->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="d-block fw-bold text-adaptive-primary small">{{ $event->user->name }}</span>
                                        <span class="badge bg-light text-secondary border px-2 py-0" style="font-size: 0.65rem;">MITRA</span>
                                    </div>
                                </div>
                            </td>

                            {{-- JADWAL --}}
                            <td>
                                <div class="d-flex flex-column gap-1 small">
                                    <span class="text-adaptive-primary fw-medium">
                                        <i class="far fa-calendar-alt me-2 text-success"></i> {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}
                                    </span>
                                    <span class="text-adaptive-secondary">
                                        <i class="fas fa-map-marker-alt me-2 text-danger"></i> {{ $event->lokasi }}
                                    </span>
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td class="text-center">
                                @php
                                    $status_badge = match ($event->status) {
                                        'approved' => 'bg-success bg-opacity-10 text-success border border-success',
                                        'rejected' => 'bg-danger bg-opacity-10 text-danger border border-danger',
                                        default => 'bg-warning bg-opacity-10 text-warning border border-warning animate-pulse',
                                    };
                                @endphp
                                <span class="badge {{ $status_badge }} rounded-pill px-3 py-2 shadow-sm">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="text-end pe-4">
                                @if($event->status == 'pending')
                                    <div class="d-flex justify-content-end gap-2">
                                        {{-- Tolak --}}
                                        <form action="{{ route('admin.events.reject', $event->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm hover-scale-sm" 
                                                    style="width: 35px; height: 35px;" title="Tolak Event" onclick="return confirm('Yakin tolak event ini?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        
                                        {{-- Setujui --}}
                                        <form action="{{ route('admin.events.approve', $event->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-gradient-success rounded-circle shadow-lg hover-scale-sm" 
                                                    style="width: 35px; height: 35px;" title="Setujui Event">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    {{-- Hapus (Jika sudah diapprove/reject) --}}
                                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-light text-secondary rounded-circle delete-confirm shadow-sm hover-scale-sm" 
                                                style="width: 35px; height: 35px;" title="Hapus Permanen">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i>
                                <p>Belum ada pengajuan event dari Mitra.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="px-4 py-3 border-top border-secondary border-opacity-10 d-flex justify-content-center">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

<style>
    /* --- CSS SAMA DENGAN MITRA/ADMIN LAINNYA --- */
    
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

    /* GRADIENT & COLORS */
    .bg-gradient-green { background: linear-gradient(135deg, #43A047, #2E7D32); }
    .bg-gradient-blue { background: linear-gradient(135deg, #4FC3F7, #0288D1); }
    
    .btn-gradient-success {
        background: linear-gradient(135deg, #2E7D32 0%, #66BB6A 100%);
        border: none; color: white; transition: 0.3s;
    }
    .btn-gradient-success:hover {
        transform: translateY(-3px); box-shadow: 0 5px 15px rgba(46, 125, 50, 0.4); color: white;
    }

    /* UTILS */
    .ls-1 { letter-spacing: 1px; }
    .x-small { font-size: 0.75rem; }
    .hover-scale-sm:hover { transform: scale(1.1); transition: 0.2s; }
    .placeholder-muted::placeholder { color: #aaa; }

    /* Animasi */
    .animate-pulse { animation: pulse 2s infinite; }
    @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
    .animate-fade-down { animation: fadeInDown 0.8s forwards; }
    .animate-fade-up { animation: fadeInUp 0.8s forwards; }
    @keyframes fadeInDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection