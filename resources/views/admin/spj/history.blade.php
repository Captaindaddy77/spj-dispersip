@extends('layouts.app')

@section('title', 'Riwayat Pengajuan SPJ')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pengajuan SPJ</h4>
        <p class="text-muted small mb-0">Arsip riwayat pengajuan SPJ yang telah diverifikasi dan diproses di tingkat dinas.</p>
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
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
