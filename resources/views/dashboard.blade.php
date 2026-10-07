@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Header Sapaan --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 bg-white shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-3">
                            <i class="bi bi-shield-check me-1"></i> Sesi Aktif
                        </span>
                        <h2 class="fw-bold mb-2 text-dark">Selamat datang, {{ $user->name }}</h2>
                        <h5 class="fw-normal text-muted mb-3">
                            Role Anda: <strong class="badge bg-secondary bg-opacity-10 text-dark border fs-6">{{ $user->role }}</strong>
                            @if ($user->isBidang())
                                <span class="badge bg-success bg-opacity-10 text-success border ms-1 fs-6">User Bidang</span>
                            @endif
                        </h5>
                        <p class="mb-0 text-secondary">
                            Sistem Informasi Laporan Surat Pertanggungjawaban (SPJ)<br>
                            Dinas Perpustakaan dan Kearsipan Kota Banjarmasin.
                        </p>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end mt-4 mt-lg-0">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Banjarmasin" class="img-fluid drop-shadow" style="max-height: 220px;">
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
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['total_users'] ?? 0 }}</div>
                    <div class="small text-muted">Total User</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-folder-fill fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['total_pengajuan'] ?? 0 }}</div>
                    <div class="small text-muted">Total Pengajuan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['menunggu_verifikator'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Verifikator</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-hourglass-bottom fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['menunggu_bendahara'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Bendahara</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['revisi'] ?? 0 }}</div>
                    <div class="small text-muted">Revisi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-check-all fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['selesai'] ?? 0 }}</div>
                    <div class="small text-muted">Selesai</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small text-muted mb-1">Total Nilai SPJ (Selesai)</div>
                        <div class="fs-2 fw-bold text-success">Rp {{ number_format($stats['total_nilai_spj'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width:64px;height:64px">
                        <i class="bi bi-cash-coin fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 mt-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Statistik Per Bidang</h5>
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-3">
                            <h6 class="text-muted small">Sekretariat</h6>
                            <h3 class="fw-bold mb-0 text-primary">{{ $stats['bidang_sekretariat'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-3">
                            <h6 class="text-muted small">BINWAS</h6>
                            <h3 class="fw-bold mb-0 text-primary">{{ $stats['bidang_binwas'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-3">
                            <h6 class="text-muted small">Pengelolaan Kearsipan</h6>
                            <h3 class="fw-bold mb-0 text-primary">{{ $stats['bidang_pengelolaan'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-3">
                            <h6 class="text-muted small">PPKM</h6>
                            <h3 class="fw-bold mb-0 text-primary">{{ $stats['bidang_ppkm'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    {{-- ================== VERIFIKATOR STATS ================== --}}
    @elseif ($user->role === 'Verifikator')
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-inbox fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['menunggu_verifikasi'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Verifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['telah_diverifikasi'] ?? 0 }}</div>
                    <div class="small text-muted">Telah Diverifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['pengajuan_revisi'] ?? 0 }}</div>
                    <div class="small text-muted">Pengajuan Revisi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-calendar-day fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['pengajuan_hari_ini'] ?? 0 }}</div>
                    <div class="small text-muted">Pengajuan Hari Ini</div>
                </div>
            </div>
        </div>

    {{-- ================== BENDAHARA STATS ================== --}}
    @elseif ($user->role === 'Bendahara')
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-search fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['menunggu_pemeriksaan'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Pemeriksaan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-check-all fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['pengajuan_selesai'] ?? 0 }}</div>
                    <div class="small text-muted">Pengajuan Selesai</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px">
                        <i class="bi bi-arrow-return-left fs-4"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['pengajuan_revisi'] ?? 0 }}</div>
                    <div class="small text-muted">Pengajuan Revisi</div>
                </div>
            </div>
        </div>
        <div class="col-12 mt-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small text-muted mb-1">Total Nilai SPJ Selesai (Dicairkan)</div>
                        <div class="fs-2 fw-bold text-success">Rp {{ number_format($stats['total_nilai_spj'] ?? 0, 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width:64px;height:64px">
                        <i class="bi bi-cash-stack fs-1"></i>
                    </div>
                </div>
            </div>
        </div>

    {{-- ================== USER BIDANG STATS ================== --}}
    @elseif ($user->isBidang())
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="fs-3 fw-bold text-dark">{{ $stats['total_pengajuan'] ?? 0 }}</div>
                    <div class="small text-muted">Total Pengajuan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="fs-3 fw-bold text-secondary">{{ $stats['draft'] ?? 0 }}</div>
                    <div class="small text-muted">Draft</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="fs-3 fw-bold text-primary">{{ $stats['menunggu_verifikator'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Verifikator</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="fs-3 fw-bold text-warning">{{ $stats['menunggu_bendahara'] ?? 0 }}</div>
                    <div class="small text-muted">Menunggu Bendahara</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="fs-3 fw-bold text-danger">{{ $stats['revisi'] ?? 0 }}</div>
                    <div class="small text-muted">Revisi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-3 text-center">
                    <div class="fs-3 fw-bold text-success">{{ $stats['selesai'] ?? 0 }}</div>
                    <div class="small text-muted">Selesai</div>
                </div>
            </div>
        </div>
        
        <div class="col-12 mt-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Pengajuan Terbaru Saya</h6>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-secondary">
                                <th class="ps-3">Nomor SPJ</th>
                                <th>Tanggal</th>
                                <th>Sub Kegiatan</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengajuanTerbaru ?? [] as $spj)
                                <tr>
                                    <td class="ps-3 fw-bold text-primary">{{ $spj->nomor_spj }}</td>
                                    <td class="small">{{ $spj->tanggal_pengajuan ? $spj->tanggal_pengajuan->format('d/m/Y') : '-' }}</td>
                                    <td>{{ $spj->sub_kegiatan }}</td>
                                    <td class="fw-bold">Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($spj->status === \App\Models\PengajuanSpj::STATUS_DRAFT)
                                            <span class="badge bg-secondary">DRAFT</span>
                                        @elseif ($spj->status === \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR)
                                            <span class="badge bg-primary">DIKIRIM KE VERIFIKATOR</span>
                                        @elseif ($spj->status === \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR)
                                            <span class="badge bg-danger">REVISI VERIFIKATOR</span>
                                        @elseif ($spj->status === \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA)
                                            <span class="badge bg-warning text-dark">DIKIRIM KE BENDAHARA</span>
                                        @elseif ($spj->status === \App\Models\PengajuanSpj::STATUS_REVISI_BENDAHARA)
                                            <span class="badge bg-danger">REVISI BENDAHARA</span>
                                        @elseif ($spj->status === \App\Models\PengajuanSpj::STATUS_SELESAI)
                                            <span class="badge bg-success">SELESAI</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('bidang.spj.show', $spj->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted small">Belum ada pengajuan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
