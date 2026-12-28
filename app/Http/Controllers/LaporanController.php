<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSpj;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Daftar 6 laporan resmi sesuai rancangan akhir (Opsi B)
     */
    public const JENIS_LAPORAN = [
        'rekap-periode' => [
            'kode' => 'L1',
            'menu' => 'Rekap Pengajuan SPJ',
            'judul' => 'Laporan Rekapitulasi Pengajuan SPJ per Periode',
            'deskripsi' => 'Daftar pengajuan SPJ berdasarkan periode tanggal, bidang, dan status pengajuan.',
            'icon' => 'bi-calendar-range',
            'color' => 'primary',
            'orientation' => 'landscape',
        ],
        'realisasi-bidang' => [
            'kode' => 'L2',
            'menu' => 'Realisasi per Bidang',
            'judul' => 'Laporan Realisasi Anggaran SPJ per Bidang',
            'deskripsi' => 'Rekapitulasi jumlah berkas dan total realisasi pencairan dana SPJ masing-masing bidang.',
            'icon' => 'bi-building-check',
            'color' => 'success',
            'orientation' => 'portrait',
        ],
        'sub-kegiatan' => [
            'kode' => 'L3',
            'menu' => 'Rekap per Sub Kegiatan',
            'judul' => 'Laporan Rekapitulasi Pengeluaran SPJ per Sub Kegiatan',
            'deskripsi' => 'Rekapitulasi penggunaan dan pencairan anggaran SPJ dikelompokkan berdasarkan Sub Kegiatan SKPD.',
            'icon' => 'bi-journal-bookmark-fill',
            'color' => 'indigo',
            'orientation' => 'landscape',
        ],
        'status' => [
            'kode' => 'L4',
            'menu' => 'Rekap Status Berkas',
            'judul' => 'Laporan Rekapitulasi Status Berkas SPJ',
            'deskripsi' => 'Rekapitulasi posisi berkas SPJ (Draft, Menunggu Verifikasi, Revisi, Proses Bendahara, Selesai).',
            'icon' => 'bi-pie-chart',
            'color' => 'info',
            'orientation' => 'portrait',
        ],
        'selesai' => [
            'kode' => 'L5',
            'menu' => 'Laporan Pencairan SPJ',
            'judul' => 'Laporan Pencairan & Finalisasi Dana SPJ',
            'deskripsi' => 'Daftar resmi berkas SPJ yang telah disetujui dan dicairkan oleh Bendahara Pengeluaran.',
            'icon' => 'bi-cash-stack',
            'color' => 'success',
            'orientation' => 'landscape',
        ],
    ];

    /**
     * Redirect /laporan ke laporan pertama yang diizinkan
     */
    public function index(Request $request): RedirectResponse
    {
        $allowed = $this->getAllowedReports(Auth::user());
        $jenis = $request->query('jenis', array_key_first($allowed));
        if (!array_key_exists($jenis, $allowed)) {
            $jenis = array_key_first($allowed);
        }

        return redirect()->route('laporan.show', array_merge($request->except('jenis'), ['jenis' => $jenis]));
    }

    /**
     * Tampilkan 1 halaman laporan
     */
    public function show(Request $request, string $jenis)
    {
        $user = Auth::user();
        $allowedReports = $this->getAllowedReports($user);

        if (!array_key_exists($jenis, $allowedReports)) {
            abort(404, 'Jenis laporan tidak ditemukan atau tidak tersedia untuk peran Anda.');
        }

        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'bidang' => 'nullable|string',
            'status' => 'nullable|string',
            'output' => 'nullable|string|in:preview,print,csv',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $filters = [
            'tanggal_mulai' => $request->input('tanggal_mulai'),
            'tanggal_selesai' => $request->input('tanggal_selesai'),
            'bidang' => $user->isBidang() ? $user->role : $request->input('bidang'),
            'status' => $request->input('status'),
        ];

        $output = $request->input('output', 'preview');
        $reportMeta = $allowedReports[$jenis];
        $payload = $this->buildReportData($jenis, $filters, $user);

        if ($output === 'csv') {
            return $this->exportCsv($jenis, $reportMeta, $payload['rows'], $payload['summary']);
        }

        $viewData = [
            'jenis' => $jenis,
            'reportMeta' => $reportMeta,
            'allowedReports' => $allowedReports,
            'filters' => $filters,
            'rows' => $payload['rows'],
            'summary' => $payload['summary'],
            'groupedStatus' => $payload['groupedStatus'] ?? null,
            'bidangList' => User::USER_BIDANG_ROLES,
            'statusList' => [
                PengajuanSpj::STATUS_DRAFT => 'DRAFT',
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR => 'DIKIRIM KE VERIFIKATOR',
                PengajuanSpj::STATUS_REVISI_VERIFIKATOR => 'REVISI VERIFIKATOR',
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA => 'DIKIRIM KE BENDAHARA',
                PengajuanSpj::STATUS_SELESAI => 'SELESAI',
            ],
            'user' => $user,
            'printedAt' => Carbon::now(),
        ];

        if ($output === 'print') {
            return view('laporan.print', $viewData);
        }

        return view('laporan.show', $viewData);
    }

    /**
     * Endpoint kompatibilitas untuk tombol cetak/export dari menu lain
     */
    public function hasil(Request $request)
    {
        $allowed = $this->getAllowedReports(Auth::user());
        $jenis = $request->input('jenis', array_key_first($allowed));
        if (!array_key_exists($jenis, $allowed)) {
            $jenis = array_key_first($allowed);
        }

        return $this->show($request, $jenis);
    }

    /**
     * Cetak Bukti Pengajuan Surat Pertanggungjawaban / SPJ Individu (L6)
     */
    public function lembarKendali(int $id): View
    {
        $user = Auth::user();
        $spj = PengajuanSpj::with('user')->findOrFail($id);

        if ($user->isBidang() && $spj->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin untuk mencetak dokumen SPJ bidang lain.');
        }

        return view('laporan.lembar-kendali', [
            'spj' => $spj,
            'terbilang' => trim(self::terbilang((int) round((float) $spj->jumlah_uang))) . ' Rupiah',
            'printedAt' => Carbon::now(),
        ]);
    }

    /**
     * Daftar laporan yang diizinkan sesuai role
     */
    public static function getAllowedReportsForUser(User $user): array
    {
        if ($user->isBidang()) {
            return array_intersect_key(
                self::JENIS_LAPORAN,
                array_flip(['rekap-periode', 'sub-kegiatan', 'status', 'selesai'])
            );
        }

        return self::JENIS_LAPORAN;
    }

    protected function getAllowedReports(User $user): array
    {
        return self::getAllowedReportsForUser($user);
    }

    /**
     * Susun data & ringkasan laporan
     */
    protected function buildReportData(string $jenis, array $filters, User $user): array
    {
        $start = $filters['tanggal_mulai'];
        $end = $filters['tanggal_selesai'];
        $bidang = $filters['bidang'];
        $status = $filters['status'];

        switch ($jenis) {
            case 'rekap-periode':
                $query = PengajuanSpj::with('user')->orderBy('tanggal_pengajuan', 'asc')->orderBy('id', 'asc');
                $this->applySpjFilters($query, $start, $end, $bidang, $status, $user);
                $rows = $query->get();

                return [
                    'rows' => $rows,
                    'summary' => [
                        'total_berkas' => $rows->count(),
                        'total_nominal' => (float) $rows->sum('jumlah_uang'),
                        'total_selesai' => (float) $rows->where('status', PengajuanSpj::STATUS_SELESAI)->sum('jumlah_uang'),
                        'jumlah_selesai' => $rows->where('status', PengajuanSpj::STATUS_SELESAI)->count(),
                    ],
                ];

            case 'realisasi-bidang':
                $targetBidang = $bidang ? [$bidang] : User::USER_BIDANG_ROLES;
                $rows = collect();

                foreach ($targetBidang as $roleName) {
                    $q = PengajuanSpj::whereHas('user', fn($u) => $u->where('role', $roleName));
                    if ($start) {
                        $q->whereDate('tanggal_pengajuan', '>=', $start);
                    }
                    if ($end) {
                        $q->whereDate('tanggal_pengajuan', '<=', $end);
                    }

                    $items = $q->get();
                    $totalPengajuan = $items->count();
                    $totalDiajukan = (float) $items->sum('jumlah_uang');
                    $selesaiItems = $items->where('status', PengajuanSpj::STATUS_SELESAI);
                    $jumlahSelesai = $selesaiItems->count();
                    $totalSelesai = (float) $selesaiItems->sum('jumlah_uang');
                    $jumlahProses = $totalPengajuan - $jumlahSelesai;
                    $persentase = $totalDiajukan > 0 ? round(($totalSelesai / $totalDiajukan) * 100, 1) : 0;

                    $rows->push((object) [
                        'bidang' => $roleName,
                        'total_pengajuan' => $totalPengajuan,
                        'jumlah_proses' => $jumlahProses,
                        'jumlah_selesai' => $jumlahSelesai,
                        'total_diajukan' => $totalDiajukan,
                        'total_selesai' => $totalSelesai,
                        'persentase' => $persentase,
                    ]);
                }

                $grandDiajukan = (float) $rows->sum('total_diajukan');
                $grandSelesai = (float) $rows->sum('total_selesai');

                return [
                    'rows' => $rows,
                    'summary' => [
                        'total_berkas' => $rows->sum('total_pengajuan'),
                        'total_nominal' => $grandDiajukan,
                        'total_selesai' => $grandSelesai,
                        'jumlah_selesai' => $rows->sum('jumlah_selesai'),
                        'persentase' => $grandDiajukan > 0 ? round(($grandSelesai / $grandDiajukan) * 100, 1) : 0,
                    ],
                ];

            case 'sub-kegiatan':
                $query = PengajuanSpj::with('user');
                $this->applySpjFilters($query, $start, $end, $bidang, null, $user);
                $items = $query->get();

                $rows = $items->groupBy('sub_kegiatan')->map(function ($group, $namaSubKegiatan) {
                    $bidangTerkait = $group->pluck('user.role')->filter()->unique()->implode(', ');
                    $totalDiajukan = (float) $group->sum('jumlah_uang');
                    $selesaiGroup = $group->where('status', PengajuanSpj::STATUS_SELESAI);
                    $totalSelesai = (float) $selesaiGroup->sum('jumlah_uang');

                    return (object) [
                        'sub_kegiatan' => $namaSubKegiatan,
                        'bidang' => $bidangTerkait ?: '-',
                        'jumlah_berkas' => $group->count(),
                        'jumlah_selesai' => $selesaiGroup->count(),
                        'total_diajukan' => $totalDiajukan,
                        'total_selesai' => $totalSelesai,
                    ];
                })->sortByDesc('total_diajukan')->values();

                return [
                    'rows' => $rows,
                    'summary' => [
                        'total_sub_kegiatan' => $rows->count(),
                        'total_berkas' => $rows->sum('jumlah_berkas'),
                        'total_nominal' => (float) $rows->sum('total_diajukan'),
                        'total_selesai' => (float) $rows->sum('total_selesai'),
                    ],
                ];

            case 'status':
                $query = PengajuanSpj::with('user')
                    ->orderByRaw("FIELD(status, 'DRAFT', 'DIKIRIM_KE_VERIFIKATOR', 'REVISI_VERIFIKATOR', 'DIKIRIM_KE_BENDAHARA', 'SELESAI')")
                    ->orderBy('tanggal_pengajuan', 'desc');
                $this->applySpjFilters($query, $start, $end, $bidang, null, $user);
                $allItems = $query->get();

                $statusDefinitions = [
                    PengajuanSpj::STATUS_DRAFT => 'Draft (Belum Dikirim)',
                    PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR => 'Menunggu Pemeriksaan Verifikator',
                    PengajuanSpj::STATUS_REVISI_VERIFIKATOR => 'Dikembalikan untuk Revisi',
                    PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA => 'Disetujui Verifikator (Proses Bendahara)',
                    PengajuanSpj::STATUS_SELESAI => 'Selesai / Dana Dicairkan',
                ];

                $groupedStatus = collect($statusDefinitions)->map(function ($keterangan, $kodeStatus) use ($allItems) {
                    $filtered = $allItems->where('status', $kodeStatus);
                    return (object) [
                        'status' => $kodeStatus,
                        'keterangan' => $keterangan,
                        'jumlah_berkas' => $filtered->count(),
                        'total_nominal' => (float) $filtered->sum('jumlah_uang'),
                    ];
                })->values();

                return [
                    'rows' => $allItems,
                    'groupedStatus' => $groupedStatus,
                    'summary' => [
                        'total_berkas' => $allItems->count(),
                        'total_nominal' => (float) $allItems->sum('jumlah_uang'),
                        'jumlah_selesai' => $allItems->where('status', PengajuanSpj::STATUS_SELESAI)->count(),
                        'jumlah_pending' => $allItems->where('status', '!=', PengajuanSpj::STATUS_SELESAI)->count(),
                    ],
                ];

            case 'selesai':
            default:
                $query = PengajuanSpj::with('user')
                    ->where('status', PengajuanSpj::STATUS_SELESAI)
                    ->orderBy('tanggal_finalisasi', 'asc')
                    ->orderBy('id', 'asc');

                if ($user->isBidang()) {
                    $query->where('user_id', $user->id);
                } elseif ($bidang) {
                    $query->whereHas('user', fn($u) => $u->where('role', $bidang));
                }

                if ($start) {
                    $query->where(function ($q) use ($start) {
                        $q->whereDate('tanggal_finalisasi', '>=', $start)
                          ->orWhere(function ($sub) use ($start) {
                              $sub->whereNull('tanggal_finalisasi')
                                  ->whereDate('tanggal_pengajuan', '>=', $start);
                          });
                    });
                }
                if ($end) {
                    $query->where(function ($q) use ($end) {
                        $q->whereDate('tanggal_finalisasi', '<=', $end)
                          ->orWhere(function ($sub) use ($end) {
                              $sub->whereNull('tanggal_finalisasi')
                                  ->whereDate('tanggal_pengajuan', '<=', $end);
                          });
                    });
                }

                $rows = $query->get();

                return [
                    'rows' => $rows,
                    'summary' => [
                        'total_berkas' => $rows->count(),
                        'total_nominal' => (float) $rows->sum('jumlah_uang'),
                    ],
                ];
        }
    }

    protected function applySpjFilters($query, ?string $start, ?string $end, ?string $bidang, ?string $status, User $user): void
    {
        if ($user->isBidang()) {
            $query->where('user_id', $user->id);
        } elseif ($bidang) {
            $query->whereHas('user', fn($q) => $q->where('role', $bidang));
        }

        if ($start) {
            $query->whereDate('tanggal_pengajuan', '>=', $start);
        }
        if ($end) {
            $query->whereDate('tanggal_pengajuan', '<=', $end);
        }
        if ($status) {
            $query->where('status', $status);
        }
    }

    /**
     * Export CSV (siap dibuka di Microsoft Excel)
     */
    protected function exportCsv(string $jenis, array $reportMeta, $rows, array $summary): StreamedResponse
    {
        $filename = $jenis . '-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($jenis, $reportMeta, $rows, $summary) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [$reportMeta['judul']], ';');
            fputcsv($handle, ['Dinas Perpustakaan dan Kearsipan Kota Banjarmasin'], ';');
            fputcsv($handle, [], ';');

            if ($jenis === 'rekap-periode') {
                fputcsv($handle, ['No', 'Nomor SPJ', 'Tanggal Pengajuan', 'Bidang', 'Sub Kegiatan', 'Uraian', 'Jumlah Uang (Rp)', 'Status'], ';');
                foreach ($rows as $i => $row) {
                    fputcsv($handle, [
                        $i + 1,
                        $row->nomor_spj,
                        $row->tanggal_pengajuan ? $row->tanggal_pengajuan->format('d/m/Y') : '-',
                        $row->user->role ?? '-',
                        $row->sub_kegiatan,
                        $row->uraian,
                        number_format((float) $row->jumlah_uang, 2, ',', '.'),
                        str_replace('_', ' ', $row->status),
                    ], ';');
                }
                fputcsv($handle, [], ';');
                fputcsv($handle, ['', '', '', '', '', 'TOTAL', number_format((float) ($summary['total_nominal'] ?? 0), 2, ',', '.'), ($summary['total_berkas'] ?? 0) . ' Berkas'], ';');
            } elseif ($jenis === 'realisasi-bidang') {
                fputcsv($handle, ['No', 'Bidang / Unit Kerja', 'Total Berkas', 'Dalam Proses', 'Selesai', 'Total Diajukan (Rp)', 'Total Terealisasi / Cair (Rp)', 'Persentase (%)'], ';');
                foreach ($rows as $i => $row) {
                    fputcsv($handle, [
                        $i + 1,
                        $row->bidang,
                        $row->total_pengajuan,
                        $row->jumlah_proses,
                        $row->jumlah_selesai,
                        number_format((float) $row->total_diajukan, 2, ',', '.'),
                        number_format((float) $row->total_selesai, 2, ',', '.'),
                        number_format((float) $row->persentase, 1, ',', '.') . '%',
                    ], ';');
                }
                fputcsv($handle, [], ';');
                fputcsv($handle, ['', 'TOTAL KESELURUHAN', $summary['total_berkas'] ?? 0, '', $summary['jumlah_selesai'] ?? 0, number_format((float) ($summary['total_nominal'] ?? 0), 2, ',', '.'), number_format((float) ($summary['total_selesai'] ?? 0), 2, ',', '.'), number_format((float) ($summary['persentase'] ?? 0), 1, ',', '.') . '%'], ';');
            } elseif ($jenis === 'sub-kegiatan') {
                fputcsv($handle, ['No', 'Sub Kegiatan', 'Bidang Pelaksana', 'Jumlah Berkas', 'Berkas Selesai', 'Total Diajukan (Rp)', 'Total Terealisasi / Cair (Rp)'], ';');
                foreach ($rows as $i => $row) {
                    fputcsv($handle, [
                        $i + 1,
                        $row->sub_kegiatan,
                        $row->bidang,
                        $row->jumlah_berkas,
                        $row->jumlah_selesai,
                        number_format((float) $row->total_diajukan, 2, ',', '.'),
                        number_format((float) $row->total_selesai, 2, ',', '.'),
                    ], ';');
                }
                fputcsv($handle, [], ';');
                fputcsv($handle, ['', 'TOTAL KESELURUHAN', '', $summary['total_berkas'] ?? 0, '', number_format((float) ($summary['total_nominal'] ?? 0), 2, ',', '.'), number_format((float) ($summary['total_selesai'] ?? 0), 2, ',', '.')], ';');
            } elseif ($jenis === 'status') {
                fputcsv($handle, ['No', 'Status Berkas', 'Nomor SPJ', 'Tanggal', 'Bidang', 'Sub Kegiatan', 'Jumlah (Rp)'], ';');
                foreach ($rows as $i => $row) {
                    fputcsv($handle, [
                        $i + 1,
                        str_replace('_', ' ', $row->status),
                        $row->nomor_spj,
                        $row->tanggal_pengajuan ? $row->tanggal_pengajuan->format('d/m/Y') : '-',
                        $row->user->role ?? '-',
                        $row->sub_kegiatan,
                        number_format((float) $row->jumlah_uang, 2, ',', '.'),
                    ], ';');
                }
                fputcsv($handle, [], ';');
                fputcsv($handle, ['', '', '', '', '', 'TOTAL KESELURUHAN (' . ($summary['total_berkas'] ?? 0) . ' Berkas)', number_format((float) ($summary['total_nominal'] ?? 0), 2, ',', '.')], ';');
            } elseif ($jenis === 'selesai') {
                fputcsv($handle, ['No', 'Nomor SPJ', 'Tanggal Pengajuan', 'Tanggal Pencairan', 'Bidang', 'Sub Kegiatan', 'Uraian', 'Jumlah Dicairkan (Rp)'], ';');
                foreach ($rows as $i => $row) {
                    fputcsv($handle, [
                        $i + 1,
                        $row->nomor_spj,
                        $row->tanggal_pengajuan ? $row->tanggal_pengajuan->format('d/m/Y') : '-',
                        $row->tanggal_finalisasi ? $row->tanggal_finalisasi->format('d/m/Y') : '-',
                        $row->user->role ?? '-',
                        $row->sub_kegiatan,
                        $row->uraian,
                        number_format((float) $row->jumlah_uang, 2, ',', '.'),
                    ], ';');
                }
                fputcsv($handle, [], ';');
                fputcsv($handle, ['', '', '', '', '', '', 'TOTAL PENCAIRAN', number_format((float) ($summary['total_nominal'] ?? 0), 2, ',', '.')], ';');
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Konversi angka nominal menjadi teks Terbilang Bahasa Indonesia
     */
    public static function terbilang(int $angka): string
    {
        $angka = abs($angka);
        $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];

        if ($angka < 12) {
            return ' ' . $baca[$angka];
        }
        if ($angka < 20) {
            return self::terbilang($angka - 10) . ' Belas';
        }
        if ($angka < 100) {
            return self::terbilang(intdiv($angka, 10)) . ' Puluh' . self::terbilang($angka % 10);
        }
        if ($angka < 200) {
            return ' Seratus' . self::terbilang($angka - 100);
        }
        if ($angka < 1000) {
            return self::terbilang(intdiv($angka, 100)) . ' Ratus' . self::terbilang($angka % 100);
        }
        if ($angka < 2000) {
            return ' Seribu' . self::terbilang($angka - 1000);
        }
        if ($angka < 1000000) {
            return self::terbilang(intdiv($angka, 1000)) . ' Ribu' . self::terbilang($angka % 1000);
        }
        if ($angka < 1000000000) {
            return self::terbilang(intdiv($angka, 1000000)) . ' Juta' . self::terbilang($angka % 1000000);
        }
        if ($angka < 1000000000000) {
            return self::terbilang(intdiv($angka, 1000000000)) . ' Miliar' . self::terbilang($angka % 1000000000);
        }

        return (string) $angka;
    }
}
