@extends('layouts.main')

@section('title', 'Masuk - Distan Jabar')

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden" data-aos="zoom-in">
                <div class="card-header bg-success text-white text-center py-4 border-0">
                    <h4 class="mb-0 fw-bold"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Akun Anda</h4>
                </div>
                <div class="card-body p-4 p-md-5">
                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4 text-success fw-medium" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold text-secondary">Email</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                                <input id="email" class="form-control border-start-0 bg-light py-2 @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan alamat email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold text-secondary">Password</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                                <input id="password" class="form-control border-start-0 bg-light py-2 @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input id="remember_me" type="checkbox" class="form-check-input border-success" name="remember">
                                <label for="remember_me" class="form-check-label text-secondary small">Ingat Saya</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-success text-decoration-none small fw-bold" href="{{ route('password.request') }}">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill fw-bold shadow-sm py-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
                            </button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p class="text-secondary small">Belum punya akun? <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none"><i class="bi bi-pencil-square me-1"></i>Daftar Akun Baru</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
