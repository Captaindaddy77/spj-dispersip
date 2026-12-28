@extends('layouts.app')

@section('title', 'Detail Pengajuan SPJ - ' . $spj->nomor_spj)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <!-- Top Bar Navigation -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <a href="{{ route('bidang.spj.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengajuan
                </a>
                <h4 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>{{ $spj->nomor_spj }}
                </h4>
            </div>

            <!-- Action Buttons: Edit and Delete -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('laporan.lembar-kendali', $spj->id) }}" target="_blank" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-printer"></i>
                    <span>Cetak Bukti SPJ</span>
                </a>
                @if (in_array($spj->status, [\App\Models\PengajuanSpj::STATUS_DRAFT, \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR]))
                    <a href="{{ route('bidang.spj.edit', $spj->id) }}" class="btn btn-warning btn-sm d-flex align-items-center gap-1 shadow-sm">
                        <i class="bi bi-pencil-square"></i>
                        <span>Edit Pengajuan</span>
                    </a>
                    
                    @if ($spj->status === 'DRAFT')
                    <button type="button" class="btn btn-danger btn-sm d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#deleteDetailModal">
                        <i class="bi bi-trash"></i>
                        <span>Hapus</span>
                    </button>
                    @endif
                @endif
                
                @if (in_array($spj->status, [\App\Models\PengajuanSpj::STATUS_DRAFT, \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR]))
                    <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-1 shadow-sm ms-2" data-bs-toggle="modal" data-bs-target="#kirimModal">
                        <i class="bi bi-send"></i>
                        <span>{{ $spj->status === 'DRAFT' ? 'Kirim ke Verifikator' : 'Kirim Ulang ke Verifikator' }}</span>
                    </button>
                @endif

                @if (!in_array($spj->status, [\App\Models\PengajuanSpj::STATUS_DRAFT, \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR]))
                    <span class="badge bg-secondary p-2 small">
                        <i class="bi bi-lock-fill me-1"></i> Terkunci (Sedang diproses)
                    </span>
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
                                @if ($spj->status === 'DRAFT')
                                    <span class="badge bg-secondary fs-6 px-3 py-2">DRAFT</span>
                                @elseif ($spj->status === 'DIKIRIM_KE_VERIFIKATOR')
                                    <span class="badge bg-primary fs-6 px-3 py-2">DIKIRIM KE VERIFIKATOR</span>
                                @elseif ($spj->status === 'REVISI_VERIFIKATOR')
                                    <span class="badge bg-danger fs-6 px-3 py-2">REVISI VERIFIKATOR</span>
                                @elseif ($spj->status === 'DIKIRIM_KE_BENDAHARA')
                                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">DIKIRIM KE BENDAHARA</span>
                                @elseif ($spj->status === 'SELESAI')
                                    <span class="badge bg-success fs-6 px-3 py-2">SELESAI</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        @if ($spj->sisa_waktu_hapus)
                            <div class="alert alert-{{ $spj->sisa_waktu_hapus['badge'] }} d-flex align-items-center gap-2 py-2 px-3 mb-4 rounded-3 small">
                                <i class="bi {{ $spj->sisa_waktu_hapus['icon'] }} fs-5"></i>
                                <div>
                                    <strong>Pemberitahuan Retensi:</strong> 
                                    <span class="countdown-timer" data-expire="{{ $spj->sisa_waktu_hapus['expire_timestamp'] }}" data-prefix="{{ $spj->status === 'DRAFT' ? 'Hapus draft dlm' : 'Hapus riwayat dlm' }}">
                                        <span class="countdown-text fw-bold">{{ $spj->sisa_waktu_hapus['label'] }}</span>
                                    </span> 
                                    (Batas sistem: <strong>{{ $spj->sisa_waktu_hapus['expire_at']->translatedFormat('l, d F Y H:i') }} WITA</strong>).
                                </div>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="small text-muted d-block">Nomor SPJ</label>
                                <span class="fw-bold fs-6 text-primary">{{ $spj->nomor_spj }}</span>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="small text-muted d-block">Tanggal Pengajuan</label>
                                <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('l, d F Y') }}</span>
                            </div>

                            <div class="col-12">
                                <label class="small text-muted d-block">Sub Kegiatan</label>
                                <span class="fw-semibold text-dark">{{ $spj->sub_kegiatan }}</span>
                            </div>

                            <div class="col-12">
                                <label class="small text-muted d-block">Jumlah Uang (Nominal)</label>
                                <div class="fs-4 fw-extrabold text-success">
                                    Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="small text-muted d-block">Uraian / Deskripsi Pengeluaran</label>
                                <div class="p-3 bg-light rounded-3 text-secondary" style="white-space: pre-line;">{{ $spj->uraian }}</div>
                            </div>
                        </div>

                        {{-- Catatan Verifikator atau Bendahara jika ada --}}
                        @if ($spj->catatan_verifikator || $spj->catatan_bendahara)
                            <hr class="my-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-chat-left-text-fill text-info me-2"></i>Catatan Pemeriksaan</h6>
                            
                            @if ($spj->catatan_verifikator)
                                <div class="alert alert-info border-0 mb-3">
                                    <div class="fw-bold small text-info-emphasis mb-1"><i class="bi bi-clipboard-check me-1"></i> Catatan Verifikator:</div>
                                    <div class="small">{{ $spj->catatan_verifikator }}</div>
                                </div>
                            @endif

                            @if ($spj->catatan_bendahara)
                                <div class="alert alert-warning border-0 mb-0">
                                    <div class="fw-bold small text-warning-emphasis mb-1"><i class="bi bi-cash-stack me-1"></i> Catatan Bendahara:</div>
                                    <div class="small">{{ $spj->catatan_bendahara }}</div>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan: Bukti Pembayaran & Info Pengaju -->
            <div class="col-12 col-lg-4">
                <!-- Card Bukti Pembayaran (JPG/PNG/PDF) -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom pt-4 pb-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-check text-primary me-2"></i>Bukti Pembayaran / Nota</h6>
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
                                <span class="small d-block">Belum ada bukti pembayaran yang diunggah.</span>
                                @if ($spj->status === 'DRAFT')
                                    <a href="{{ route('bidang.spj.edit', $spj->id) }}" class="btn btn-link btn-sm mt-1">
                                        Unggah Bukti Sekarang
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Info Pengaju & Waktu -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom pt-4 pb-3">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-info-circle text-primary me-2"></i>Informasi Sistem</h6>
                    </div>
                    <div class="card-body p-4 small">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2">
                                <span class="text-muted d-block">Bidang Pengaju:</span>
                                <strong class="text-dark">{{ $spj->user->name }}</strong> ({{ $spj->user->role }})
                            </li>
                            <li class="mb-2">
                                <span class="text-muted d-block">Dibuat pada:</span>
                                <span class="text-dark">{{ $spj->created_at->format('d/m/Y H:i') }}</span>
                            </li>
                            <li class="mb-0">
                                <span class="text-muted d-block">Terakhir Diperbarui:</span>
                                <span class="text-dark">{{ $spj->updated_at->format('d/m/Y H:i') }}</span>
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
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Timeline Riwayat Pengajuan -->
                @include('components.spj-timeline', ['spj' => $spj])
            </div>
        </div>
    </div>
