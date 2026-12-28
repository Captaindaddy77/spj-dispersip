@extends('layouts.app')

@section('title', 'Riwayat Pengajuan SPJ')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pengajuan SPJ</h4>
        <p class="text-muted small mb-0">Daftar pengajuan SPJ Anda yang telah dikirim ke Verifikator atau telah diselesaikan.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex flex-wrap justify-content-md-end gap-2">
        <a href="{{ route('laporan.show', ['jenis' => 'rekap-periode', 'output' => 'print']) }}" target="_blank" class="btn btn-outline-danger btn-sm fw-semibold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak Rekap SPJ (PDF)
        </a>
        <a href="{{ route('laporan.show', ['jenis' => 'rekap-periode', 'output' => 'csv']) }}" class="btn btn-outline-success btn-sm fw-semibold shadow-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
        </a>
        <a href="{{ route('bidang.spj.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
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
                    <th>Tanggal Pengajuan</th>
                    <th>Sub Kegiatan</th>
                    <th>Jumlah Uang</th>
                    <th>Status Berkas</th>
                    <th class="text-center pe-3" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatList as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $riwayatList->firstItem() + $index }}</td>
                        <td class="fw-bold text-primary">{{ $spj->nomor_spj }}</td>
                        <td class="small">{{ \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                        <td class="fw-semibold text-dark">{{ $spj->sub_kegiatan }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}</td>
                        <td>
                            @if ($spj->status === 'DIKIRIM_KE_VERIFIKATOR')
                                <span class="badge bg-primary">DIKIRIM KE VERIFIKATOR</span>
                            @elseif ($spj->status === 'REVISI_VERIFIKATOR')
                                <span class="badge bg-danger">REVISI VERIFIKATOR</span>
                            @elseif ($spj->status === 'DIKIRIM_KE_BENDAHARA')
                                <span class="badge bg-warning text-dark">DIKIRIM KE BENDAHARA</span>
                            @elseif ($spj->status === 'REVISI_BENDAHARA')
                                <span class="badge bg-danger">REVISI BENDAHARA</span>
                            @elseif ($spj->status === 'SELESAI')
                                <span class="badge bg-success">SELESAI</span>
                            @else
                                <span class="badge bg-secondary">{{ $spj->status }}</span>
                            @endif
                        </td>
                        <td class="text-center pe-3">
                            <a href="{{ route('bidang.spj.show', $spj->id) }}" class="btn btn-outline-primary btn-sm" title="Lihat Detail">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-clock-history fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <div class="fw-semibold">Belum ada riwayat pengajuan SPJ</div>
                            <small>Pengajuan yang telah dikirim ke Verifikator akan otomatis tercatat di sini.</small>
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
