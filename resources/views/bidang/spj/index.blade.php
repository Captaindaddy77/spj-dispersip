@extends('layouts.app')

@section('title', 'Pengajuan Saya')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-file-earmark-check text-primary me-2"></i>Daftar Pengajuan Saya</h4>
        <p class="text-muted small mb-0">Kelola dan pantau seluruh berkas pengajuan SPJ yang Anda buat.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('bidang.spj.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-plus-circle"></i>
            <span>Buat Pengajuan Baru</span>
        </a>
    </div>
</div>

<!-- Filter dan Pencarian -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('bidang.spj.index') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0 ps-0" placeholder="Cari Nomor SPJ, Sub Kegiatan, Uraian...">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control form-control-sm" title="Tanggal Pengajuan">
            </div>
            <div class="col-12 col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="DRAFT" {{ request('status') === 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                    <option value="DIKIRIM_KE_VERIFIKATOR" {{ request('status') === 'DIKIRIM_KE_VERIFIKATOR' ? 'selected' : '' }}>DIKIRIM KE VERIFIKATOR</option>
                    <option value="REVISI_VERIFIKATOR" {{ request('status') === 'REVISI_VERIFIKATOR' ? 'selected' : '' }}>REVISI VERIFIKATOR</option>
                    <option value="DIKIRIM_KE_BENDAHARA" {{ request('status') === 'DIKIRIM_KE_BENDAHARA' ? 'selected' : '' }}>DIKIRIM KE BENDAHARA</option>
                    <option value="SELESAI" {{ request('status') === 'SELESAI' ? 'selected' : '' }}>SELESAI</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm flex-grow-1">Filter</button>
                @if(request()->hasAny(['q', 'status', 'tanggal']))
                    <a href="{{ route('bidang.spj.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabel Pengajuan SPJ -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="ps-3" style="width: 50px;">No</th>
                    <th>Nomor SPJ</th>
                    <th>Tanggal</th>
                    <th>Bidang</th>
                    <th>Sub Kegiatan</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th class="text-center pe-3" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuanList as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $pengajuanList->firstItem() + $index }}</td>
                        <td>
                            <a href="{{ route('bidang.spj.show', $spj->id) }}" class="fw-bold text-decoration-none text-primary">
                                {{ $spj->nomor_spj }}
                            </a>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $spj->user->name ?? '-' }}</div>
                            <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $spj->user->role ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 230px;" title="{{ $spj->sub_kegiatan }}">
                                {{ $spj->sub_kegiatan }}
                            </div>
                        </td>
                        <td class="fw-bold text-dark text-nowrap">
                            Rp{{ number_format($spj->jumlah_uang, 0, ',', '.') }}
                        </td>
                        <td>
                            @include('components.spj-status', ['status' => $spj->status])
                            @if ($spj->sisa_waktu_hapus)
                                <div class="mt-1">
                                    <span class="badge bg-{{ $spj->sisa_waktu_hapus['badge'] }}-subtle text-{{ $spj->sisa_waktu_hapus['badge'] }} border border-{{ $spj->sisa_waktu_hapus['badge'] }}-subtle small countdown-timer" 
                                          data-expire="{{ $spj->sisa_waktu_hapus['expire_timestamp'] }}"
                                          data-prefix="{{ $spj->status === 'DRAFT' ? 'Hapus draft dlm' : 'Hapus dlm' }}"
                                          title="Batas retensi sistem: {{ $spj->sisa_waktu_hapus['expire_at']->translatedFormat('d M Y H:i') }} WITA">
                                        <i class="bi {{ $spj->sisa_waktu_hapus['icon'] }} me-1"></i><span class="countdown-text">{{ $spj->sisa_waktu_hapus['label'] }}</span>
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td class="text-center pe-3">
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Tombol Detail (Selalu Ada) -->
                                <a href="{{ route('bidang.spj.show', $spj->id) }}" class="btn btn-outline-primary" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <!-- Tombol Edit & Hapus (MUNCUL JIKA STATUS MASIH DRAFT ATAU REVISI VERIFIKATOR) -->
                                @if (in_array($spj->status, ['DRAFT', 'REVISI_VERIFIKATOR']))
                                    <a href="{{ route('bidang.spj.edit', $spj->id) }}" class="btn btn-outline-warning" title="Edit Pengajuan">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if ($spj->status === 'DRAFT')
                                        <button type="button" class="btn btn-outline-danger" title="Hapus Pengajuan" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $spj->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                @endif
                            </div>

                            <!-- Modal Konfirmasi Hapus -->
                            @if ($spj->status === 'DRAFT')
                                <div class="modal fade text-start" id="deleteModal{{ $spj->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                        <div class="modal-content">
                                            <div class="modal-header border-0 pb-0">
                                                <h6 class="modal-title fw-bold text-danger">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Hapus Pengajuan?
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body small">
                                                Apakah Anda yakin ingin menghapus SPJ <strong>{{ $spj->nomor_spj }}</strong>? Tindakan ini tidak dapat dibatalkan.
                                            </div>
                                            <div class="modal-footer border-0 pt-0">
                                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('bidang.spj.destroy', $spj->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                            @endif
                            
                            
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <div class="fw-semibold">Belum ada data pengajuan SPJ</div>
                            <small>Klik tombol "Buat Pengajuan Baru" di atas untuk menambahkan berkas SPJ baru.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pengajuanList->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $pengajuanList->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const countdownElements = document.querySelectorAll('.countdown-timer');
    if (countdownElements.length === 0) return;

    function updateCountdowns() {
        const now = Math.floor(Date.now() / 1000);

        countdownElements.forEach(el => {
            const expire = parseInt(el.getAttribute('data-expire'), 10);
            const prefix = el.getAttribute('data-prefix') || 'Hapus dlm';
            const textEl = el.querySelector('.countdown-text');
            const diff = expire - now;

            if (diff <= 0) {
                if (textEl) textEl.textContent = 'Kedaluwarsa (akan segera dihapus)';
                el.classList.remove('bg-warning-subtle', 'text-warning', 'border-warning-subtle');
                el.classList.add('bg-danger-subtle', 'text-danger', 'border-danger-subtle');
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

                if (diff <= 86400) {
                    el.classList.remove('bg-secondary-subtle', 'text-secondary', 'border-secondary-subtle');
                    el.classList.add('bg-warning-subtle', 'text-warning', 'border-warning-subtle');
                }
                if (diff <= 3600) {
                    el.classList.remove('bg-warning-subtle', 'text-warning', 'border-warning-subtle');
                    el.classList.add('bg-danger-subtle', 'text-danger', 'border-danger-subtle');
                }
            }
        });
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);
});
</script>
@endpush
@endsection
