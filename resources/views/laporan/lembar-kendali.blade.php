<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Bukti Pembayaran / Kuitansi SPJ - {{ $spj->nomor_spj }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 18mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            background-color: #f3f4f6;
            font-size: 12.5px;
            line-height: 1.5;
        }
        .sheet {
            background: #ffffff;
            max-width: 210mm;
            margin: 20px auto;
            padding: 18mm 18mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        .kop-surat {
            border-bottom: 3px double #000000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat img {
            width: 68px;
            height: 68px;
            object-fit: contain;
        }
        .table-kuitansi th,
        .table-kuitansi td {
            border: 1px solid #000000 !important;
            padding: 8px 12px;
            vertical-align: top;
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
        }
    </style>
</head>
<body>
    <div class="no-print bg-dark text-white py-2 px-4 d-flex justify-content-between align-items-center sticky-top shadow-sm">
        <div class="small">
            <strong>Kuitansi / Tanda Bukti SPJ:</strong> {{ $spj->nomor_spj }}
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
        {{-- KOP SURAT RESMI --}}
        <div class="kop-surat d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Lambang Kota Banjarmasin" class="me-3">
            <div class="text-center flex-grow-1 pe-4">
                <div style="font-size: 14px; font-weight: 700;">PEMERINTAH KOTA BANJARMASIN</div>
                <div style="font-size: 17px; font-weight: 800;">DINAS PERPUSTAKAAN DAN KEARSIPAN</div>
                <div style="font-size: 11px;">Jalan K.S. Tubun Nomor 136, Kelurahan Pekauman, Kecamatan Banjarmasin Selatan</div>
                <div style="font-size: 11px;">Kota Banjarmasin, Provinsi Kalimantan Selatan</div>
            </div>
        </div>

        {{-- JUDUL KUITANSI RESMI --}}
        <div class="text-center mb-4">
            <h5 class="fw-bold text-uppercase mb-1" style="font-size: 14.5px; text-decoration: underline;">
                TANDA BUKTI PEMBAYARAN / KUITANSI SPJ
            </h5>
            <div>Nomor Bukti: <strong>{{ $spj->nomor_spj }}</strong></div>
        </div>

        {{-- FORMAT STANDAR KUITANSI PEMERINTAHAN --}}
        <table class="table table-sm table-kuitansi w-100 mb-4">
            <tbody>
                <tr>
                    <th style="width: 32%;">Sudah Terima Dari</th>
                    <td>Bendahara Pengeluaran Dinas Perpustakaan dan Kearsipan Kota Banjarmasin</td>
                </tr>
                <tr>
                    <th>Uang Sejumlah</th>
                    <td class="fw-bold" style="font-size: 14px;">Rp {{ number_format((float) $spj->jumlah_uang, 0, ',', '.') }},-</td>
                </tr>
                <tr>
                    <th>Terbilang</th>
                    <td class="fst-italic fw-semibold"># {{ $terbilang }} #</td>
                </tr>
                <tr>
                    <th>Untuk Pembayaran</th>
                    <td>
                        <strong>{{ $spj->sub_kegiatan }}</strong><br>
                        {{ $spj->uraian }}
                    </td>
                </tr>
                <tr>
                    <th>Unit / Bidang Pelaksana</th>
                    <td>Bidang {{ $spj->user->role ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal SPJ / Pencairan</th>
                    <td>{{ $spj->tanggal_finalisasi ? \Carbon\Carbon::parse($spj->tanggal_finalisasi)->translatedFormat('d F Y') : ($spj->tanggal_pengajuan ? \Carbon\Carbon::parse($spj->tanggal_pengajuan)->translatedFormat('d F Y') : '-') }}</td>
                </tr>
            </tbody>
        </table>

        {{-- KOLOM PENGESAHAN RESMI --}}
        <div class="text-end mb-2">
            Banjarmasin, {{ $spj->tanggal_finalisasi ? \Carbon\Carbon::parse($spj->tanggal_finalisasi)->translatedFormat('d F Y') : $printedAt->translatedFormat('d F Y') }}
        </div>

        <div class="row text-center mt-3" style="font-size: 12px;">
            <div class="col-4">
                <div class="fw-bold mb-5 pb-4">Setuju Dibayar,<br>Pengguna Anggaran</div>
                <div class="fw-bold text-decoration-underline">........................................</div>
                <div>NIP. ................................</div>
            </div>
            <div class="col-4">
                <div class="fw-bold mb-5 pb-4">Lunas Dibayar,<br>Bendahara Pengeluaran</div>
                <div class="fw-bold text-decoration-underline">........................................</div>
                <div>NIP. ................................</div>
            </div>
            <div class="col-4">
                <div class="fw-bold mb-5 pb-4">Yang Menerima / Mengajukan,<br>Bidang {{ $spj->user->role ?? '' }}</div>
                <div class="fw-bold text-decoration-underline">{{ $spj->user->name ?? '........................................' }}</div>
                <div>NIP. ................................</div>
            </div>
        </div>
    </div>
</body>
</html>
