<?php

namespace App\Http\Controllers\Bidang;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSpj;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengajuanSpjController extends Controller
{
    /**
     * Tampilkan daftar pengajuan SPJ milik user bidang yang sedang login.
     */
    public function index(Request $request): View
    {
        // Bersihkan draft kadaluwarsa dan data selesai lama
        PengajuanSpj::cleanupExpiredRecords();

        $userId = Auth::id();

        // Query pengajuan milik user sendiri
        $query = PengajuanSpj::where('user_id', $userId);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_pengajuan', $request->tanggal);
        }

        // Filter pencarian nomor SPJ, sub kegiatan, uraian
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_spj', 'like', "%{$keyword}%")
                  ->orWhere('sub_kegiatan', 'like', "%{$keyword}%")
                  ->orWhere('uraian', 'like', "%{$keyword}%");
            });
        }

        $pengajuanList = $query->latest('tanggal_pengajuan')
                               ->latest('id')
                               ->paginate(10)
                               ->withQueryString();

        return view('bidang.spj.index', compact('pengajuanList'));
    }

    /**
     * Tampilkan riwayat pengajuan SPJ milik user bidang.
     */
    public function history(): View
    {
        // Bersihkan draft kadaluwarsa dan data selesai lama
        PengajuanSpj::cleanupExpiredRecords();

        $userId = Auth::id();

        $riwayatList = PengajuanSpj::where('user_id', $userId)
            ->whereIn('status', [
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
            ])
            ->latest('updated_at')
            ->paginate(10);

        return view('bidang.spj.history', compact('riwayatList'));
    }

    /**
     * Tampilkan form pembuatan pengajuan SPJ baru.
     */
    public function create(): View
    {
        $nomorSpj = PengajuanSpj::generateNomorSpj(Auth::user());
        return view('bidang.spj.create', compact('nomorSpj'));
    }

    /**
     * Simpan data pengajuan SPJ baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        // Bersihkan format titik/rupiah menjadi angka murni sebelum divalidasi
        if ($request->has('jumlah_uang')) {
            $request->merge([
                'jumlah_uang' => str_replace('.', '', $request->jumlah_uang)
            ]);
        }

        $validated = $request->validate([
            'tanggal_pengajuan' => ['required', 'date'],
            'sub_kegiatan' => ['required', 'string', 'max:255'],
            'jumlah_uang' => ['required', 'numeric', 'min:0'],
            'uraian' => ['required', 'string'],
            'bukti_pembayaran' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048', // 2 MB
            ],
        ], [
            'tanggal_pengajuan.required' => 'Tanggal pengajuan wajib diisi.',
            'tanggal_pengajuan.date' => 'Format tanggal pengajuan tidak valid.',
            'sub_kegiatan.required' => 'Sub kegiatan wajib diisi.',
            'jumlah_uang.required' => 'Jumlah uang wajib diisi.',
            'jumlah_uang.numeric' => 'Jumlah uang harus berupa angka.',
            'jumlah_uang.min' => 'Jumlah uang tidak boleh bernilai negatif.',
            'uraian.required' => 'Uraian pengajuan wajib diisi.',
            'bukti_pembayaran.file' => 'Bukti pembayaran harus berupa file yang valid.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus berupa JPG, JPEG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        // Simpan file bukti pembayaran jika diunggah
        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $extension = $file->getClientOriginalExtension();
            $filename = 'bukti_' . time() . '_' . Str::random(10) . '.' . $extension;
            $buktiPath = $file->storeAs('bukti_pembayaran', $filename, 'public');
        }

        // Generate nomor SPJ auto increment berdasarkan bidang user
        $nomorSpj = PengajuanSpj::generateNomorSpj(Auth::user());

        // Simpan data pengajuan dengan status default DRAFT
        $spj = PengajuanSpj::create([
            'nomor_spj' => $nomorSpj,
            'user_id' => Auth::id(),
            'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
            'sub_kegiatan' => $validated['sub_kegiatan'],
            'jumlah_uang' => $validated['jumlah_uang'],
            'uraian' => $validated['uraian'],
            'bukti_pembayaran' => $buktiPath,
            'status' => PengajuanSpj::STATUS_DRAFT,
        ]);

        $spj->recordRiwayat('Membuat pengajuan');

        return redirect()->route('bidang.spj.index')
            ->with('success', "Pengajuan berhasil dibuat dengan nomor [{$nomorSpj}].");
    }

    /**
     * Tampilkan detail pengajuan SPJ.
     * Dilindungi backend agar user tidak bisa melihat data milik user lain.
     */
    public function show(int $id): View
    {
        $spj = PengajuanSpj::findOrFail($id);

        // PROTEKSI BACKEND: Cegah akses jika bukan pemilik data
        if ($spj->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak melihat data pengajuan SPJ milik bidang lain.');
        }

        return view('bidang.spj.show', compact('spj'));
    }

    /**
     * Tampilkan form edit pengajuan SPJ.
     * Hanya boleh jika status masih DRAFT atau REVISI_VERIFIKATOR dan milik user yang bersangkutan.
     */
    public function edit(int $id): View
    {
        $spj = PengajuanSpj::findOrFail($id);

        // PROTEKSI BACKEND 1: Kepemilikan data
        if ($spj->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengubah data pengajuan SPJ milik bidang lain.');
        }

        // PROTEKSI BACKEND 2: Hanya status DRAFT atau REVISI VERIFIKATOR yang boleh diedit
        $allowedEditStatuses = [
            PengajuanSpj::STATUS_DRAFT,
            PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
        ];
        
        if (!in_array($spj->status, $allowedEditStatuses)) {
            abort(403, 'Pengajuan SPJ ini sedang diproses dan tidak dapat diedit kembali.');
        }

        return view('bidang.spj.edit', compact('spj'));
    }

    /**
     * Update pengajuan SPJ di database.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $spj = PengajuanSpj::findOrFail($id);

        // PROTEKSI BACKEND 1: Kepemilikan data
        if ($spj->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak memperbarui pengajuan SPJ ini.');
        }

        // PROTEKSI BACKEND 2: Hanya status DRAFT atau REVISI VERIFIKATOR yang boleh diubah
        $allowedEditStatuses = [
            PengajuanSpj::STATUS_DRAFT,
            PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
        ];
        
        if (!in_array($spj->status, $allowedEditStatuses)) {
            abort(403, 'Pengajuan SPJ ini sedang diproses dan tidak dapat diubah.');
        }

        // Bersihkan format titik/rupiah menjadi angka murni sebelum divalidasi
        if ($request->has('jumlah_uang')) {
            $request->merge([
                'jumlah_uang' => str_replace('.', '', $request->jumlah_uang)
            ]);
        }

        $validated = $request->validate([
            'tanggal_pengajuan' => ['required', 'date'],
            'sub_kegiatan' => ['required', 'string', 'max:255'],
            'jumlah_uang' => ['required', 'numeric', 'min:0'],
            'uraian' => ['required', 'string'],
            'bukti_pembayaran' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048', // 2 MB
            ],
        ], [
            'tanggal_pengajuan.required' => 'Tanggal pengajuan wajib diisi.',
            'tanggal_pengajuan.date' => 'Format tanggal pengajuan tidak valid.',
            'sub_kegiatan.required' => 'Sub kegiatan wajib diisi.',
            'jumlah_uang.required' => 'Jumlah uang wajib diisi.',
            'jumlah_uang.numeric' => 'Jumlah uang harus berupa angka.',
            'jumlah_uang.min' => 'Jumlah uang tidak boleh bernilai negatif.',
            'uraian.required' => 'Uraian pengajuan wajib diisi.',
            'bukti_pembayaran.file' => 'Bukti pembayaran harus berupa file yang valid.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus berupa JPG, JPEG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $updateData = [
            'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
            'sub_kegiatan' => $validated['sub_kegiatan'],
            'jumlah_uang' => $validated['jumlah_uang'],
            'uraian' => $validated['uraian'],
        ];

        // Jika ada unggahan gambar bukti pembayaran baru
        if ($request->hasFile('bukti_pembayaran')) {
            // Hapus file lama secara aman jika ada
            if ($spj->bukti_pembayaran && Storage::disk('public')->exists($spj->bukti_pembayaran)) {
                Storage::disk('public')->delete($spj->bukti_pembayaran);
            }

            // Simpan file baru dengan nama unik
            $file = $request->file('bukti_pembayaran');
            $extension = $file->getClientOriginalExtension();
            $filename = 'bukti_' . time() . '_' . Str::random(10) . '.' . $extension;
            $updateData['bukti_pembayaran'] = $file->storeAs('bukti_pembayaran', $filename, 'public');
        }

        $spj->update($updateData);

        return redirect()->route('bidang.spj.show', $spj->id)
            ->with('success', "Pengajuan berhasil diperbarui.");
    }

    /**
     * Hapus pengajuan SPJ.
     * Hanya boleh jika status DRAFT dan milik user sendiri.
     */
    public function destroy(int $id): RedirectResponse
    {
        $spj = PengajuanSpj::findOrFail($id);

        // PROTEKSI BACKEND 1: Kepemilikan data
        if ($spj->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak menghapus data ini.');
        }

        // PROTEKSI BACKEND 2: Hanya status DRAFT yang boleh dihapus
        if ($spj->status !== PengajuanSpj::STATUS_DRAFT) {
            abort(403, 'Pengajuan SPJ ini sudah tidak berstatus DRAFT dan tidak dapat dihapus.');
        }

        // Hapus file bukti pembayaran dari storage jika ada
        if ($spj->bukti_pembayaran && Storage::disk('public')->exists($spj->bukti_pembayaran)) {
            Storage::disk('public')->delete($spj->bukti_pembayaran);
        }

        $nomor = $spj->nomor_spj;
        $spj->delete();

        return redirect()->route('bidang.spj.index')
            ->with('success', "Pengajuan SPJ [{$nomor}] berhasil dihapus.");
    }

    /**
     * Kirim pengajuan SPJ ke Verifikator.
     * Boleh dari status DRAFT atau REVISI_VERIFIKATOR.
     */
    public function kirim(int $id): RedirectResponse
    {
        $spj = PengajuanSpj::findOrFail($id);

        // PROTEKSI BACKEND: Kepemilikan data
        if ($spj->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengirim pengajuan SPJ ini.');
        }

        // Hanya boleh kirim dari status berikut
        $allowedStatuses = [
            PengajuanSpj::STATUS_DRAFT,
            PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
        ];

        if (!in_array($spj->status, $allowedStatuses)) {
            abort(403, 'Pengajuan SPJ ini tidak dapat dikirim karena statusnya: ' . $spj->status);
        }

        // PROTEKSI BACKEND: Pastikan bukti pembayaran sudah diupload
        if (empty($spj->bukti_pembayaran)) {
            return back()->with('error', 'Gagal mengirim pengajuan. Bukti pembayaran wajib diunggah sebelum dapat dikirim ke Verifikator.');
        }

        $statusSebelumnya = $spj->status;

        $spj->update([
            'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
            'tanggal_dikirim' => now(),
        ]);

        $aksi = $statusSebelumnya === PengajuanSpj::STATUS_DRAFT ? 'Mengirim ke Verifikator' : 'Mengirim ulang ke Verifikator';
        $spj->recordRiwayat($aksi, $statusSebelumnya);

        return redirect()->route('bidang.spj.index')
            ->with('success', "Pengajuan berhasil dikirim ke Verifikator.");
    }
}
