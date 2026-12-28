@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            {{-- Alert messages --}}
            @if (session('info'))
                <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 mb-3 shadow-sm" role="alert">
                    <i class="bi bi-info-circle-fill"></i>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card auth-card">
                <div class="card-header bg-white border-0 pt-4 pb-2 text-center">
                    <div class="mb-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Kota Banjarmasin" width="90" class="img-fluid drop-shadow">
                    </div>
                    <div class="text-uppercase fw-semibold text-muted tracking-wider" style="font-size: 0.72rem; letter-spacing: 1.5px;">
                        Pemerintah Kota Banjarmasin
                    </div>
                    <h4 class="fw-bold mb-1 text-dark" style="color: #0a4d3c !important;">Sistem Informasi SPJ</h4>
                    <p class="text-muted small mb-0">Dinas Perpustakaan dan Kearsipan (DISPERSIP)</p>
                </div>

                <div class="card-body p-4 pt-3">
                    <form action="{{ route('login.submit') }}" method="POST" autocomplete="off">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email Dinas</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                                <input type="email" 
                                       class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="nama@dispersip.test" 
                                       required 
                                       autofocus>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold text-secondary">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key"></i></span>
                                <input type="password" 
                                       class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="••••••••" 
                                       required>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-pemko btn-lg fs-6 fw-semibold py-2 rounded-3 shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Portal SPJ
                            </button>
                        </div>
                    </form>

                    <div class="text-center">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i> Silakan masuk menggunakan akun resmi dinas Anda.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
