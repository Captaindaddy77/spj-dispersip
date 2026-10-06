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

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 pb-2 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-shield-lock-fill fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-1 text-dark">Sistem Laporan SPJ</h4>
                    <p class="text-muted small mb-0">Dinas Perpustakaan & Kearsipan Kota Banjarmasin</p>
                </div>

                <div class="card-body p-4 pt-2">
                    <form action="{{ route('login.submit') }}" method="POST" autocomplete="off">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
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
                            <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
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

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">
                                    Ingat saya di perangkat ini
                                </label>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fs-6 fw-semibold py-2 rounded-3 shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                            </button>
                        </div>
                    </form>

                    <div class="text-center">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i> Akun dikelola oleh Administrator (Tidak ada registrasi publik).
                        </small>
                    </div>
                </div>

                {{-- Demo Accounts Quick Helper --}}
                <div class="card-footer bg-light border-top p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-dark"><i class="bi bi-people-fill me-1"></i> Akun Pengujian (Seeder):</span>
                        <span class="badge bg-secondary small">Password: password</span>
                    </div>
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" style="font-size: 0.73rem;" onclick="setLogin('admin@dispersip.test')">
                            Administrator
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-info py-1 px-2" style="font-size: 0.73rem;" onclick="setLogin('verifikator@dispersip.test')">
                            Verifikator
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-warning py-1 px-2 text-dark" style="font-size: 0.73rem;" onclick="setLogin('bendahara@dispersip.test')">
                            Bendahara
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.73rem;" onclick="setLogin('sekretariat@dispersip.test')">
                            Sekretariat
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.73rem;" onclick="setLogin('binwas@dispersip.test')">
                            BINWAS
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.73rem;" onclick="setLogin('pengelolaan@dispersip.test')">
                            Pengelolaan Kearsipan
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success py-1 px-2" style="font-size: 0.73rem;" onclick="setLogin('ppkm@dispersip.test')">
                            PPKM
                        </button>
                    </div>
                </div>
            </div>

            <div class="text-center mt-3 text-white-50 small">
                <a href="{{ route('home') }}" class="text-white-50 text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function setLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endpush
@endsection
