@extends('layouts.app')

@section('title', 'Riwayat Pengajuan SPJ')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pengajuan SPJ</h4>
        <p class="text-muted small mb-0">Arsip riwayat pengajuan SPJ yang telah diverifikasi dan diproses di tingkat dinas.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end gap-2">
        <a href="{{ route('laporan.show', ['jenis' => 'selesai', 'output' => 'print']) }}" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Pencairan (PDF)
        </a>
        <a href="{{ route('laporan.show', ['jenis' => 'selesai', 'output' => 'csv']) }}" class="btn btn-outline-success btn-sm fw-semibold shadow-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="ps-3" style="width: 50px;">No</th>
                    <th>Nomor SPJ</th>
                    <th>Bidang Pengaju</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Sub Kegiatan</th>
                    <th>Jumlah Uang</th>
                    <th>Status Akhir</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatList as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $riwayatList->firstItem() + $index }}</td>
                        <td class="fw-bold text-primary">{{ $spj->nomor_spj }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $spj->user->name ?? '-' }}</div>
                            <small class="text-muted">{{ $spj->user->role ?? '-' }}</small>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                        <td>{{ $spj->sub_kegiatan }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}</td>
                        <td>
                            @if ($spj->status === 'SELESAI')
                                <span class="badge bg-success">SELESAI</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $spj->status }}</span>
                            @endif
                        </td>
                        <td class="text-center pe-3">
                            <button type="button" class="btn btn-sm btn-outline-danger shadow-sm rounded-3" data-bs-toggle="modal" data-bs-target="#deleteRiwayatModal{{ $spj->id }}" title="Hapus Riwayat">
                                <i class="bi bi-trash"></i>
                            </button>

                            <!-- Modal Konfirmasi Hapus -->
                            <div class="modal fade text-start" id="deleteRiwayatModal{{ $spj->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-bold text-danger">
                                                <i class="bi bi-exclamation-triangle-fill me-1"></i> Hapus Riwayat?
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
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <div class="fw-semibold">Belum ada riwayat pengajuan SPJ yang selesai</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($riwayatList->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $riwayatList->links() }}
        </div>
    @endif
</div>
@endsection
