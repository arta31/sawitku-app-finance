@extends('layouts.guest.app')

@section('title', 'Manajemen User')

@section('content')

{{-- WRAPPER UTAMA (Tanpa background statis) --}}
<div class="dashboard-wrapper position-relative overflow-hidden" style="min-height: 100vh; z-index: 2;">
    <div class="container px-4 py-5 position-relative z-2">

        {{-- HEADER PAGE --}}
        <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-down">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none fw-bold small mb-2 d-block hover-scale-sm" style="text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
                <h2 class="fw-bold text-adaptive-primary mb-0" style="text-shadow: 0 0 15px rgba(255,255,255,0.4);">
                    Data Pengguna
                </h2>
                <p class="text-adaptive-secondary mb-0 fw-medium">Kelola semua akun yang terdaftar di sistem.</p>
            </div>
            <div>
                <a href="{{ route('admin.users.create') }}" class="btn btn-gradient-sawit py-2 px-4 fw-bold shadow-lg rounded-pill hover-lift position-relative overflow-hidden">
                    <span class="position-relative z-2"><i class="fas fa-plus me-2"></i> Tambah User</span>
                    <div class="shine-effect"></div>
                </a>
            </div>
        </div>

        {{-- === FILTER & SEARCH SECTION (GLASSY) === --}}
        <div class="row mb-4 animate-fade-down" style="animation-delay: 0.1s;">
            <div class="col-12">
                <form method="GET" action="{{ route('admin.users.index') }}">
                    <div class="glass-card-sawit p-4 rounded-4 shadow-sm">
                        <div class="row g-3 align-items-end">
                            {{-- 1. FILTER ROLE --}}
                            <div class="col-md-3">
                                <label class="text-adaptive-secondary small fw-bold mb-2 text-uppercase ls-1">Filter Role</label>
                                <div class="input-group bg-glass-input rounded-pill overflow-hidden shadow-sm">
                                    <span class="input-group-text border-0 bg-transparent ps-3 text-success">
                                        <i class="fas fa-filter"></i>
                                    </span>
                                    <select name="role" class="form-select border-0 bg-transparent text-adaptive-primary fw-bold shadow-none" 
                                            onchange="this.form.submit()" style="cursor: pointer;">
                                        <option value="" class="text-dark">Semua Role</option>
                                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }} class="text-dark">Admin</option>
                                        <option value="mitra" {{ request('role') == 'mitra' ? 'selected' : '' }} class="text-dark">Mitra</option>
                                        <option value="petani" {{ request('role') == 'petani' ? 'selected' : '' }} class="text-dark">Petani</option>
                                    </select>
                                </div>
                            </div>

                            {{-- 2. SEARCH INPUT --}}
                            <div class="col-md-5">
                                <label class="text-adaptive-secondary small fw-bold mb-2 text-uppercase ls-1">Cari User</label>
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
                            @if(request('search') || request('role'))
                            <div class="col-md-2">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light text-danger w-100 border rounded-pill fw-bold hover-scale-sm shadow-sm">
                                    <i class="fas fa-times me-2"></i> Reset
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL PENGGUNA (GLASSY & CLEAN) --}}
        <div class="card border-0 shadow-xl rounded-5 glass-card-sawit overflow-hidden animate-fade-up" style="animation-delay: 0.2s;">
            <div class="table-responsive">
                <table class="table align-middle mb-0 bg-transparent table-hover">
                    <thead class="bg-glass-input">
                        <tr>
                            <th class="ps-4 py-4 text-success x-small text-uppercase fw-bold ls-1">Pengguna</th>
                            <th class="py-4 text-success x-small text-uppercase fw-bold ls-1">Role</th>
                            <th class="py-4 text-success x-small text-uppercase fw-bold ls-1">Email</th>
                            <th class="py-4 text-success x-small text-uppercase fw-bold ls-1">Bergabung</th>
                            <th class="text-end pe-4 py-4 text-success x-small text-uppercase fw-bold ls-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr style="transition: all 0.2s; border-bottom: 1px solid rgba(0,0,0,0.05);">
                            {{-- AVATAR & NAMA --}}
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    @php
                                        $avatarClass = match ($user->role) {
                                            'admin' => 'bg-gradient-gold',
                                            'mitra' => 'bg-gradient-blue',
                                            default => 'bg-gradient-green',
                                        };
                                        $initial = strtoupper(substr($user->name, 0, 1));
                                    @endphp
                                    <div class="avatar-circle me-3 fw-bold text-white shadow-sm {{ $avatarClass }}" 
                                         style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; border-radius: 50%;">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <span class="d-block fw-bold text-adaptive-primary">{{ $user->name }}</span>
                                        {{-- Tampilkan Status Akun kecil jika ada --}}
                                        @if(isset($user->status_akun) && $user->status_akun == 'blokir')
                                            <span class="badge bg-danger p-1" style="font-size: 0.6rem;">BLOKIR</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- ROLE BADGE --}}
                            <td>
                                @php
                                    $roleBadge = match ($user->role) {
                                        'admin' => 'bg-warning bg-opacity-25 text-warning border-warning',
                                        'mitra' => 'bg-info bg-opacity-25 text-info border-info',
                                        default => 'bg-success bg-opacity-25 text-success border-success',
                                    };
                                @endphp
                                <span class="badge {{ $roleBadge }} border border-opacity-25 rounded-pill px-3 py-2 shadow-sm text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                    {{ $user->role }}
                                </span>
                            </td>

                            {{-- EMAIL --}}
                            <td class="text-adaptive-secondary fw-medium">{{ $user->email }}</td>

                            {{-- TANGGAL GABUNG --}}
                            <td class="text-adaptive-secondary small">
                                <i class="far fa-calendar-alt me-1 opacity-50"></i>
                                {{ $user->created_at?->format('d M Y') }}
                            </td>
                            
                            {{-- AKSI --}}
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" 
                                       class="btn btn-icon btn-light text-primary shadow-sm rounded-circle hover-scale"
                                       style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;" 
                                       title="Edit">
                                        <i class="fas fa-pencil-alt"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-icon btn-light text-danger shadow-sm rounded-circle delete-confirm hover-scale"
                                                style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;" 
                                                title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
                                <p>Data pengguna tidak ditemukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- PAGINATION --}}
            <div class="px-4 py-3 border-top border-secondary border-opacity-10 d-flex justify-content-center">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<style>
    /* --- CSS SAMA DENGAN ADMIN/MITRA LAINNYA (KONSISTENSI) --- */
    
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
    .btn-gradient-sawit {
        background: linear-gradient(135deg, #2E7D32 0%, #66BB6A 100%);
        border: none; color: white; transition: 0.3s;
    }
    .btn-gradient-sawit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(46, 125, 50, 0.4);
        color: white;
    }
    
    .bg-gradient-green { background: linear-gradient(135deg, #43A047, #2E7D32); }
    .bg-gradient-gold { background: linear-gradient(135deg, #FFD700, #FF8F00); }
    .bg-gradient-blue { background: linear-gradient(135deg, #4FC3F7, #0288D1); }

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