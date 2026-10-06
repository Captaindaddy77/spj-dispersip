@extends('layouts.app')

@section('title', 'Data Pengajuan SPJ')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-folder2-open text-primary me-2"></i>Data Seluruh Pengajuan SPJ</h4>
        <p class="text-muted small mb-0">Daftar semua berkas pengajuan SPJ dari seluruh bidang di lingkungan Dispersip.</p>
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
                    <th>Tanggal</th>
                    <th>Sub Kegiatan</th>
                    <th>Jumlah Uang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuanList as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $pengajuanList->firstItem() + $index }}</td>
                        <td class="fw-bold text-primary">{{ $spj->nomor_spj }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $spj->user->name ?? '-' }}</div>
                            <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $spj->user->role ?? '-' }}</span>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                        <td>{{ $spj->sub_kegiatan }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}</td>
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <div class="fw-semibold">Belum ada data pengajuan SPJ di sistem</div>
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
