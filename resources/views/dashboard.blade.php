@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Header Sapaan --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 bg-primary text-white shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3">
                            <i class="bi bi-shield-check me-1"></i> Sesi Aktif
                        </span>
                        <h2 class="fw-bold mb-2">Selamat datang, {{ $user->name }}</h2>
                        <h5 class="fw-normal opacity-90 mb-3">
                            Role Anda: <strong class="badge bg-light text-dark fs-6">{{ $user->role }}</strong>
                            @if ($user->isBidang())
                                <span class="badge bg-success ms-1 fs-6">User Bidang</span>
                            @endif
                        </h5>
                        <p class="mb-0 text-white-50">
                            Aplikasi Laporan SPJ &mdash; Dinas Perpustakaan dan Kearsipan Kota Banjarmasin.
                        </p>
                    </div>
                    <div class="col-lg-4 text-end d-none d-lg-block">
                        <i class="bi bi-person-badge display-1 text-white opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Statistik Ringkas Sesuai Role --}}
<div class="row g-3 mb-4">

    {{-- ================== ADMIN STATS ================== --}}
    @if ($user->role === 'Administrator')
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['total_users'] ?? 0 }}</div>
                    <div class="small text-muted">Total User</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-folder2-open fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['total_spj'] ?? 0 }}</div>
                    <div class="small text-muted">Total SPJ</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['spj_proses'] ?? 0 }}</div>
                    <div class="small text-muted">Sedang Proses</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['spj_selesai'] ?? 0 }}</div>
                    <div class="small text-muted">Selesai</div>
                </div>
            </div>
        </div>

    {{-- ================== USER BIDANG STATS ================== --}}
    @elseif ($user->isBidang())
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-file-earmark-text fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['total_pengajuan'] ?? 0 }}</div>
                    <div class="small text-muted">Total Pengajuan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['draft'] ?? 0 }}</div>
                    <div class="small text-muted">Draft</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['revisi'] ?? 0 }}</div>
                    <div class="small text-muted">Perlu Revisi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['selesai'] ?? 0 }}</div>
                    <div class="small text-muted">Selesai</div>
                </div>
            </div>
        </div>

    {{-- ================== VERIFIKATOR STATS ================== --}}
    @elseif ($user->role === 'Verifikator')
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-inbox-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['menunggu_verifikasi'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Verifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-arrow-right-circle fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['sudah_diteruskan'] ?? 0 }}</div>
                    <div class="small text-muted">Diteruskan ke Bendahara</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['revisi_dikembalikan'] ?? 0 }}</div>
                    <div class="small text-muted">Dikembalikan Revisi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['selesai'] ?? 0 }}</div>
                    <div class="small text-muted">SPJ Selesai</div>
                </div>
            </div>
        </div>

    {{-- ================== BENDAHARA STATS ================== --}}
    @elseif ($user->role === 'Bendahara')
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['menunggu_pencairan'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Pencairan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['revisi_dikembalikan'] ?? 0 }}</div>
                    <div class="small text-muted">Dikembalikan Revisi</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-extrabold text-dark">{{ $stats['selesai_dicairkan'] ?? 0 }}</div>
                    <div class="small text-muted">Selesai Dicairkan</div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- Akses Cepat --}}
<div class="row g-3">
    @if ($user->role === 'Administrator')
        <div class="col-12 col-md-4">
            <a href="{{ route('admin.users') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3"><i class="bi bi-people-fill fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Data User & Role</div><small class="text-muted">Kelola akun dan hak akses</small></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('admin.spj.index') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3"><i class="bi bi-folder2-open fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Data Pengajuan SPJ</div><small class="text-muted">Pantau seluruh SPJ</small></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('admin.spj.history') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3"><i class="bi bi-clock-history fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Riwayat Pengajuan</div><small class="text-muted">Arsip SPJ selesai</small></div>
                </div>
            </a>
        </div>
    @elseif ($user->isBidang())
        <div class="col-12 col-md-4">
            <a href="{{ route('bidang.spj.create') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3"><i class="bi bi-plus-circle fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Buat Pengajuan Baru</div><small class="text-muted">Input SPJ baru</small></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('bidang.spj.index') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-3"><i class="bi bi-file-earmark-check fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Pengajuan Saya</div><small class="text-muted">Kelola berkas SPJ</small></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('bidang.spj.history') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3"><i class="bi bi-clock-history fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Riwayat Pengajuan</div><small class="text-muted">Lacak proses SPJ</small></div>
                </div>
            </a>
        </div>
    @elseif ($user->role === 'Verifikator')
        <div class="col-12 col-md-6">
            <a href="{{ route('verifikator.spj.index') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-3 p-3"><i class="bi bi-inbox-fill fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Pengajuan Masuk</div><small class="text-muted">Periksa kelengkapan SPJ</small></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6">
            <a href="{{ route('verifikator.spj.history') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3"><i class="bi bi-patch-check-fill fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Riwayat Verifikasi</div><small class="text-muted">SPJ yang telah diperiksa</small></div>
                </div>
            </a>
        </div>
    @elseif ($user->role === 'Bendahara')
        <div class="col-12 col-md-6">
            <a href="{{ route('bendahara.spj.index') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3"><i class="bi bi-cash-coin fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Pengajuan Masuk</div><small class="text-muted">Proses pencairan dana</small></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6">
            <a href="{{ route('bendahara.spj.history') }}" class="card border-0 shadow-sm rounded-3 text-decoration-none h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3"><i class="bi bi-journal-check fs-4"></i></div>
                    <div><div class="fw-bold text-dark">Riwayat Pengajuan</div><small class="text-muted">Arsip pencairan SPJ</small></div>
                </div>
            </a>
        </div>
    @endif
</div>
@endsection
