<?php

namespace Tests\Feature;

use App\Models\PengajuanSpj;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BidangSpjCrudTest extends TestCase
{
    /**
     * Test role yang berhak (User Bidang) dapat membuka form buat pengajuan
     */
    public function test_user_bidang_can_access_crud_pages(): void
    {
        $sekretariat = User::where('email', 'sekretariat@dispersip.test')->first();

        $response = $this->actingAs($sekretariat)->get('/bidang/spj');
        $response->assertStatus(200);
        $response->assertSee('Daftar Pengajuan Saya');

        $createResponse = $this->actingAs($sekretariat)->get('/bidang/spj/create');
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Form Buat Pengajuan SPJ');
    }

    /**
     * Test role non-bidang dilarang membuka rute CRUD Bidang
     */
    public function test_non_bidang_cannot_access_bidang_crud(): void
    {
        $verifikator = User::where('email', 'verifikator@dispersip.test')->first();

        $response = $this->actingAs($verifikator)->get('/bidang/spj');
        $response->assertStatus(403);

        $createResponse = $this->actingAs($verifikator)->get('/bidang/spj/create');
        $createResponse->assertStatus(403);
    }

    /**
     * Test sidebar menyesuaikan role user
     */
    public function test_sidebar_displays_correct_menus_per_role(): void
    {
        // 1. Admin
        $admin = User::where('email', 'admin@dispersip.test')->first();
        $adminView = $this->actingAs($admin)->get('/dashboard');
        $adminView->assertSee('Data User');
        $adminView->assertSee('Data Pengajuan SPJ');
        $adminView->assertDontSee('Buat Pengajuan');

        // 2. User Bidang
        $binwas = User::where('email', 'binwas@dispersip.test')->first();
        $bidangView = $this->actingAs($binwas)->get('/dashboard');
        $bidangView->assertSee('Buat Pengajuan');
        $bidangView->assertSee('Pengajuan Saya');
        $bidangView->assertDontSee('Data User');

        // 3. Verifikator
        $verifikator = User::where('email', 'verifikator@dispersip.test')->first();
        $verifView = $this->actingAs($verifikator)->get('/dashboard');
        $verifView->assertSee('Pengajuan Masuk');
        $verifView->assertSee('Riwayat Verifikasi');
        $verifView->assertDontSee('Buat Pengajuan');

        // 4. Bendahara
        $bendahara = User::where('email', 'bendahara@dispersip.test')->first();
        $bendaharaView = $this->actingAs($bendahara)->get('/dashboard');
        $bendaharaView->assertSee('Pengajuan Masuk');
        $bendaharaView->assertSee('Riwayat Pengajuan');
        $bendaharaView->assertDontSee('Riwayat Verifikasi');
    }

    /**
     * Test validasi upload bukti pembayaran maksimal 512 KB
     */
    public function test_bukti_pembayaran_max_size_512kb_validation(): void
    {
        Storage::fake('public');
        $sekretariat = User::where('email', 'sekretariat@dispersip.test')->first();

        // 1. File melebihi 512 KB (misal 600 KB)
        $largeFile = UploadedFile::fake()->image('bukti_besar.jpg')->size(600);

        $response = $this->actingAs($sekretariat)->post('/bidang/spj', [
            'nomor_spj' => 'SPJ/TEST/OVERSIZE/' . time(),
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Kegiatan Uji Coba Ukuran',
            'jumlah_uang' => 2000000,
            'uraian' => 'Uji coba file lebih dari 512 KB',
            'bukti_pembayaran' => $largeFile,
        ]);

        $response->assertSessionHasErrors([
            'bukti_pembayaran' => 'Ukuran bukti pembayaran maksimal 512 KB.',
        ]);

        // 2. File bukan gambar (misal pdf)
        $pdfFile = UploadedFile::fake()->create('dokumen.pdf', 200, 'application/pdf');

        $responsePdf = $this->actingAs($sekretariat)->post('/bidang/spj', [
            'nomor_spj' => 'SPJ/TEST/PDF/' . time(),
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Kegiatan Uji Coba PDF',
            'jumlah_uang' => 2000000,
            'uraian' => 'Uji coba file pdf',
            'bukti_pembayaran' => $pdfFile,
        ]);

        $responsePdf->assertSessionHasErrors('bukti_pembayaran');
    }

    /**
     * Test buat pengajuan SPJ berhasil dengan file gambar valid <= 512 KB
     */
    public function test_user_can_create_spj_with_valid_image(): void
    {
        Storage::fake('public');
        $ppkm = User::where('email', 'ppkm@dispersip.test')->first();

        $validFile = UploadedFile::fake()->image('nota.png')->size(350); // 350 KB
        $nomorSpj = 'SPJ/PPKM/' . time() . '/002';

        $response = $this->actingAs($ppkm)->post('/bidang/spj', [
            'nomor_spj' => $nomorSpj,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Pelatihan Kearsipan Komunitas',
            'jumlah_uang' => 3750000,
            'uraian' => 'Konsumsi dan spanduk sosialisasi kearsipan',
            'bukti_pembayaran' => $validFile,
        ]);

        $response->assertRedirect('/bidang/spj');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan_spj', [
            'nomor_spj' => $nomorSpj,
            'user_id' => $ppkm->id,
            'status' => 'DRAFT',
            'jumlah_uang' => 3750000,
        ]);

        $spj = PengajuanSpj::where('nomor_spj', $nomorSpj)->first();
        $this->assertNotNull($spj->bukti_pembayaran);
        Storage::disk('public')->assertExists($spj->bukti_pembayaran);
    }

    /**
     * Test isolasi data: user bidang tidak boleh melihat/membuka data milik bidang lain via URL
     */
    public function test_user_cannot_access_other_user_spj_detail(): void
    {
        $sekretariat = User::where('email', 'sekretariat@dispersip.test')->first();
        $binwas = User::where('email', 'binwas@dispersip.test')->first();

        // SPJ milik Sekretariat
        $spjSekretariat = PengajuanSpj::create([
            'nomor_spj' => 'SPJ/SEKR/ISOLATION/' . time(),
            'user_id' => $sekretariat->id,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Rahasia Sekretariat',
            'jumlah_uang' => 1000000,
            'uraian' => 'Data khusus sekretariat',
            'status' => 'DRAFT',
        ]);

        // Pemilik data (Sekretariat) bisa membuka
        $ownerResponse = $this->actingAs($sekretariat)->get("/bidang/spj/{$spjSekretariat->id}");
        $ownerResponse->assertStatus(200);
        $ownerResponse->assertSee($spjSekretariat->nomor_spj);

        // User bidang lain (BINWAS) dilarang membuka (403 Forbidden)
        $intruderResponse = $this->actingAs($binwas)->get("/bidang/spj/{$spjSekretariat->id}");
        $intruderResponse->assertStatus(403);
    }

    /**
     * Test tombol dan backend edit & hapus: hanya boleh saat status DRAFT
     */
    public function test_user_can_only_edit_and_delete_when_status_is_draft(): void
    {
        Storage::fake('public');
        $pengelolaan = User::where('email', 'pengelolaan@dispersip.test')->first();

        // Buat SPJ berstatus DIKIRIM_KE_VERIFIKATOR (Bukan DRAFT)
        $spjSubmitted = PengajuanSpj::create([
            'nomor_spj' => 'SPJ/PENG/SUBMITTED/' . time(),
            'user_id' => $pengelolaan->id,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Pemeliharaan Ruang Depo Arsip',
            'jumlah_uang' => 5000000,
            'uraian' => 'Sudah dikirimkan berkasnya',
            'status' => 'DIKIRIM_KE_VERIFIKATOR',
        ]);

        // 1. Pada halaman detail dan daftar, tombol edit & hapus tidak tersedia
        $detailResponse = $this->actingAs($pengelolaan)->get("/bidang/spj/{$spjSubmitted->id}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertDontSee('Edit Pengajuan');

        // 2. Proteksi Backend: Coba akses form edit langsung via URL -> Harus 403 Forbidden!
        $editFormResponse = $this->actingAs($pengelolaan)->get("/bidang/spj/{$spjSubmitted->id}/edit");
        $editFormResponse->assertStatus(403);

        // 3. Proteksi Backend: Coba kirim update via HTTP PUT -> Harus 403 Forbidden!
        $updateResponse = $this->actingAs($pengelolaan)->put("/bidang/spj/{$spjSubmitted->id}", [
            'nomor_spj' => $spjSubmitted->nomor_spj,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Coba ubah',
            'jumlah_uang' => 5000000,
            'uraian' => 'Mencoba paksa update',
        ]);
        $updateResponse->assertStatus(403);

        // 4. Proteksi Backend: Coba hapus via HTTP DELETE -> Harus 403 Forbidden!
        $deleteResponse = $this->actingAs($pengelolaan)->delete("/bidang/spj/{$spjSubmitted->id}");
        $deleteResponse->assertStatus(403);
    }

    /**
     * Test saat update gambar baru, gambar lama dihapus dari storage secara aman
     */
    public function test_updating_bukti_pembayaran_deletes_old_file(): void
    {
        Storage::fake('public');
        $sekretariat = User::where('email', 'sekretariat@dispersip.test')->first();

        // 1. Upload file awal
        $oldFile = UploadedFile::fake()->image('bukti_lama.jpg')->size(200);
        $oldPath = $oldFile->storeAs('bukti_pembayaran', 'bukti_lama.jpg', 'public');

        $spj = PengajuanSpj::create([
            'nomor_spj' => 'SPJ/REPLACE/FILE/' . time(),
            'user_id' => $sekretariat->id,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Kegiatan Penggantian File',
            'jumlah_uang' => 1200000,
            'uraian' => 'Akan mengganti bukti nota',
            'status' => 'DRAFT',
            'bukti_pembayaran' => $oldPath,
        ]);

        Storage::disk('public')->assertExists($oldPath);

        // 2. Lakukan update dengan file baru
        $newFile = UploadedFile::fake()->image('bukti_baru.png')->size(250);

        $response = $this->actingAs($sekretariat)->put("/bidang/spj/{$spj->id}", [
            'nomor_spj' => $spj->nomor_spj,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Kegiatan Penggantian File (Diperbarui)',
            'jumlah_uang' => 1200000,
            'uraian' => 'Bukti nota sudah diganti yang baru',
            'bukti_pembayaran' => $newFile,
        ]);

        $response->assertRedirect("/bidang/spj/{$spj->id}");

        // Verifikasi: file lama sudah terhapus, file baru tersimpan
        Storage::disk('public')->assertMissing($oldPath);

        $spj->refresh();
        $this->assertNotEquals($oldPath, $spj->bukti_pembayaran);
        Storage::disk('public')->assertExists($spj->bukti_pembayaran);
    }
}
