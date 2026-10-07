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
    public const STATUS_REVISI_BENDAHARA = 'REVISI_BENDAHARA';
    public const STATUS_SELESAI = 'SELESAI';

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
