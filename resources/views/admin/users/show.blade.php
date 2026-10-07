@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="fw-bold mb-1"><i class="bi bi-person-badge text-info me-2"></i>Detail User</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}" class="text-decoration-none">Data User</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $user->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom pt-4 pb-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Akun</h6>
            </div>
            <div class="card-body p-4">
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted" style="width: 150px;">Nama Lengkap</td>
                            <td class="fw-semibold text-dark">: {{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat Email</td>
                            <td class="fw-semibold text-dark">: {{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Role / Hak Akses</td>
                            <td>: <span class="badge bg-light text-dark border">{{ $user->role }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Terdaftar Sejak</td>
                            <td class="text-dark">: {{ $user->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Terakhir Diperbarui</td>
                            <td class="text-dark">: {{ $user->updated_at->format('d F Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white border-top py-3 d-flex gap-2">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit Data
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom pt-4 pb-3">
                <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-key text-danger me-2"></i>Reset Password</h6>
            </div>
            <div class="card-body p-4">
                <p class="small text-muted mb-4">Gunakan form di bawah ini jika user lupa password dan meminta pengaturan ulang password.</p>
                <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Password Baru</label>
                        <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" id="password" name="password" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control form-control-sm" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset Password Sekarang
                    </button>

                    <!-- Modal Konfirmasi Reset Password -->
                    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content">
                                <div class="modal-header border-0 pb-0">
                                    <h6 class="modal-title fw-bold text-danger">Reset Password?</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body small">
                                    Anda yakin ingin mereset password untuk user <strong>{{ $user->name }}</strong>?
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-sm btn-danger">Ya, Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
