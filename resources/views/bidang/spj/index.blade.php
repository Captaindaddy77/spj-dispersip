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
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('bidang.spj.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0 ps-0" placeholder="Cari nomor SPJ atau sub kegiatan...">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="DRAFT" {{ request('status') === 'DRAFT' ? 'selected' : '' }}>DRAFT (Belum Dikirim)</option>
                    <option value="DIKIRIM_KE_VERIFIKATOR" {{ request('status') === 'DIKIRIM_KE_VERIFIKATOR' ? 'selected' : '' }}>DIKIRIM KE VERIFIKATOR</option>
                    <option value="REVISI_VERIFIKATOR" {{ request('status') === 'REVISI_VERIFIKATOR' ? 'selected' : '' }}>REVISI VERIFIKATOR</option>
                    <option value="DIKIRIM_KE_BENDAHARA" {{ request('status') === 'DIKIRIM_KE_BENDAHARA' ? 'selected' : '' }}>DIKIRIM KE BENDAHARA</option>
                    <option value="REVISI_BENDAHARA" {{ request('status') === 'REVISI_BENDAHARA' ? 'selected' : '' }}>REVISI BENDAHARA</option>
                    <option value="SELESAI" {{ request('status') === 'SELESAI' ? 'selected' : '' }}>SELESAI</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary flex-grow-1">Filter</button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('bidang.spj.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabel Pengajuan SPJ -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="ps-3" style="width: 50px;">No</th>
                    <th>Nomor SPJ</th>
                    <th>Tanggal</th>
                    <th>Sub Kegiatan</th>
                    <th>Jumlah Uang</th>
                    <th>Bukti</th>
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
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 230px;" title="{{ $spj->sub_kegiatan }}">
                                {{ $spj->sub_kegiatan }}
                            </div>
                        </td>
                        <td class="fw-bold text-dark text-nowrap">
                            Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($spj->bukti_pembayaran)
                                <span class="badge bg-success-subtle text-success border border-success-subtle" title="Ada file bukti">
                                    <i class="bi bi-image"></i> Ada
                                </span>
                            @else
                                <span class="badge bg-light text-muted border" title="Belum upload bukti">
                                    <i class="bi bi-dash"></i>
                                </span>
                            @endif
                        </td>
                        <td>
                            @if ($spj->status === 'DRAFT')
                                <span class="badge bg-secondary">DRAFT</span>
                            @elseif ($spj->status === 'DIKIRIM_KE_VERIFIKATOR')
                                <span class="badge bg-primary">DIKIRIM KE VERIFIKATOR</span>
                            @elseif ($spj->status === 'REVISI_VERIFIKATOR')
                                <span class="badge bg-danger">REVISI VERIFIKATOR</span>
                            @elseif ($spj->status === 'DIKIRIM_KE_BENDAHARA')
                                <span class="badge bg-warning text-dark">DIKIRIM KE BENDAHARA</span>
                            @elseif ($spj->status === 'REVISI_BENDAHARA')
                                <span class="badge bg-danger">REVISI BENDAHARA</span>
                            @elseif ($spj->status === 'SELESAI')
                                <span class="badge bg-success">SELESAI</span>
                            @endif
                        </td>
                        <td class="text-center pe-3">
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Tombol Detail (Selalu Ada) -->
                                <a href="{{ route('bidang.spj.show', $spj->id) }}" class="btn btn-outline-primary" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <!-- Tombol Edit & Hapus (HANYA MUNCUL JIKA STATUS MASIH DRAFT) -->
                                @if ($spj->status === 'DRAFT')
                                    <a href="{{ route('bidang.spj.edit', $spj->id) }}" class="btn btn-outline-warning" title="Edit Pengajuan">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" title="Hapus Pengajuan" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $spj->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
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
@endsection
