@extends('layouts.app')

@section('title', 'Detail SPJ - Admin')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="fw-bold mb-1"><i class="bi bi-file-text text-primary me-2"></i>Detail Pengajuan SPJ</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('admin.spj.index') }}" class="text-decoration-none">Data SPJ</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $spj->nomor_spj }}</li>
            </ol>
        </nav>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end gap-2">
        <a href="{{ route('laporan.lembar-kendali', $spj->id) }}" target="_blank" class="btn btn-outline-danger shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak Bukti SPJ
        </a>
        <a href="{{ route('admin.spj.index') }}" class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Informasi Utama -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom pt-4 pb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-card-text text-primary me-2"></i>Data Pengajuan</h6>
                    @include('components.spj-status', ['status' => $spj->status])
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted small">Nomor SPJ</div>
                    <div class="col-sm-8 fw-bold text-dark">{{ $spj->nomor_spj }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted small">Sub Kegiatan</div>
                    <div class="col-sm-8 text-dark">{{ $spj->sub_kegiatan }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted small">Uraian</div>
                    <div class="col-sm-8 text-dark">{{ $spj->uraian }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted small">Jumlah Uang</div>
                    <div class="col-sm-8 fw-bold text-dark fs-5">Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}</div>
                </div>
                <div class="row">
                    <div class="col-sm-4 text-muted small">Bidang Pengaju</div>
                    <div class="col-sm-8 text-dark">
                        <strong>{{ $spj->user->name ?? '-' }}</strong> 
                        <span class="badge bg-light text-dark border ms-1">{{ $spj->user->role ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bukti Pembayaran -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom pt-4 pb-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-receipt text-primary me-2"></i>Bukti Pembayaran / Nota</h6>
            </div>
            <div class="card-body p-4 text-center">
                @if ($spj->bukti_pembayaran && \Illuminate\Support\Facades\Storage::disk('public')->exists($spj->bukti_pembayaran))
                    @php
                        $isPdf = \Illuminate\Support\Str::endsWith(strtolower($spj->bukti_pembayaran), '.pdf');
                    @endphp

                    @if($isPdf)
                        <div class="p-3 bg-light rounded-3 text-center">
                            <div class="display-5 text-danger mb-2">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </div>
                            <div class="fw-bold small text-dark mb-1">Dokumen Lampiran SPJ (PDF)</div>
                            <div class="text-muted small mb-3">
                                {{ basename($spj->bukti_pembayaran) }}
                            </div>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ asset('storage/' . $spj->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-eye me-1"></i> Buka PDF
                                </a>
                                <a href="{{ asset('storage/' . $spj->bukti_pembayaran) }}" download class="btn btn-sm btn-danger">
                                    <i class="bi bi-download me-1"></i> Unduh
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="position-relative d-inline-block">
                            <img src="{{ asset('storage/' . $spj->bukti_pembayaran) }}" 
                                 alt="Bukti Pembayaran" 
                                 class="img-fluid rounded shadow-sm border" 
                                 style="max-height: 400px; cursor: pointer;"
                                 data-bs-toggle="modal" 
                                 data-bs-target="#imageModal">
                            
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#imageModal">
                                    <i class="bi bi-zoom-in me-1"></i> Perbesar Gambar
                                </button>
                                <a href="{{ asset('storage/' . $spj->bukti_pembayaran) }}" download class="btn btn-outline-secondary btn-sm ms-2">
                                    <i class="bi bi-download me-1"></i> Unduh
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="py-4 text-muted">
                        <i class="bi bi-file-earmark-x fs-1 d-block mb-2 opacity-50"></i>
                        <span class="small d-block">Belum ada bukti pembayaran yang diunggah.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Info Waktu & Catatan -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom pt-4 pb-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Sistem</h6>
            </div>
            <div class="card-body p-4 small">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <span class="text-muted d-block">Dibuat pada:</span>
                        <span class="text-dark">{{ $spj->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                    <li class="mb-2">
                        <span class="text-muted d-block">Dikirim pada:</span>
                        <span class="text-dark">{{ $spj->tanggal_dikirim ? \Carbon\Carbon::parse($spj->tanggal_dikirim)->format('d/m/Y H:i') : '-' }}</span>
                    </li>
                    <li class="mb-2">
                        <span class="text-muted d-block">Diverifikasi pada:</span>
                        <span class="text-dark">{{ $spj->tanggal_verifikasi ? \Carbon\Carbon::parse($spj->tanggal_verifikasi)->format('d/m/Y H:i') : '-' }}</span>
                    </li>
                    <li class="mb-0">
                        <span class="text-muted d-block">Diselesaikan pada:</span>
                        <span class="text-dark">{{ $spj->tanggal_finalisasi ? \Carbon\Carbon::parse($spj->tanggal_finalisasi)->format('d/m/Y H:i') : '-' }}</span>
                    </li>
                </ul>

                @if($spj->catatan_verifikator || $spj->catatan_bendahara)
                    <hr>
                    <h6 class="fw-bold text-danger mb-2">Catatan Revisi</h6>
                    @if($spj->catatan_verifikator)
                        <div class="alert alert-warning p-2 mb-2 small">
                            <strong class="d-block text-dark">Dari Verifikator:</strong>
                            {{ $spj->catatan_verifikator }}
                        </div>
                    @endif
                    @if($spj->catatan_bendahara)
                        <div class="alert alert-danger p-2 mb-0 small">
                            <strong class="d-block text-dark">Dari Bendahara:</strong>
                            {{ $spj->catatan_bendahara }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <!-- Timeline Riwayat Pengajuan -->
        @include('components.spj-timeline', ['spj' => $spj])
    </div>
</div>

<!-- Modal Gambar Ukuran Besar -->
@if ($spj->bukti_pembayaran && \Illuminate\Support\Facades\Storage::disk('public')->exists($spj->bukti_pembayaran))
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom">
                    <h6 class="modal-title fw-bold text-dark" id="imageModalLabel">
                        <i class="bi bi-image me-1"></i> Bukti Pembayaran: {{ $spj->nomor_spj }}
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-3 bg-dark">
                    <img src="{{ asset('storage/' . $spj->bukti_pembayaran) }}" 
                         alt="Bukti Pembayaran Penuh" 
                         class="img-fluid rounded shadow" 
                         style="max-height: 80vh;">
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
