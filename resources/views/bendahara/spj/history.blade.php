@extends('layouts.app')

@section('title', 'Riwayat Pengajuan - Bendahara')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-journal-check text-warning me-2"></i>Riwayat Pengajuan (Bendahara)</h4>
        <p class="text-muted small mb-0">Arsip pengajuan SPJ yang telah selesai dicairkan atau dikembalikan revisi.</p>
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
                    <th>Tanggal Finalisasi</th>
                    <th>Sub Kegiatan</th>
                    <th>Jumlah Uang</th>
                    <th>Status Berkas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPengajuan as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $riwayatPengajuan->firstItem() + $index }}</td>
                        <td class="fw-bold text-primary">{{ $spj->nomor_spj }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $spj->user->name ?? '-' }}</div>
                            <small class="text-muted">{{ $spj->user->role ?? '-' }}</small>
                        </td>
                        <td class="small">{{ $spj->tanggal_finalisasi ? \Carbon\Carbon::parse($spj->tanggal_finalisasi)->translatedFormat('d M Y H:i') : '-' }}</td>
                        <td>{{ $spj->sub_kegiatan }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}</td>
                        <td>
                            @if ($spj->status === 'SELESAI')
                                <span class="badge bg-success">SELESAI / DICAIRKAN</span>
                            @elseif ($spj->status === 'REVISI_BENDAHARA')
                                <span class="badge bg-danger">REVISI BENDAHARA</span>
                            @else
                                <span class="badge bg-secondary">{{ $spj->status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <div class="fw-semibold">Belum ada riwayat pengajuan SPJ yang diproses bendahara</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($riwayatPengajuan->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $riwayatPengajuan->links() }}
        </div>
    @endif
</div>
@endsection
