<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSpj;
use Illuminate\View\View;

class BendaharaSpjController extends Controller
{
    /**
     * Tampilkan pengajuan masuk yang siap diproses/dicairkan oleh bendahara
     */
    public function index(): View
    {
        $pengajuanMasuk = PengajuanSpj::with('user')
            ->where('status', PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA)
            ->latest('tanggal_verifikasi')
            ->paginate(10);

        return view('bendahara.spj.index', compact('pengajuanMasuk'));
    }

    /**
     * Tampilkan riwayat pengajuan SPJ oleh bendahara
     */
    public function history(): View
    {
        $riwayatPengajuan = PengajuanSpj::with('user')
            ->whereIn('status', [
                PengajuanSpj::STATUS_REVISI_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
            ])
            ->latest('tanggal_finalisasi')
            ->paginate(10);

        return view('bendahara.spj.history', compact('riwayatPengajuan'));
    }
}
