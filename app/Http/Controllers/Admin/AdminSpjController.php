<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSpj;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSpjController extends Controller
{
    /**
     * Tampilkan data user & role
     */
    public function users(): View
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    /**
     * Tampilkan seluruh data pengajuan SPJ di sistem
     */
    public function index(Request $request): View
    {
        $query = PengajuanSpj::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuanList = $query->latest('tanggal_pengajuan')->paginate(10)->withQueryString();

        return view('admin.spj.index', compact('pengajuanList'));
    }

    /**
     * Tampilkan riwayat pengajuan SPJ
     */
    public function history(): View
    {
        $riwayatList = PengajuanSpj::with('user')
            ->whereIn('status', [
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
            ])
            ->latest('updated_at')
            ->paginate(10);

        return view('admin.spj.history', compact('riwayatList'));
    }
}
