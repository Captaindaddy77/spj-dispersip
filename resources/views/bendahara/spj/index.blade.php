@extends('layouts.app')

@section('title', 'Pengajuan Masuk - Bendahara')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-cash-coin text-warning me-2"></i>Pengajuan Masuk (Bendahara)</h4>
        <p class="text-muted small mb-0">Berkas SPJ yang telah lolos verifikasi dan siap untuk ditelaah pencairan anggarannya.</p>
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
                    <th>Tanggal Masuk</th>
                    <th>Sub Kegiatan</th>
                    <th>Jumlah Uang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuanMasuk as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $pengajuanMasuk->firstItem() + $index }}</td>
                        <td class="fw-bold text-primary">{{ $spj->nomor_spj }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $spj->user->name ?? '-' }}</div>
                            <span class="badge bg-light text-dark border" style="font-size: 0.7rem;">{{ $spj->user->role ?? '-' }}</span>
                        </td>
                        <td class="small">{{ $spj->tanggal_verifikasi ? \Carbon\Carbon::parse($spj->tanggal_verifikasi)->translatedFormat('d M Y H:i') : '-' }}</td>
                        <td>{{ $spj->sub_kegiatan }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($spj->jumlah_uang, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-warning text-dark">DIKIRIM KE BENDAHARA</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-cash-coin fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            <div class="fw-semibold">Tidak ada pengajuan masuk ke bendahara saat ini</div>
                            <small>Pengajuan yang telah lolos dari Verifikator akan masuk ke antrean ini.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pengajuanMasuk->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $pengajuanMasuk->links() }}
        </div>
    @endif
</div>
@endsection
