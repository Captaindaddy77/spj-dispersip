@extends('layouts.app')

@section('title', 'Data Pengajuan SPJ - Admin')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h4 class="fw-bold mb-1"><i class="bi bi-folder-fill text-primary me-2"></i>Data Pengajuan SPJ</h4>
        <p class="text-muted small mb-0">Pemantauan seluruh pengajuan dari semua bidang. Akses hanya-baca (ReadOnly).</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end gap-2">
        @php
            $exportParams = array_filter([
                'jenis' => 'rekap-periode',
                'bidang' => request('bidang'),
                'status' => request('status'),
                'tanggal_mulai' => request('tanggal'),
                'tanggal_selesai' => request('tanggal'),
            ], fn($v) => $v !== null && $v !== '');
        @endphp
        <a href="{{ route('laporan.hasil', array_merge($exportParams, ['output' => 'print'])) }}" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak Rekap (PDF)
        </a>
        <a href="{{ route('laporan.hasil', array_merge($exportParams, ['output' => 'csv'])) }}" class="btn btn-outline-success btn-sm fw-semibold shadow-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
        </a>
    </div>
</div>

<!-- Filter dan Pencarian -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.spj.index') }}" method="GET" class="row g-3 align-items-center">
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
                <select name="bidang" class="form-select form-select-sm mb-2">
                    <option value="">-- Semua Bidang --</option>
                    <option value="Sekretariat" {{ request('bidang') === 'Sekretariat' ? 'selected' : '' }}>Sekretariat</option>
                    <option value="BINWAS" {{ request('bidang') === 'BINWAS' ? 'selected' : '' }}>BINWAS</option>
                    <option value="Pengelolaan Kearsipan" {{ request('bidang') === 'Pengelolaan Kearsipan' ? 'selected' : '' }}>Pengelolaan Kearsipan</option>
                    <option value="PPKM" {{ request('bidang') === 'PPKM' ? 'selected' : '' }}>PPKM</option>
                </select>
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="DRAFT" {{ request('status') === 'DRAFT' ? 'selected' : '' }}>DRAFT</option>
                    <option value="DIKIRIM_KE_VERIFIKATOR" {{ request('status') === 'DIKIRIM_KE_VERIFIKATOR' ? 'selected' : '' }}>DIKIRIM KE VERIFIKATOR</option>
                    <option value="REVISI_VERIFIKATOR" {{ request('status') === 'REVISI_VERIFIKATOR' ? 'selected' : '' }}>REVISI VERIFIKATOR</option>
                    <option value="DIKIRIM_KE_BENDAHARA" {{ request('status') === 'DIKIRIM_KE_BENDAHARA' ? 'selected' : '' }}>DIKIRIM KE BENDAHARA</option>
                    <option value="SELESAI" {{ request('status') === 'SELESAI' ? 'selected' : '' }}>SELESAI</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex flex-column gap-2">
                <button type="submit" class="btn btn-secondary btn-sm flex-grow-1">Filter</button>
                @if(request()->hasAny(['q', 'bidang', 'tanggal', 'status']))
                    <a href="{{ route('admin.spj.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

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
                    <th class="text-center pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuanList as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $pengajuanList->firstItem() + $index }}</td>
                        <td class="fw-bold text-primary">{{ $spj->nomor_spj }}</td>
                        <td class="small">{{ $spj->tanggal_pengajuan ? \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('d M Y') : '-' }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $spj->user->name ?? '-' }}</div>
                            <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $spj->user->role ?? '-' }}</span>
                        </td>
                        <td>{{ $spj->sub_kegiatan }}</td>
                        <td class="fw-bold text-dark">Rp{{ number_format($spj->jumlah_uang, 0, ',', '.') }}</td>
                        <td>
                            @include('components.spj-status', ['status' => $spj->status])
                        </td>
                        <td class="text-center pe-3">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.spj.show', $spj->id) }}" class="btn btn-sm btn-outline-primary shadow-sm rounded-3">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger shadow-sm rounded-3" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $spj->id }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            <!-- Modal Konfirmasi Hapus -->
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
                                            Apakah Anda yakin ingin menghapus SPJ <strong>{{ $spj->nomor_spj }}</strong> secara permanen beserta seluruh riwayatnya?
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('admin.spj.destroy', $spj->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus Permanen</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Belum ada pengajuan SPJ.</td>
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
