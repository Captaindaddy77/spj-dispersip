@extends('layouts.app')

@section('title', $reportMeta['judul'])

@section('content')
@php
    $exportQuery = array_filter([
        'tanggal_mulai' => $filters['tanggal_mulai'],
        'tanggal_selesai' => $filters['tanggal_selesai'],
        'bidang' => $user->isBidang() ? null : $filters['bidang'],
        'status' => $filters['status'],
    ], fn($v) => $v !== null && $v !== '');
@endphp

{{-- Header Halaman & Tombol Cetak / Export --}}
<div class="row mb-4 align-items-center g-3">
    <div class="col-lg-7">
        <h4 class="fw-bold mb-1" style="color: #072c22;">
            <i class="bi {{ $reportMeta['icon'] }} text-success me-2"></i>{{ $reportMeta['judul'] }}
        </h4>
        <p class="text-muted small mb-0">{{ $reportMeta['deskripsi'] }}</p>
    </div>
    <div class="col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
        <a href="{{ route('laporan.show', array_merge(['jenis' => $jenis], $exportQuery, ['output' => 'print'])) }}" target="_blank" class="btn btn-danger btn-sm fw-semibold px-3 shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen Resmi (PDF)
        </a>
        <a href="{{ route('laporan.show', array_merge(['jenis' => $jenis], $exportQuery, ['output' => 'csv'])) }}" class="btn btn-success btn-sm fw-semibold px-3 shadow-sm">
            <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel (CSV)
        </a>
    </div>
</div>

