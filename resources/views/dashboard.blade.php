@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 bg-primary text-white shadow-sm rounded-4 overflow-hidden position-relative">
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

<div class="row g-4">
    <!-- Informasi Profil Akun -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>
                    <h5 class="card-title fw-bold mb-0">Informasi Pengguna</h5>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted ps-0" style="width: 35%;">Nama</td>
                            <td class="fw-semibold">: {{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Email</td>
                            <td class="fw-semibold">: {{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Role</td>
                            <td class="fw-semibold">: 
                                <span class="badge {{ $user->isBidang() ? 'bg-success' : ($user->role === 'Administrator' ? 'bg-danger' : ($user->role === 'Verifikator' ? 'bg-info text-dark' : 'bg-warning text-dark')) }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Kategori</td>
                            <td class="fw-semibold">: 
                                @if ($user->isBidang())
                                    <span class="text-success fw-bold">User Bidang (Pembuat SPJ)</span>
                                @elseif ($user->role === 'Administrator')
                                    <span class="text-danger fw-bold">Administrator Sistem</span>
                                @elseif ($user->role === 'Verifikator')
                                    <span class="text-info fw-bold">Pemeriksa Berkas SPJ</span>
                                @elseif ($user->role === 'Bendahara')
                                    <span class="text-warning fw-bold">Pencairan Dana SPJ</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Wewenang & Hak Akses Sesuai Role -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-info bg-opacity-10 text-info p-2 rounded-3">
                        <i class="bi bi-shield-lock-fill fs-5"></i>
                    </div>
                    <h5 class="card-title fw-bold mb-0">Tugas & Hak Akses</h5>
                </div>
            </div>
            <div class="card-body">
                @if ($user->role === 'Administrator')
                    <p class="text-muted small mb-2">Memiliki kontrol penuh sistem:</p>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Manajemen akun user & role</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Konfigurasi aplikasi & database</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Monitoring aktivitas sistem</li>
                    </ul>
                @elseif ($user->role === 'Verifikator')
                    <p class="text-muted small mb-2">Pemeriksaan kelengkapan dan keabsahan SPJ:</p>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><i class="bi bi-check-circle text-info me-1"></i> Memeriksa pengajuan SPJ dari Bidang</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-info me-1"></i> Memberi catatan revisi jika berkas kurang</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-info me-1"></i> Meneruskan SPJ yang valid ke Bendahara</li>
                    </ul>
                @elseif ($user->role === 'Bendahara')
                    <p class="text-muted small mb-2">Pemeriksaan akhir anggaran & pencairan:</p>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><i class="bi bi-check-circle text-warning me-1"></i> Memeriksa SPJ yang telah diverifikasi</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-warning me-1"></i> Memberi catatan revisi bendahara jika perlu</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-warning me-1"></i> Finalisasi dan pembayaran SPJ (Selesai)</li>
                    </ul>
                @elseif ($user->isBidang())
                    <p class="text-muted small mb-2">Unit pelaksana kegiatan (User Bidang):</p>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Menginput nomor SPJ resmi secara manual</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Mengisi rincian sub kegiatan & jumlah uang</li>
                        <li class="mb-1"><i class="bi bi-check-circle text-success me-1"></i> Mengirim berkas ke Verifikator</li>
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Status Database & Fondasi Sistem -->
    <div class="col-12 col-lg-4">
        <div class="card h-100 border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-success bg-opacity-10 text-success p-2 rounded-3">
                        <i class="bi bi-database-check fs-5"></i>
                    </div>
                    <h5 class="card-title fw-bold mb-0">Status Sistem & Data</h5>
                </div>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>Database MySQL</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Terhubung (spj_dispersip)</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>Tabel <code>pengajuan_spj</code></span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Siap (Tersedia)</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>Model <code>PengajuanSpj</code></span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Terkonfigurasi</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>Relasi User & PengajuanSpj</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">1 to Many (Aktif)</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
