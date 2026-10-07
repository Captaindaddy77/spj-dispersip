<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPengajuan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pengajuan';

    protected $fillable = [
        'pengajuan_spj_id',
        'user_id',
        'status_sebelumnya',
        'status_sesudahnya',
        'aksi',
        'catatan',
    ];

    public function pengajuanSpj(): BelongsTo
    {
        return $this->belongsTo(PengajuanSpj::class, 'pengajuan_spj_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