{{-- Filter Bar Ringkas (1 Baris) --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('laporan.show', $jenis) }}" method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label for="tanggal_mulai" class="form-label small fw-semibold text-secondary mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ $filters['tanggal_mulai'] }}" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
                <label for="tanggal_selesai" class="form-label small fw-semibold text-secondary mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ $filters['tanggal_selesai'] }}" class="form-control form-control-sm">
            </div>

            @if (!$user->isBidang())
                <div class="col-6 col-md-3">
                    <label for="bidang" class="form-label small fw-semibold text-secondary mb-1">Bidang</label>
                    <select name="bidang" id="bidang" class="form-select form-select-sm">
                        <option value="">-- Semua Bidang --</option>
                        @foreach ($bidangList as $b)
                            <option value="{{ $b }}" {{ $filters['bidang'] === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if ($jenis === 'rekap-periode')
                <div class="col-6 col-md-2">
                    <label for="status" class="form-label small fw-semibold text-secondary mb-1">Status</label>
                    <select name="status" id="status" class="form-select form-select-sm">
                        <option value="">-- Semua --</option>
                        @foreach ($statusList as $val => $label)
                            <option value="{{ $val }}" {{ $filters['status'] === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #0a4d3c;">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
                @if ($filters['tanggal_mulai'] || $filters['tanggal_selesai'] || $filters['status'] || (!$user->isBidang() && $filters['bidang']))
                    <a href="{{ route('laporan.show', $jenis) }}" class="btn btn-sm btn-outline-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Utama Laporan --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        @if ($jenis === 'rekap-periode')
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-secondary">
                        <th class="ps-3" style="width: 45px;">No</th>
                        <th>Nomor SPJ</th>
                        <th>Tanggal</th>
                        <th>Bidang</th>
                        <th>Sub Kegiatan &amp; Uraian</th>
                        <th class="text-end">Jumlah Uang</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-3">Bukti SPJ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="ps-3 small text-muted">{{ $i + 1 }}</td>
                            <td class="fw-bold text-primary small">{{ $row->nomor_spj }}</td>
                            <td class="small">{{ $row->tanggal_pengajuan ? $row->tanggal_pengajuan->translatedFormat('d M Y') : '-' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $row->user->role ?? '-' }}</span>
                            </td>
                            <td class="small">
                                <div class="fw-semibold text-dark">{{ $row->sub_kegiatan }}</div>
                                <div class="text-muted">{{ \Illuminate\Support\Str::limit($row->uraian, 85) }}</div>
                            </td>
                            <td class="text-end fw-bold text-dark">Rp {{ number_format((float) $row->jumlah_uang, 0, ',', '.') }}</td>
                            <td class="text-center">@include('components.spj-status', ['status' => $row->status])</td>
                            <td class="text-center pe-3">
                                <a href="{{ route('laporan.lembar-kendali', $row->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Bukti SPJ">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Belum ada data pengajuan SPJ pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">TOTAL ({{ $summary['total_berkas'] ?? 0 }} Berkas)</td>
                            <td class="text-end text-success">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>

        @elseif ($jenis === 'realisasi-bidang')
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-secondary">
                        <th class="ps-3" style="width: 45px;">No</th>
                        <th>Bidang / Unit Kerja</th>
                        <th class="text-center">Jumlah Berkas</th>
                        <th class="text-center">Dalam Proses</th>
                        <th class="text-center">Selesai</th>
                        <th class="text-end">Total Diajukan</th>
                        <th class="text-end">Total Terealisasi (Cair)</th>
                        <th class="text-center pe-3">Realisasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $i => $row)
                        <tr>
                            <td class="ps-3 small text-muted">{{ $i + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $row->bidang }}</td>
                            <td class="text-center fw-bold">{{ $row->total_pengajuan }}</td>
                            <td class="text-center text-secondary">{{ $row->jumlah_proses }}</td>
                            <td class="text-center text-success fw-semibold">{{ $row->jumlah_selesai }}</td>
                            <td class="text-end">Rp {{ number_format($row->total_diajukan, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-success">Rp {{ number_format($row->total_selesai, 0, ',', '.') }}</td>
                            <td class="text-center pe-3" style="min-width: 100px;">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                    {{ number_format($row->persentase, 1, ',', '.') }}%
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2" class="ps-3">TOTAL KESELURUHAN</td>
                        <td class="text-center">{{ $summary['total_berkas'] ?? 0 }}</td>
                        <td></td>
                        <td class="text-center text-success">{{ $summary['jumlah_selesai'] ?? 0 }}</td>
                        <td class="text-end">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                        <td class="text-end text-success">Rp {{ number_format((float) ($summary['total_selesai'] ?? 0), 0, ',', '.') }}</td>
                        <td class="text-center pe-3">{{ number_format((float) ($summary['persentase'] ?? 0), 1, ',', '.') }}%</td>
                    </tr>
                </tfoot>
            </table>

        @elseif ($jenis === 'sub-kegiatan')
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-secondary">
                        <th class="ps-3" style="width: 45px;">No</th>
                        <th>Nama Sub Kegiatan</th>
                        <th>Bidang Pelaksana</th>
                        <th class="text-center">Jumlah Berkas</th>
                        <th class="text-center">Berkas Selesai</th>
                        <th class="text-end">Total Diajukan</th>
                        <th class="text-end pe-3">Total Terealisasi (Cair)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="ps-3 small text-muted">{{ $i + 1 }}</td>
                            <td class="fw-semibold text-dark small">{{ $row->sub_kegiatan }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $row->bidang }}</span></td>
                            <td class="text-center fw-bold">{{ $row->jumlah_berkas }}</td>
                            <td class="text-center text-success fw-semibold">{{ $row->jumlah_selesai }}</td>
                            <td class="text-end">Rp {{ number_format($row->total_diajukan, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-success pe-3">Rp {{ number_format($row->total_selesai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data pengajuan SPJ per sub kegiatan.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end">TOTAL ({{ $summary['total_sub_kegiatan'] ?? 0 }} Sub Kegiatan)</td>
                            <td class="text-center">{{ $summary['total_berkas'] ?? 0 }}</td>
                            <td></td>
                            <td class="text-end">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-end text-success pe-3">Rp {{ number_format((float) ($summary['total_selesai'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>

        @elseif ($jenis === 'status')
            @if (!empty($groupedStatus))
                <div class="p-3 bg-light border-bottom">
                    <div class="small fw-bold text-secondary mb-2">Ringkasan per Status</div>
                    <div class="row g-2">
                        @foreach ($groupedStatus as $g)
                            <div class="col-6 col-md-4 col-xl">
                                <div class="bg-white border rounded-3 p-2 h-100">
                                    <div class="mb-1">@include('components.spj-status', ['status' => $g->status])</div>
                                    <div class="fw-bold text-dark">{{ $g->jumlah_berkas }} Berkas</div>
                                    <div class="small text-success fw-semibold">Rp {{ number_format($g->total_nominal, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-secondary">
                        <th class="ps-3" style="width: 45px;">No</th>
                        <th>Status Berkas</th>
                        <th>Nomor SPJ</th>
                        <th>Tanggal</th>
                        <th>Bidang</th>
                        <th>Sub Kegiatan</th>
                        <th class="text-end pe-4">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="ps-3 small text-muted">{{ $i + 1 }}</td>
                            <td>@include('components.spj-status', ['status' => $row->status])</td>
                            <td class="fw-bold text-primary small">{{ $row->nomor_spj }}</td>
                            <td class="small">{{ $row->tanggal_pengajuan ? $row->tanggal_pengajuan->translatedFormat('d M Y') : '-' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $row->user->role ?? '-' }}</span></td>
                            <td class="small fw-semibold text-dark">{{ $row->sub_kegiatan }}</td>
                            <td class="text-end fw-bold text-dark pe-4">Rp {{ number_format((float) $row->jumlah_uang, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data pengajuan SPJ pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="text-end">TOTAL KESELURUHAN ({{ $summary['total_berkas'] ?? 0 }} Berkas)</td>
                            <td class="text-end text-success pe-4">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>

        @elseif ($jenis === 'selesai')
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-secondary">
                        <th class="ps-3" style="width: 45px;">No</th>
                        <th>Nomor SPJ</th>
                        <th>Tgl. Pencairan</th>
                        <th>Bidang</th>
                        <th>Sub Kegiatan &amp; Uraian</th>
                        <th class="text-end">Jumlah Dicairkan</th>
                        <th class="text-center pe-3">Bukti SPJ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="ps-3 small text-muted">{{ $i + 1 }}</td>
                            <td class="fw-bold text-primary small">{{ $row->nomor_spj }}</td>
                            <td class="small">{{ $row->tanggal_finalisasi ? $row->tanggal_finalisasi->translatedFormat('d M Y') : ($row->tanggal_pengajuan ? $row->tanggal_pengajuan->translatedFormat('d M Y') : '-') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $row->user->role ?? '-' }}</span></td>
                            <td class="small">
                                <div class="fw-semibold text-dark">{{ $row->sub_kegiatan }}</div>
                                <div class="text-muted">{{ \Illuminate\Support\Str::limit($row->uraian, 85) }}</div>
                            </td>
                            <td class="text-end fw-bold text-success">Rp {{ number_format((float) $row->jumlah_uang, 0, ',', '.') }}</td>
                            <td class="text-center pe-3">
                                <a href="{{ route('laporan.lembar-kendali', $row->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Bukti SPJ">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada berkas SPJ yang selesai dicairkan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">TOTAL PENCAIRAN ({{ $summary['total_berkas'] ?? 0 }} Berkas)</td>
                            <td class="text-end text-success">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        @endif
    </div>
</div>
@endsection
