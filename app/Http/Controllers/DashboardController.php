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

        if ($user->role === User::ROLE_ADMIN) {
            $stats = [
                'total_users' => User::count(),
                'total_spj' => PengajuanSpj::count(),
                'spj_draft' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DRAFT)->count(),
                'spj_proses' => PengajuanSpj::whereIn('status', [
                    PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    PengajuanSpj::STATUS_REVISI_BENDAHARA,
                ])->count(),
                'spj_selesai' => PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)->count(),
            ];
        } elseif ($user->isBidang()) {
            $mySpj = PengajuanSpj::where('user_id', $user->id);
            $stats = [
                'total_pengajuan' => (clone $mySpj)->count(),
                'draft' => (clone $mySpj)->where('status', PengajuanSpj::STATUS_DRAFT)->count(),
                'dikirim' => (clone $mySpj)->where('status', PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR)->count(),
                'revisi' => (clone $mySpj)->whereIn('status', [
                    PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    PengajuanSpj::STATUS_REVISI_BENDAHARA,
                ])->count(),
                'selesai' => (clone $mySpj)->where('status', PengajuanSpj::STATUS_SELESAI)->count(),
            ];
        } elseif ($user->role === User::ROLE_VERIFIKATOR) {
            $stats = [
                'menunggu_verifikasi' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR)->count(),
                'sudah_diteruskan' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA)->count(),
                'revisi_dikembalikan' => PengajuanSpj::where('status', PengajuanSpj::STATUS_REVISI_VERIFIKATOR)->count(),
                'selesai' => PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)->count(),
            ];
        } elseif ($user->role === User::ROLE_BENDAHARA) {
            $stats = [
                'menunggu_pencairan' => PengajuanSpj::where('status', PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA)->count(),
                'revisi_dikembalikan' => PengajuanSpj::where('status', PengajuanSpj::STATUS_REVISI_BENDAHARA)->count(),
                'selesai_dicairkan' => PengajuanSpj::where('status', PengajuanSpj::STATUS_SELESAI)->count(),
            ];
        }

        return view('dashboard', compact('user', 'stats'));
    }
}
