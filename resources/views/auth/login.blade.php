@extends('layouts.app')

@section('title', 'Login Petugas Sarpras')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <span class="p-3 bg-primary text-white rounded-4 d-inline-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-shield-lock-fill fs-3"></i>
                </span>
                <h3 class="fw-bold mb-1">Masuk ke Sistem</h3>
                <p class="text-muted small">Panel Autentikasi Pengelola Sarana & Prasarana Kampus</p>
            </div>

            <div class="card border-0 shadow-sm p-4 bg-white">
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', 'admin@kampus.ac.id') }}" placeholder="admin@kampus.ac.id" required autofocus>
                        </div>
                        @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   value="password123" placeholder="••••••••" required>
                        </div>
                        @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="rememberMe" checked>
                        <label class="form-check-label text-muted small" for="rememberMe">Ingat saya di perangkat ini</label>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                        </button>
                    </div>
                </form>

                <div class="p-3 bg-light rounded-3 border mt-2 small">
                    <strong class="d-block mb-1 text-dark"><i class="bi bi-info-circle text-primary me-1"></i> Akun Demo Tersedia:</strong>
                    <div class="text-secondary">
                        <div><strong>Admin:</strong> <code>admin@kampus.ac.id</code> / <code>password123</code></div>
                        <div><strong>Mahasiswa:</strong> <code>mahasiswa@kampus.ac.id</code> / <code>password123</code></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
