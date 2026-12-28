<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanSpj extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     *
     * @var string
     */
    protected $table = 'pengajuan_spj';

    /**
     * Daftar status pengajuan SPJ
     */
    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_DIKIRIM_KE_VERIFIKATOR = 'DIKIRIM_KE_VERIFIKATOR';
    public const STATUS_REVISI_VERIFIKATOR = 'REVISI_VERIFIKATOR';
    public const STATUS_DIKIRIM_KE_BENDAHARA = 'DIKIRIM_KE_BENDAHARA';
    public const STATUS_SELESAI = 'SELESAI';

    /**
     * Helper untuk membersihkan draft lama (>7 hari) dan data selesai (>3 hari) secara otomatis
     */
    public static function cleanupExpiredRecords(): void
    {
        try {
            // Hapus draft > 7 hari
            $draftThreshold = \Carbon\Carbon::now()->subDays(7);
            $expiredDrafts = self::where('status', self::STATUS_DRAFT)
                ->where('updated_at', '<', $draftThreshold)
                ->get();

            foreach ($expiredDrafts as $draft) {
                if ($draft->bukti_pembayaran && \Illuminate\Support\Facades\Storage::disk('public')->exists($draft->bukti_pembayaran)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($draft->bukti_pembayaran);
                }
                $draft->delete();
            }

            // Hapus data riwayat pengajuan selesai > 3 hari
            $selesaiThreshold = \Carbon\Carbon::now()->subDays(3);
            $oldCompletedSpj = self::where('status', self::STATUS_SELESAI)
                ->where(function ($q) use ($selesaiThreshold) {
                    $q->where('tanggal_finalisasi', '<', $selesaiThreshold)
                      ->orWhere(function ($sub) use ($selesaiThreshold) {
                          $sub->whereNull('tanggal_finalisasi')
                              ->where('updated_at', '<', $selesaiThreshold);
                      });
                })
                ->get();

            foreach ($oldCompletedSpj as $spj) {
                if ($spj->bukti_pembayaran && \Illuminate\Support\Facades\Storage::disk('public')->exists($spj->bukti_pembayaran)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($spj->bukti_pembayaran);
                }
                $spj->delete();
            }
        } catch (\Throwable $e) {
            // Abaikan error background cleanup agar alur utama tidak terganggu
        }
    }

    /**
     * Daftar pilihan Sub Kegiatan standar DISPERSIP Kota Banjarmasin
     */
    public const SUB_KEGIATAN_OPTIONS = [
        'Penyusunan Dokumen Perencanaan Perangkat Daerah',
        'Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD',
        'Penyediaan Gaji dan Tunjangan ASN',
        'Koordinasi dan Penyusunan Laporan Keuangan Akhir Tahun SKPD',
        'Peningkatan Sarana dan Prasarana Disiplin Pegawai',
        'Pendidikan dan Pelatihan Pegawai Berdasarkan Tugas dan Fungsi',
        'Penyediaan Komponen Instalasi Listrik/Penerangan Bangunan Kantor',
        'Penyediaan Peralatan Rumah Tangga',
        'Penyediaan Bahan Logistik Kantor',
        'Penyediaan Barang Cetakan dan Penggandaan',
        'Fasilitasi Kunjungan Tamu',
        'Penyelenggaraan Rapat Koordinasi dan Konsultasi SKPD',
        'Pengadaan Mebel',
        'Pengadaan Peralatan dan Mesin Lainnya',
        'Pengadaan Sarana dan Prasarana Pendukung Gedung Kantor atau Bangunan Lainnya',
        'Penyediaan Jasa Komunikasi, Sumber Daya Air dan Listrik',
        'Penyediaan Jasa Pelayanan Umum Kantor',
        'Penyediaan Jasa Pemeliharaan, Biaya Pemeliharaan, dan Pajak Kendaraan Perorangan Dinas atau Kendaraan Dinas Jabatan',
        'Penyediaan Jasa Pemeliharaan, Biaya Pemeliharaan, Pajak dan Perizinan Kendaraan Dinas Operasional atau Lapangan',
        'Pemeliharaan Peralatan dan Mesin Lainnya',
        'Pemeliharaan/Rehabilitasi Gedung Kantor dan Bangunan Lainnya',
        'Pemeliharaan/Rehabilitasi Sarana dan Prasarana Pendukung Gedung Kantor atau Bangunan Lainnya',
        'Pembinaan Perpustakaan pada Satuan Pendidikan Dasar di Seluruh Wilayah Kabupaten/Kota sesuai dengan Standar Nasional Perpustakaan',
        'Pengembangan Perpustakaan di Tingkat Daerah Kabupaten/Kota',
        'Pemanfaatan Koleksi Perpustakaan (Cetak/Digital) oleh Masyarakat',
        'Pengembangan Literasi Berbasis Inklusi Sosial',
        'Pemberian Penghargaan Gerakan Budaya Gemar Membaca',
        'Sosialisasi Budaya Baca dan Literasi pada Satuan Pendidikan Dasar dan Masyarakat',
        'Peningkatan Peran Serta Masyarakat dalam Penyimpanan, Perawatan, Pelestarian, dan Pendaftaran Naskah Kuno',
        'Seleksi dan Pengadaan Koleksi Budaya Etnis Nusantara',
        'Pemeliharaan dan Penyusutan Arsip Dinamis',
        'Pengawasan Arsip Dinamis Kewenangan Kabupaten/Kota',
        'Akuisisi, Pengolahan, Preservasi, dan Akses Arsip Statis',
        'Penyediaan Informasi, Akses dan Layanan Kearsipan Tingkat Daerah Kabupaten/Kota Melalui JIKN',
        'Pemberdayaan Kapasitas Unit Kearsipan dan Lembaga Kearsipan Daerah Kabupaten/Kota',
    ];

    /**
     * Kolom yang dapat diisi secara mass-assignment
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nomor_spj',
        'user_id',
        'tanggal_pengajuan',
        'sub_kegiatan',
        'jumlah_uang',
        'uraian',
        'bukti_pembayaran',
        'status',
        'catatan_verifikator',
        'catatan_bendahara',
        'tanggal_dikirim',
        'tanggal_verifikasi',
        'tanggal_finalisasi',
    ];

    /**
     * Type casting untuk atribut model
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_dikirim' => 'datetime',
        'tanggal_verifikasi' => 'datetime',
        'tanggal_finalisasi' => 'datetime',
        'jumlah_uang' => 'decimal:2',
    ];

    /**
     * Hitung sisa waktu sebelum otomatis terhapus (Untuk status DRAFT: 7 hari, dan SELESAI di Riwayat: 3 hari)
     */
    public function getSisaWaktuHapusAttribute(): ?array
    {
        $now = \Carbon\Carbon::now();

        // 1. Indikator untuk status DRAFT (7 hari masa retensi)
        if ($this->status === self::STATUS_DRAFT) {
            $expireAt = $this->updated_at->copy()->addDays(7);
            $diffSeconds = $now->diffInSeconds($expireAt, false);

            if ($diffSeconds <= 0) {
                return [
                    'label' => 'Kedaluwarsa (akan segera dihapus)',
                    'badge' => 'danger',
                    'icon' => 'bi-trash',
                    'expire_at' => $expireAt,
                    'expire_timestamp' => $expireAt->timestamp,
                ];
            }

            $diffHours = $now->diffInHours($expireAt, false);
            $diffDays = $now->diffInDays($expireAt, false);

            if ($diffHours < 24) {
                $label = "Hapus dlm {$diffHours} jam";
                $badge = 'danger';
            } else {
                $label = "Hapus dlm {$diffDays} hari";
                $badge = $diffDays <= 2 ? 'warning' : 'secondary';
            }

            return [
                'label' => $label,
                'badge' => $badge,
                'icon' => 'bi-hourglass-split',
                'expire_at' => $expireAt,
                'expire_timestamp' => $expireAt->timestamp,
            ];
        }

        // Status SELESAI tetap dihapus otomatis di backend setelah 3 hari,
        // namun tidak menampilkan indikator visual countdown agar antarmuka riwayat tetap bersih dan rapi.
        return null;
    }

    /**
     * Relasi PengajuanSpj belongsTo User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke RiwayatPengajuan
     */
    public function riwayatPengajuan(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(RiwayatPengajuan::class, 'pengajuan_spj_id')->orderBy('created_at', 'asc');
    }

    /**
     * Helper untuk membuat nomor SPJ auto increment berdasarkan bidang user
     */
    public static function generateNomorSpj(User $user): string
    {
        $roleCodes = [
            User::ROLE_SEKRETARIAT => 'SEKR',
            User::ROLE_BINWAS => 'BINW',
            User::ROLE_PENGELOLAAN_KEARSIPAN => 'ARSIP',
            User::ROLE_PPKM => 'PPKM',
        ];

        $code = $roleCodes[$user->role] ?? strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $user->role), 0, 4));
        $year = date('Y');
        $prefix = "SPJ/{$code}/{$year}/";

        // Cari nomor SPJ terakhir milik bidang ini di tahun berjalan
        $latest = self::where('nomor_spj', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('nomor_spj');

        $nextNumber = 1;
        if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        } else {
            // Fallback: hitung total pengajuan bidang ini untuk tahun berjalan + 1
            $countThisYear = self::where('user_id', $user->id)
                ->whereYear('created_at', $year)
                ->count();
            $nextNumber = $countThisYear + 1;
        }

        // Pastikan tidak tabrakan dengan nomor yang sudah ada
        do {
            $generated = sprintf('%s%04d', $prefix, $nextNumber);
            $exists = self::where('nomor_spj', $generated)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $generated;
    }

    /**
     * Helper untuk mencatat riwayat
     */
    public function recordRiwayat(string $aksi, string $statusSebelumnya = null, string $catatan = null)
    {
        return $this->riwayatPengajuan()->create([
            'user_id' => \Illuminate\Support\Facades\Auth::id() ?? $this->user_id,
            'status_sebelumnya' => $statusSebelumnya,
            'status_sesudahnya' => $this->status,
            'aksi' => $aksi,
            'catatan' => $catatan,
        ]);
    }
}
