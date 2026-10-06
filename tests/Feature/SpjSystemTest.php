<?php

namespace Tests\Feature;

use App\Models\PengajuanSpj;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpjSystemTest extends TestCase
{
    /**
     * Test halaman utama dapat diakses
     */
    public function test_welcome_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Dinas Perpustakaan dan Kearsipan Kota Banjarmasin');
    }

    /**
     * Test form login dapat dibuka
     */
    public function test_login_page_loads_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sistem Laporan SPJ');
    }

    /**
     * Test user belum login tidak bisa buka dashboard (auth middleware)
     */
    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Test semua 7 akun role dapat login dan membuka dashboard
     */
    public function test_all_seven_seeded_roles_can_login_and_see_dashboard(): void
    {
        $accounts = [
            'admin@dispersip.test' => 'Administrator',
            'verifikator@dispersip.test' => 'Verifikator',
            'bendahara@dispersip.test' => 'Bendahara',
            'sekretariat@dispersip.test' => 'Sekretariat',
            'binwas@dispersip.test' => 'BINWAS',
            'pengelolaan@dispersip.test' => 'Pengelolaan Kearsipan',
            'ppkm@dispersip.test' => 'PPKM',
        ];

        foreach ($accounts as $email => $role) {
            $user = User::where('email', $email)->first();
            $this->assertNotNull($user, "Akun $email harus ditemukan di database");
            $this->assertEquals($role, $user->role);

            // Test login via HTTP POST
            $loginResponse = $this->post('/login', [
                'email' => $email,
                'password' => 'password',
            ]);

            $loginResponse->assertRedirect('/dashboard');
            $this->assertAuthenticatedAs($user);

            // Test dashboard renders greeting and role
            $dashboardResponse = $this->actingAs($user)->get('/dashboard');
            $dashboardResponse->assertStatus(200);
            $dashboardResponse->assertSee("Selamat datang, " . $user->name);
            $dashboardResponse->assertSee("Role Anda:");
            $dashboardResponse->assertSee($role);

            // Test logout
            $logoutResponse = $this->actingAs($user)->post('/logout');
            $logoutResponse->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    /**
     * Test role middleware membatasi akses sesuai role
     */
    public function test_role_middleware_enforces_access_control(): void
    {
        $admin = User::where('email', 'admin@dispersip.test')->first();
        $verifikator = User::where('email', 'verifikator@dispersip.test')->first();

        // Admin boleh akses rute khusus Administrator
        $adminResponse = $this->actingAs($admin)->get('/admin/users');
        $adminResponse->assertStatus(200);

        // Verifikator dilarang akses rute khusus Administrator (403 Forbidden)
        $verifikatorResponse = $this->actingAs($verifikator)->get('/admin/users');
        $verifikatorResponse->assertStatus(403);
    }

    /**
     * Test model PengajuanSpj, relasi, constraint nomor_spj unik, dan status default DRAFT
     */
    public function test_pengajuan_spj_model_and_relations(): void
    {
        $sekretariat = User::where('email', 'sekretariat@dispersip.test')->first();

        // 1. Simpan pengajuan SPJ dengan nomor manual
        $manualNomorSpj = 'SPJ/SEKR/' . time() . '/001';
        $spj = PengajuanSpj::create([
            'nomor_spj' => $manualNomorSpj,
            'user_id' => $sekretariat->id,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Penyediaan Barang Cetakan dan Penggandaan',
            'jumlah_uang' => 1500000,
            'uraian' => 'Pembayaran fotocopy dan penjilidan laporan triwulan III',
            'bukti_pembayaran' => 'bukti_pembayaran_01.pdf',
        ]);

        $this->assertDatabaseHas('pengajuan_spj', [
            'id' => $spj->id,
            'nomor_spj' => $manualNomorSpj,
            'status' => 'DRAFT', // status default
            'user_id' => $sekretariat->id,
        ]);

        // 2. Test relasi belongsTo (User)
        $this->assertInstanceOf(User::class, $spj->user);
        $this->assertEquals($sekretariat->id, $spj->user->id);

        // 3. Test relasi hasMany (pengajuanSpj)
        $this->assertTrue($sekretariat->pengajuanSpj->contains($spj));

        // 4. Test constraint unique pada nomor_spj (tidak boleh duplicate)
        $this->expectException(QueryException::class);
        PengajuanSpj::create([
            'nomor_spj' => $manualNomorSpj, // Duplicate nomor
            'user_id' => $sekretariat->id,
            'tanggal_pengajuan' => '2026-10-06',
            'sub_kegiatan' => 'Kegiatan Lain',
            'jumlah_uang' => 500000,
            'uraian' => 'Pengajuan ulang nomor yang sama',
        ]);
    }
}