</div>

<!-- Modal Gambar Ukuran Besar (Prompt 6) -->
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

<!-- Modal Konfirmasi Hapus -->
@if ($spj->status === 'DRAFT')
    <div class="modal fade text-start" id="deleteDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Hapus Pengajuan?
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small">
                    Apakah Anda yakin ingin menghapus SPJ <strong>{{ $spj->nomor_spj }}</strong>? Berkas ini akan dihapus permanen.
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('bidang.spj.destroy', $spj->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Modal Konfirmasi Kirim -->
@if (in_array($spj->status, [\App\Models\PengajuanSpj::STATUS_DRAFT, \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR]))
    <div class="modal fade text-start" id="kirimModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold text-primary">
                        <i class="bi bi-send-fill me-1"></i> Konfirmasi Kirim
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small">
                    <p class="mb-0">Apakah Anda yakin ingin mengirim pengajuan ini ke Verifikator?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('bidang.spj.kirim', $spj->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-send me-1"></i> Ya, Kirim
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const countdownElements = document.querySelectorAll('.countdown-timer');
    if (countdownElements.length === 0) return;

    let hasRedirected = false;

    function updateCountdowns() {
        const now = Math.floor(Date.now() / 1000);

        countdownElements.forEach(el => {
            const expire = parseInt(el.getAttribute('data-expire'), 10);
            const prefix = el.getAttribute('data-prefix') || 'Hapus dlm';
            const textEl = el.querySelector('.countdown-text');
            const diff = expire - now;

            if (diff <= 0) {
                if (textEl) textEl.textContent = 'Kedaluwarsa (akan segera dihapus)';
                
                // Jika waktu habis, arahkan otomatis kembali ke daftar pengajuan
                if (!hasRedirected) {
                    hasRedirected = true;
                    setTimeout(function () {
                        window.location.href = "{{ route('bidang.spj.index') }}";
                    }, 1200);
                }
            } else {
                const days = Math.floor(diff / 86400);
                const hours = Math.floor((diff % 86400) / 3600);
                const minutes = Math.floor((diff % 3600) / 60);
                const seconds = diff % 60;

                let formatted = '';
                if (days > 0) {
                    formatted = `${days}h ${hours}j ${minutes}m`;
                } else if (hours > 0) {
                    formatted = `${hours}j ${minutes}m ${seconds < 10 ? '0' : ''}${seconds}d`;
                } else {
                    formatted = `${minutes}m ${seconds < 10 ? '0' : ''}${seconds}d`;
                }

                if (textEl) textEl.textContent = `${prefix} ${formatted}`;
            }
        });
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);
});
</script>
@endpush
@endsection
