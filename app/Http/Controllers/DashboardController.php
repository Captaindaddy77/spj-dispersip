<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSpj;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard sesuai role user dengan statistik ringkas
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $stats = [];
        $pengajuanTerbaru = null;

        if ($user->role === User::ROLE_ADMIN) {
            $stats = [
                'total_users' => User::count(),
                'total_pengajuan' => PengajuanSpj::count(),
                'menunggu_verifikator' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR)->count(),
                'menunggu_bendahara' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA)->count(),
                'revisi' => PengajuanSpj::whereIn('status', [PengajuanSpj::STATUS_REVISI_VERIFIKATOR, PengajuanSpj::STATUS_REVISI_BENDAHARA])->count(),
                'selesai' => PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)->count(),
                'total_nilai_spj' => PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)->sum('jumlah_uang'),
                
                // Statistik per bidang
                'bidang_sekretariat' => PengajuanSpj::whereHas('user', fn($q) => $q->where('role', 'Sekretariat'))->count(),
                'bidang_binwas' => PengajuanSpj::whereHas('user', fn($q) => $q->where('role', 'BINWAS'))->count(),
                'bidang_pengelolaan' => PengajuanSpj::whereHas('user', fn($q) => $q->where('role', 'Pengelolaan Kearsipan'))->count(),
                'bidang_ppkm' => PengajuanSpj::whereHas('user', fn($q) => $q->where('role', 'PPKM'))->count(),
            ];
        } elseif ($user->isBidang()) {
            $mySpj = PengajuanSpj::where('user_id', $user->id);
            $stats = [
                'total_pengajuan' => (clone $mySpj)->count(),
                'draft' => (clone $mySpj)->where('status', PengajuanSpj::STATUS_DRAFT)->count(),
                'menunggu_verifikator' => (clone $mySpj)->where('status', PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR)->count(),
                'revisi' => (clone $mySpj)->whereIn('status', [
                    PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    PengajuanSpj::STATUS_REVISI_BENDAHARA,
                ])->count(),
                'menunggu_bendahara' => (clone $mySpj)->where('status', PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA)->count(),
                'selesai' => (clone $mySpj)->where('status', PengajuanSpj::STATUS_SELESAI)->count(),
            ];
            
            $pengajuanTerbaru = (clone $mySpj)->latest()->take(5)->get();
        } elseif ($user->role === User::ROLE_VERIFIKATOR) {
            $stats = [
                'menunggu_verifikasi' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR)->count(),
                'telah_diverifikasi' => PengajuanSpj::whereIn('status', [PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA, PengajuanSpj::STATUS_SELESAI])->count(),
                'pengajuan_revisi' => PengajuanSpj::where('status', PengajuanSpj::STATUS_REVISI_VERIFIKATOR)->count(),
                'pengajuan_hari_ini' => PengajuanSpj::whereDate('tanggal_dikirim', today())->count(),
            ];
        } elseif ($user->role === User::ROLE_BENDAHARA) {
            $stats = [
                'menunggu_pemeriksaan' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA)->count(),
                'pengajuan_selesai' => PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)->count(),
                'pengajuan_revisi' => PengajuanSpj::where('status', PengajuanSpj::STATUS_REVISI_BENDAHARA)->count(),
                'total_nilai_spj' => PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)->sum('jumlah_uang'),
            ];
        }

        return view('dashboard', compact('user', 'stats', 'pengajuanTerbaru'));
    }
}
