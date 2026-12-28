<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportMeta['judul'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 {{ $reportMeta['orientation'] ?? 'landscape' }};
            margin: 15mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            background-color: #f3f4f6;
            font-size: 12px;
        }
        .sheet {
            background: #ffffff;
            max-width: {{ ($reportMeta['orientation'] ?? 'landscape') === 'landscape' ? '297mm' : '210mm' }};
            margin: 20px auto;
            padding: 18mm 16mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        .kop-surat {
            border-bottom: 3px double #000000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop-surat img {
            width: 68px;
            height: 68px;
            object-fit: contain;
        }
        .table-print th,
        .table-print td {
            border: 1px solid #000000 !important;
            padding: 6px 8px;
            vertical-align: top;
        }
        .table-print thead th {
            background-color: #f2f2f2 !important;
            font-weight: 700;
            text-align: center;
            vertical-align: middle;
        }
        .no-print {
            font-family: system-ui, -apple-system, sans-serif;
        }
        @media print {
            body {
                background: #ffffff;
                margin: 0;
            }
            .sheet {
                box-shadow: none;
                margin: 0;
                padding: 0;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
            .table-print thead th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="no-print bg-dark text-white py-2 px-4 d-flex justify-content-between align-items-center sticky-top shadow-sm">
        <div class="small">
            <strong>Pratinjau Dokumen Resmi:</strong> {{ $reportMeta['judul'] }}
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-sm btn-success fw-semibold">
                <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
            </button>
            <button type="button" onclick="window.close()" class="btn btn-sm btn-outline-light">
                Tutup
            </button>
        </div>
    </div>

    <div class="sheet">
        {{-- KOP SURAT RESMI PEMERINTAH KOTA BANJARMASIN --}}
        <div class="kop-surat d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Lambang Kota Banjarmasin" class="me-3">
            <div class="text-center flex-grow-1 pe-5">
                <div style="font-size: 14px; font-weight: 700; letter-spacing: 0.5px;">PEMERINTAH KOTA BANJARMASIN</div>
                <div style="font-size: 18px; font-weight: 800; letter-spacing: 0.5px;">DINAS PERPUSTAKAAN DAN KEARSIPAN</div>
                <div style="font-size: 11px;">Jalan K.S. Tubun Nomor 136, Kelurahan Pekauman, Kecamatan Banjarmasin Selatan</div>
                <div style="font-size: 11px;">Kota Banjarmasin, Provinsi Kalimantan Selatan</div>
            </div>
        </div>

        {{-- JUDUL DOKUMEN --}}
        <div class="text-center mb-3">
            <h5 class="fw-bold text-uppercase mb-1" style="font-size: 14px; text-decoration: underline;">
                {{ $reportMeta['judul'] }}
            </h5>
            <div style="font-size: 11.5px;">
                Tahun Anggaran {{ $printedAt->format('Y') }}
                @if ($filters['tanggal_mulai'] || $filters['tanggal_selesai'])
                    &bull; Periode:
                    @if ($filters['tanggal_mulai'] && $filters['tanggal_selesai'])
                        {{ \Carbon\Carbon::parse($filters['tanggal_mulai'])->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($filters['tanggal_selesai'])->translatedFormat('d F Y') }}
                    @elseif ($filters['tanggal_mulai'])
                        Mulai {{ \Carbon\Carbon::parse($filters['tanggal_mulai'])->translatedFormat('d F Y') }}
                    @else
                        Sampai {{ \Carbon\Carbon::parse($filters['tanggal_selesai'])->translatedFormat('d F Y') }}
                    @endif
                @endif
                @if ($filters['bidang'])
                    &bull; Bidang: {{ $filters['bidang'] }}
                @endif
                @if ($jenis === 'rekap-periode' && $filters['status'])
                    &bull; Status: {{ str_replace('_', ' ', $filters['status']) }}
                @endif
            </div>
        </div>

        {{-- ISI TABEL RESMI --}}
        @if ($jenis === 'rekap-periode')
            <table class="table table-sm table-print w-100">
                <thead>
                    <tr>
                        <th style="width: 34px;">No</th>
                        <th>Nomor SPJ</th>
                        <th>Tanggal</th>
                        <th>Bidang</th>
                        <th>Sub Kegiatan</th>
                        <th>Uraian Keperluan</th>
                        <th>Jumlah (Rp)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $row->nomor_spj }}</td>
                            <td class="text-center">{{ $row->tanggal_pengajuan ? $row->tanggal_pengajuan->format('d/m/Y') : '-' }}</td>
                            <td>{{ $row->user->role ?? '-' }}</td>
                            <td>{{ $row->sub_kegiatan }}</td>
                            <td>{{ $row->uraian }}</td>
                            <td class="text-end">Rp {{ number_format((float) $row->jumlah_uang, 0, ',', '.') }}</td>
                            <td class="text-center">{{ str_replace('_', ' ', $row->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-3">Tidak terdapat data pengajuan SPJ pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="6" class="text-end">JUMLAH KESELURUHAN</td>
                            <td class="text-end">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-center">{{ $summary['total_berkas'] ?? 0 }} Berkas</td>
                        </tr>
                    </tfoot>
                @endif
            </table>

        @elseif ($jenis === 'realisasi-bidang')
            <table class="table table-sm table-print w-100">
                <thead>
                    <tr>
                        <th style="width: 34px;">No</th>
                        <th>Bidang / Unit Kerja</th>
                        <th>Jumlah Berkas</th>
                        <th>Dalam Proses</th>
                        <th>Selesai</th>
                        <th>Jumlah Diajukan (Rp)</th>
                        <th>Jumlah Terealisasi (Rp)</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $row->bidang }}</td>
                            <td class="text-center">{{ $row->total_pengajuan }}</td>
                            <td class="text-center">{{ $row->jumlah_proses }}</td>
                            <td class="text-center">{{ $row->jumlah_selesai }}</td>
                            <td class="text-end">Rp {{ number_format($row->total_diajukan, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($row->total_selesai, 0, ',', '.') }}</td>
                            <td class="text-center">{{ number_format($row->persentase, 1, ',', '.') }}%</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="2" class="text-end">JUMLAH KESELURUHAN</td>
                        <td class="text-center">{{ $summary['total_berkas'] ?? 0 }}</td>
                        <td></td>
                        <td class="text-center">{{ $summary['jumlah_selesai'] ?? 0 }}</td>
                        <td class="text-end">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format((float) ($summary['total_selesai'] ?? 0), 0, ',', '.') }}</td>
                        <td class="text-center">{{ number_format((float) ($summary['persentase'] ?? 0), 1, ',', '.') }}%</td>
                    </tr>
                </tfoot>
            </table>

        @elseif ($jenis === 'sub-kegiatan')
            <table class="table table-sm table-print w-100">
                <thead>
                    <tr>
                        <th style="width: 34px;">No</th>
                        <th>Nama Sub Kegiatan</th>
                        <th>Bidang Pelaksana</th>
                        <th>Jumlah Berkas</th>
                        <th>Berkas Selesai</th>
                        <th>Jumlah Diajukan (Rp)</th>
                        <th>Jumlah Terealisasi (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $row->sub_kegiatan }}</td>
                            <td>{{ $row->bidang }}</td>
                            <td class="text-center">{{ $row->jumlah_berkas }}</td>
                            <td class="text-center">{{ $row->jumlah_selesai }}</td>
                            <td class="text-end">Rp {{ number_format($row->total_diajukan, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($row->total_selesai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3">Tidak terdapat data sub kegiatan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">JUMLAH KESELURUHAN</td>
                            <td class="text-center">{{ $summary['total_berkas'] ?? 0 }}</td>
                            <td></td>
                            <td class="text-end">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format((float) ($summary['total_selesai'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>

        @elseif ($jenis === 'status')
            @if (!empty($groupedStatus))
                <table class="table table-sm table-print mb-3" style="width: 70%;">
                    <thead>
                        <tr>
                            <th>Status Berkas SPJ</th>
                            <th>Keterangan</th>
                            <th>Jumlah Berkas</th>
                            <th>Total Nominal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupedStatus as $g)
                            <tr>
                                <td>{{ str_replace('_', ' ', $g->status) }}</td>
                                <td>{{ $g->keterangan }}</td>
                                <td class="text-center">{{ $g->jumlah_berkas }}</td>
                                <td class="text-end">Rp {{ number_format($g->total_nominal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <table class="table table-sm table-print w-100">
                <thead>
                    <tr>
                        <th style="width: 34px;">No</th>
                        <th>Status Berkas</th>
                        <th>Nomor SPJ</th>
                        <th>Tanggal</th>
                        <th>Bidang</th>
                        <th>Sub Kegiatan</th>
                        <th>Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center">{{ str_replace('_', ' ', $row->status) }}</td>
                            <td>{{ $row->nomor_spj }}</td>
                            <td class="text-center">{{ $row->tanggal_pengajuan ? $row->tanggal_pengajuan->format('d/m/Y') : '-' }}</td>
                            <td>{{ $row->user->role ?? '-' }}</td>
                            <td>{{ $row->sub_kegiatan }}</td>
                            <td class="text-end">Rp {{ number_format((float) $row->jumlah_uang, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3">Belum ada data pengajuan SPJ pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="6" class="text-end">JUMLAH KESELURUHAN ({{ $summary['total_berkas'] ?? 0 }} Berkas)</td>
                            <td class="text-end">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>

        @elseif ($jenis === 'selesai')
            <table class="table table-sm table-print w-100">
                <thead>
                    <tr>
                        <th style="width: 34px;">No</th>
                        <th>Nomor SPJ</th>
                        <th>Tgl. Pengajuan</th>
                        <th>Tgl. Pencairan</th>
                        <th>Bidang</th>
                        <th>Sub Kegiatan</th>
                        <th>Uraian Keperluan</th>
                        <th>Jumlah Dicairkan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $row)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $row->nomor_spj }}</td>
                            <td class="text-center">{{ $row->tanggal_pengajuan ? $row->tanggal_pengajuan->format('d/m/Y') : '-' }}</td>
                            <td class="text-center">{{ $row->tanggal_finalisasi ? $row->tanggal_finalisasi->format('d/m/Y') : '-' }}</td>
                            <td>{{ $row->user->role ?? '-' }}</td>
                            <td>{{ $row->sub_kegiatan }}</td>
                            <td>{{ $row->uraian }}</td>
                            <td class="text-end">Rp {{ number_format((float) $row->jumlah_uang, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-3">Belum terdapat data pencairan SPJ pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($rows->count() > 0)
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="7" class="text-end">JUMLAH PENCAIRAN KESELURUHAN</td>
                            <td class="text-end">Rp {{ number_format((float) ($summary['total_nominal'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        @endif

        {{-- BLOK PENGESAHAN RESMI KEDINASAN --}}
        <div class="row mt-5 pt-2 text-center">
            <div class="col-6">
                <div class="fw-bold mb-5 pb-4">
                    Mengetahui,<br>
                    Kepala Dinas / Pengguna Anggaran
                </div>
                <div class="fw-bold text-decoration-underline">......................................................</div>
                <div>NIP. .................................................</div>
            </div>
            <div class="col-6">
                <div>Banjarmasin, {{ $printedAt->translatedFormat('d F Y') }}</div>
                <div class="fw-bold mb-5 pb-4">
                    Bendahara Pengeluaran,
                </div>
                <div class="fw-bold text-decoration-underline">......................................................</div>
                <div>NIP. .................................................</div>
            </div>
        </div>
    </div>
</body>
</html>
