@extends('layouts.app')

@section('title', 'Detail Pengajuan SPJ - ' . $spj->nomor_spj)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <!-- Top Bar Navigation -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <a href="{{ route('verifikator.spj.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Pengajuan Masuk
                </a>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>{{ $spj->nomor_spj }}
                </h4>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('laporan.lembar-kendali', $spj->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-printer"></i>
                    <span>Cetak Bukti SPJ</span>
                </a>
                @if ($spj->status === 'DIKIRIM_KE_VERIFIKATOR')
                    <button type="button" class="btn btn-danger btn-sm d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#revisiModal">
                        <i class="bi bi-arrow-return-left"></i>
                        <span>KEMBALIKAN UNTUK REVISI</span>
                    </button>
                    <button type="button" class="btn btn-success btn-sm d-flex align-items-center gap-1 shadow-sm ms-2" data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="bi bi-check-circle"></i>
                        <span>SETUJUI</span>
                    </button>
                @endif
            </div>
        </div>

        <div class="row g-4">
            <!-- Data Utama Pengajuan -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom pt-4 pb-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0 text-dark">Rincian Pengajuan SPJ</h5>
                            <div>
                                @if ($spj->status === 'DIKIRIM_KE_VERIFIKATOR')
                                    <span class="badge bg-primary fs-6 px-3 py-2">MENUNGGU VERIFIKASI</span>
                                @elseif ($spj->status === 'REVISI_VERIFIKATOR')
                                    <span class="badge bg-danger fs-6 px-3 py-2">DIKEMBALIKAN (REVISI)</span>
                                @else
                                    <span class="badge bg-secondary fs-6 px-3 py-2">{{ str_replace('_', ' ', $spj->status) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-muted w-25 pb-3">Nomor SPJ</td>
                                        <td class="pb-3 fw-bold text-dark fs-6">{{ $spj->nomor_spj }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pb-3">Tgl. Pengajuan</td>
                                        <td class="pb-3 text-dark">{{ \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('l, d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pb-3">Bidang / User</td>
                                        <td class="pb-3 text-dark">{{ $spj->user->name }} <span class="text-muted small">({{ $spj->user->role }})</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pb-3">Sub Kegiatan</td>
                                        <td class="pb-3 text-dark">{{ $spj->sub_kegiatan }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pb-3">Jumlah Uang</td>
                                        <td class="pb-3">
                                            <span class="badge bg-success bg-opacity-10 text-success fs-6 px-3 py-2">
                                                Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted pt-3 border-top">Uraian / Keterangan</td>
                                        <td class="pt-3 text-dark text-break">
                                            {{ $spj->uraian }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Side Panel (Bukti & Sistem) -->
            <div class="col-12 col-lg-4 d-flex flex-column gap-4">
                
                <!-- Bukti Pembayaran -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom pt-4 pb-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-image text-primary me-2"></i>Bukti Pembayaran</h6>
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
                                    <div class="text-muted small mb-3 text-truncate" style="max-width: 250px; margin: 0 auto;">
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
                                         class="img-thumbnail rounded-3 shadow-sm cursor-pointer" 
                                         style="max-height: 220px; object-fit: cover; cursor: pointer;"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#imageModal">
                                    <div class="mt-2 text-center">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#imageModal">
                                            <i class="bi bi-zoom-in me-1"></i> Perbesar Bukti
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="py-4 text-muted">
                                <i class="bi bi-file-earmark-x fs-1 d-block mb-2 opacity-50"></i>
                                <span class="small d-block">Belum ada bukti pembayaran.</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Info Waktu -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom pt-4 pb-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Waktu</h6>
                    </div>
                    <div class="card-body p-4 small">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <span class="text-muted d-block">Dikirim pada:</span>
                                <span class="text-dark">{{ $spj->tanggal_dikirim ? \Carbon\Carbon::parse($spj->tanggal_dikirim)->format('d/m/Y H:i') : '-' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Timeline Riwayat Pengajuan -->
                @include('components.spj-timeline', ['spj' => $spj])
            </div>
        </div>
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
                <div class="modal-footer border-top bg-light py-2">
                    <a href="{{ asset('storage/' . $spj->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Tab Baru
                    </a>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Modal Revisi -->
@if ($spj->status === 'DIKIRIM_KE_VERIFIKATOR')
    <div class="modal fade text-start" id="revisiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold text-danger">
                        <i class="bi bi-arrow-return-left me-1"></i> Kembalikan untuk Revisi
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('verifikator.spj.revisi', $spj->id) }}" method="POST">
                    @csrf
                    <div class="modal-body small">
                        <p>Silakan tuliskan catatan revisi untuk User Bidang agar mereka dapat memperbaiki pengajuan ini.</p>
                        <div class="mb-3">
                            <label for="catatan_verifikator" class="form-label fw-bold">Catatan Revisi <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="catatan_verifikator" name="catatan_verifikator" rows="4" required minlength="10" placeholder="Contoh: Bukti pembayaran kurang jelas, mohon diupload ulang."></textarea>
                            <div class="form-text">Minimal 10 karakter.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-danger">Kirim Catatan Revisi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
<!-- Modal Approve -->
@if ($spj->status === 'DIKIRIM_KE_VERIFIKATOR')
    <div class="modal fade text-start" id="approveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold text-success">
                        <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi Persetujuan
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small">
                    Apakah Anda yakin ingin menyetujui pengajuan SPJ <strong>{{ $spj->nomor_spj }}</strong>?
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('verifikator.spj.approve', $spj->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">Ya, Setujui</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection
