<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSpj;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BendaharaSpjController extends Controller
{
    /**
     * Tampilkan pengajuan masuk yang siap diproses/dicairkan oleh bendahara
     */
    public function index(Request $request): View
    {
        $query = PengajuanSpj::with('user')
            ->where('status', PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA);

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

        $pengajuanMasuk = $query->latest('tanggal_verifikasi')->paginate(10)->withQueryString();

        return view('bendahara.spj.index', compact('pengajuanMasuk'));
    }

    /**
     * Tampilkan detail pengajuan untuk diperiksa bendahara
     */
    public function show(int $id): View
    {
        $spj = PengajuanSpj::with('user')->findOrFail($id);

        if (!in_array($spj->status, [
            PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
            PengajuanSpj::STATUS_REVISI_BENDAHARA,
        ])) {
            abort(403, 'Berkas SPJ ini tidak dalam antrian proses bendahara.');
        }

        return view('bendahara.spj.show', compact('spj'));
    }

    /**
     * Finalisasi SPJ — tandai sebagai SELESAI / dicairkan
     */
    public function selesai(int $id): RedirectResponse
    {
        $spj = PengajuanSpj::findOrFail($id);

        if ($spj->status !== PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA) {
            abort(403, 'Berkas SPJ ini tidak dapat difinalisasi karena statusnya bukan DIKIRIM_KE_BENDAHARA.');
        }

        $statusSebelumnya = $spj->status;

        $spj->update([
            'status' => PengajuanSpj::STATUS_SELESAI,
            'tanggal_finalisasi' => now(),
        ]);

        $spj->recordRiwayat('Pengajuan selesai', $statusSebelumnya);

        return redirect()->route('bendahara.spj.index')
            ->with('success', "Pengajuan SPJ telah selesai.");
    }

    /**
     * Kembalikan SPJ ke User Bidang dengan catatan revisi bendahara
     */
    public function revisi(Request $request, int $id): RedirectResponse
    {
        $spj = PengajuanSpj::findOrFail($id);

        if ($spj->status !== PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA) {
            abort(403, 'Berkas SPJ ini tidak dapat dikembalikan karena statusnya bukan DIKIRIM_KE_BENDAHARA.');
        }

        $request->validate([
            'catatan_bendahara' => ['required', 'string', 'min:10'],
        ], [
            'catatan_bendahara.required' => 'Catatan revisi bendahara wajib diisi.',
            'catatan_bendahara.min' => 'Catatan revisi minimal 10 karakter.',
        ]);

        $statusSebelumnya = $spj->status;

        $spj->update([
            'status' => PengajuanSpj::STATUS_REVISI_BENDAHARA,
            'catatan_bendahara' => $request->catatan_bendahara,
            'tanggal_finalisasi' => now(),
        ]);

        $spj->recordRiwayat('Bendahara mengembalikan', $statusSebelumnya, $request->catatan_bendahara);

        return redirect()->route('bendahara.spj.index')
            ->with('success', "Pengajuan dikembalikan untuk revisi.");
    }

    /**
     * Tampilkan riwayat pengajuan SPJ oleh bendahara
     */
    public function history(Request $request): View
    {
        $query = PengajuanSpj::with('user')
            ->whereIn('status', [
                PengajuanSpj::STATUS_REVISI_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
            ]);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_spj', 'like', "%{$keyword}%")
                  ->orWhere('sub_kegiatan', 'like', "%{$keyword}%");
            });
        }

        $riwayatPengajuan = $query->latest('tanggal_finalisasi')->paginate(10)->withQueryString();

        return view('bendahara.spj.history', compact('riwayatPengajuan'));
    }
}
