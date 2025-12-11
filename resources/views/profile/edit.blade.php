@extends('layouts.guest.app')

@section('title', 'Pengaturan Profil')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            {{-- === 1. TOMBOL KEMBALI & HEADER === --}}
            <div class="d-flex align-items-center mb-4 animate-fade-down">
                <a href="{{ url()->previous() }}" class="btn btn-custom-outline rounded-pill px-3 me-3 hover-lift-sm d-flex align-items-center gap-2" style="text-decoration: none;">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
                <h4 class="mb-0 fw-bold text-adaptive-primary">Pengaturan Akun</h4>
            </div>

            {{-- === 2. KARTU UTAMA (GLASSY STYLE) === --}}
            {{-- Menggunakan class 'glass-card-sawit' agar tembus pandang dan bertekstur --}}
            <div class="card glass-card-sawit border-0 shadow-lg rounded-5 p-4 p-md-5 animate-fade-up">

                {{-- Header Kartu --}}
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-3 icon-glow-success" style="width: 70px; height: 70px;">
                        <i class="fas fa-user-shield fa-2x"></i>
                    </div>
                    <h5 class="fw-bold text-adaptive-primary">Keamanan & Password</h5>
                    <p class="text-muted small">Perbarui kata sandi Anda secara berkala untuk keamanan.</p>
                </div>

                {{-- Alert Sukses (Jika Ada) --}}
                @if (session('success'))
                    <div class="alert alert-success bg-success bg-opacity-25 border-0 text-success rounded-4 mb-4 d-flex align-items-center shadow-sm">
                        <i class="fas fa-check-circle me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('patch')

                    {{-- Input: Password Lama --}}
                    <div class="mb-4">
                        <label for="current_password" class="form-label-custom">
                            <i class="fas fa-lock me-1 text-success opacity-75"></i> Password Saat Ini
                        </label>
                        {{-- Menggunakan class 'form-control-glass' agar input transparan --}}
                        <input type="password" id="current_password" name="current_password" 
                               class="form-control form-control-lg form-control-glass rounded-pill px-4 @error('current_password') is-invalid @enderror"
                               placeholder="Masukkan password lama...">
                        @error('current_password') 
                            <div class="invalid-feedback ms-3 fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input: Password Baru --}}
                    <div class="mb-4">
                        <label for="password" class="form-label-custom">
                            <i class="fas fa-key me-1 text-success opacity-75"></i> Password Baru
                        </label>
                        <input type="password" id="password" name="password" 
                               class="form-control form-control-lg form-control-glass rounded-pill px-4 @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter...">
                        @error('password') 
                            <div class="invalid-feedback ms-3 fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Input: Konfirmasi Password Baru --}}
                    <div class="mb-5">
                        <label for="password_confirmation" class="form-label-custom">
                            <i class="fas fa-check-double me-1 text-success opacity-75"></i> Konfirmasi Password Baru
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                               class="form-control form-control-lg form-control-glass rounded-pill px-4"
                               placeholder="Ulangi password baru...">
                    </div>

                    {{-- Tombol Simpan (Menggunakan style gradien hijau) --}}
                    <button type="submit" class="btn btn-custom-primary w-100 rounded-pill py-3 fw-bold fs-5 shadow-sm hover-scale">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

{{-- Sedikit CSS tambahan khusus halaman ini --}}
<style>
    /* Efek glow pada icon di header kartu */
    .icon-glow-success {
        box-shadow: 0 0 20px rgba(76, 175, 80, 0.3);
        transition: all 0.3s ease;
    }
    .card:hover .icon-glow-success {
        transform: scale(1.1) rotate(10deg);
        box-shadow: 0 0 30px rgba(76, 175, 80, 0.5);
    }
    /* Style untuk tombol kembali (menggunakan style outline yang sudah ada di app.blade) */
    .btn-custom-outline { 
        background: transparent; color: var(--text-muted); border: 2px solid var(--border-soft-color); transition: all 0.3s ease; 
    }
    .btn-custom-outline:hover { 
        border-color: var(--accent-green); color: var(--accent-green); transform: translateX(-3px);
    }
    [data-theme="dark"] .btn-custom-outline { color: #E0E0E0; border-color: rgba(255,255,255,0.2); }
    [data-theme="dark"] .btn-custom-outline:hover { border-color: var(--accent-green); color: var(--accent-green); }
</style>
@endsection