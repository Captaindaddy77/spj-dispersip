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
     * Tampilkan seluruh data pengajuan SPJ di sistem
     */
    public function index(Request $request): View
    {
        // Bersihkan draft kadaluwarsa dan data selesai lama (>3 hari)
        PengajuanSpj::cleanupExpiredRecords();

        $query = PengajuanSpj::with('user');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_pengajuan', $request->tanggal);
        }

        if ($request->filled('bidang')) {
            $query->whereHas('user', fn($q) => $q->where('role', $request->bidang));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_spj', 'like', "%{$keyword}%")
                  ->orWhere('sub_kegiatan', 'like', "%{$keyword}%")
                  ->orWhere('uraian', 'like', "%{$keyword}%");
            });
        }

        $pengajuanList = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.spj.index', compact('pengajuanList'));
    }

    /**
     * Tampilkan detail pengajuan SPJ (Read-Only)
     */
    public function show(int $id): View
    {
        $spj = PengajuanSpj::with(['user', 'riwayatPengajuan.user'])->findOrFail($id);
        
        return view('admin.spj.show', compact('spj'));
    }

    /**
     * Tampilkan riwayat pengajuan SPJ (opsional)
     */
    public function history(): View
    {
        // Bersihkan data lama saat membuka halaman riwayat
        PengajuanSpj::cleanupExpiredRecords();

        $riwayatList = PengajuanSpj::with('user')
            ->whereIn('status', [
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
            ])
            ->latest('updated_at')
            ->paginate(10);

        return view('admin.spj.history', compact('riwayatList'));
    }

    /**
     * Hapus pengajuan SPJ berserta seluruh riwayatnya.
     */
    public function destroy(int $id)
    {
        $spj = PengajuanSpj::findOrFail($id);
        
        // Hapus file bukti pembayaran dari storage jika ada
        if ($spj->bukti_pembayaran && \Illuminate\Support\Facades\Storage::disk('public')->exists($spj->bukti_pembayaran)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($spj->bukti_pembayaran);
        }

        // Hapus data (otomatis menghapus riwayat_pengajuan karena constraint onDelete cascade di database)
        $spj->delete();

        return back()->with('success', "Pengajuan SPJ beserta seluruh riwayatnya berhasil dihapus secara permanen.");
    }
}
