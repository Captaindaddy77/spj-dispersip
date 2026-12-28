<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSpj;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikatorSpjController extends Controller
{
    /**
     * Tampilkan pengajuan masuk yang perlu diverifikasi
     */
    public function index(Request $request): View
    {
        $query = PengajuanSpj::with('user')
            ->where('status', PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_pengajuan', $request->tanggal);
        }

        if ($request->filled('bidang')) {
            $query->whereHas('user', fn($q) => $q->where('role', $request->bidang));
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_spj', 'like', "%{$keyword}%")
                  ->orWhere('sub_kegiatan', 'like', "%{$keyword}%")
                  ->orWhere('uraian', 'like', "%{$keyword}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$keyword}%"));
            });
        }

        $pengajuanMasuk = $query->latest('tanggal_dikirim')->paginate(10)->withQueryString();

        return view('verifikator.spj.index', compact('pengajuanMasuk'));
    }

    /**
     * Tampilkan detail pengajuan untuk diperiksa verifikator
     */
    public function show(int $id): View
    {
        $spj = PengajuanSpj::with('user')->findOrFail($id);

        // Hanya tampilkan yang dalam proses verifikasi
        if (!in_array($spj->status, [
            PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
            PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
        ])) {
            abort(403, 'Berkas SPJ ini tidak dalam antrian verifikasi.');
        }

        return view('verifikator.spj.show', compact('spj'));
    }

    /**
     * Setujui SPJ dan teruskan ke Bendahara
     */
    public function approve(int $id): RedirectResponse
    {
        $spj = PengajuanSpj::findOrFail($id);

        if ($spj->status !== PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR) {
            abort(403, 'Berkas ini tidak dapat disetujui karena statusnya bukan DIKIRIM_KE_VERIFIKATOR.');
        }

        $statusSebelumnya = $spj->status;

        $spj->update([
            'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
            'tanggal_verifikasi' => now(),
        ]);

        $spj->recordRiwayat('Pengajuan disetujui', $statusSebelumnya);

        return redirect()->route('verifikator.spj.index')
            ->with('success', "Pengajuan berhasil diteruskan ke Bendahara.");
    }

    /**
     * Kirim catatan revisi ke User Bidang
     */
    public function revisi(Request $request, int $id): RedirectResponse
    {
        $spj = PengajuanSpj::findOrFail($id);

        if ($spj->status !== PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR) {
            abort(403, 'Berkas ini tidak dapat diberi revisi karena statusnya bukan DIKIRIM_KE_VERIFIKATOR.');
        }

        $request->validate([
            'catatan_verifikator' => ['required', 'string', 'min:10'],
        ], [
            'catatan_verifikator.required' => 'Catatan revisi wajib diisi sebelum mengembalikan berkas.',
            'catatan_verifikator.min' => 'Catatan revisi minimal 10 karakter.',
        ]);

        $statusSebelumnya = $spj->status;

        $spj->update([
            'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
            'catatan_verifikator' => $request->catatan_verifikator,
            'tanggal_verifikasi' => now(),
        ]);

        $spj->recordRiwayat('Verifikator mengembalikan', $statusSebelumnya, $request->catatan_verifikator);

        return redirect()->route('verifikator.spj.index')
            ->with('success', "Pengajuan dikembalikan untuk revisi.");
    }

    /**
     * Tampilkan riwayat berkas yang sudah diverifikasi
     */
    public function history(Request $request): View
    {
        // Bersihkan data lama saat membuka halaman riwayat
        \App\Models\PengajuanSpj::cleanupExpiredRecords();

        $query = PengajuanSpj::with('user')
            ->whereIn('status', [
                PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
            ]);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_spj', 'like', "%{$keyword}%")
                  ->orWhere('sub_kegiatan', 'like', "%{$keyword}%");
            });
        }

        $riwayatVerifikasi = $query->latest('tanggal_verifikasi')->paginate(10)->withQueryString();

        return view('verifikator.spj.history', compact('riwayatVerifikasi'));
    }
}
