@extends('layouts.app')

@section('title', 'Pengajuan Masuk - Bendahara')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-cash-coin text-warning me-2"></i>Pengajuan Masuk (Bendahara)</h4>
        <p class="text-muted small mb-0">Berkas SPJ yang telah lolos verifikasi dan siap untuk ditelaah pencairan anggarannya.</p>
    </div>
</div>

<!-- Filter dan Pencarian -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('bendahara.spj.index') }}" method="GET" class="row g-3 align-items-center">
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
                <select name="bidang" class="form-select form-select-sm">
                    <option value="">-- Semua Bidang --</option>
                    <option value="Sekretariat" {{ request('bidang') === 'Sekretariat' ? 'selected' : '' }}>Sekretariat</option>
                    <option value="BINWAS" {{ request('bidang') === 'BINWAS' ? 'selected' : '' }}>BINWAS</option>
                    <option value="Pengelolaan Kearsipan" {{ request('bidang') === 'Pengelolaan Kearsipan' ? 'selected' : '' }}>Pengelolaan Kearsipan</option>
                    <option value="PPKM" {{ request('bidang') === 'PPKM' ? 'selected' : '' }}>PPKM</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm flex-grow-1">Filter</button>
                @if(request()->hasAny(['q', 'bidang', 'tanggal']))
                    <a href="{{ route('bendahara.spj.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuanMasuk as $index => $spj)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $pengajuanMasuk->firstItem() + $index }}</td>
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
                        <td>
                            <a href="{{ route('bendahara.spj.show', $spj->id) }}" class="btn btn-sm btn-outline-primary shadow-sm rounded-3">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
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
