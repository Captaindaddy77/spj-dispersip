<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSpj;
use Illuminate\View\View;

class VerifikatorSpjController extends Controller
{
    /**
     * Tampilkan pengajuan masuk yang perlu diverifikasi
     */
    public function index(): View
    {
        $pengajuanMasuk = PengajuanSpj::with('user')
            ->where('status', PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR)
            ->latest('tanggal_dikirim')
            ->paginate(10);

        return view('verifikator.spj.index', compact('pengajuanMasuk'));
    }

    /**
     * Tampilkan riwayat berkas yang sudah diverifikasi
     */
    public function history(): View
    {
        $riwayatVerifikasi = PengajuanSpj::with('user')
            ->whereIn('status', [
                PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                PengajuanSpj::STATUS_REVISI_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
            ])
            ->latest('tanggal_verifikasi')
            ->paginate(10);

        return view('verifikator.spj.history', compact('riwayatVerifikasi'));
    }
}
