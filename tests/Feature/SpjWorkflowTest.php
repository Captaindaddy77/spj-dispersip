<?php

namespace Tests\Feature;

use App\Models\PengajuanSpj;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SpjWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_full_spj_workflow_success()
    {
        $bidang = User::where('role', 'Sekretariat')->first();
        $verifikator = User::where('role', 'Verifikator')->first();
        $bendahara = User::where('role', 'Bendahara')->first();

        // 1. Bidang membuat DRAFT
        $spj = PengajuanSpj::create([
            'nomor_spj' => 'SPJ-TEST-001',
            'user_id' => $bidang->id,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
            'sub_kegiatan' => 'Rapat Rutin',
            'jumlah_uang' => 1500000,
            'uraian' => 'Konsumsi Rapat Rutin Bulanan',
            'status' => PengajuanSpj::STATUS_DRAFT,
            'bukti_pembayaran' => 'dummy/path/bukti1.jpg',
        ]);

        // 2. Bidang Kirim ke Verifikator
        $this->actingAs($bidang)
             ->post(route('bidang.spj.kirim', $spj->id))
             ->assertRedirect(route('bidang.spj.index'))
             ->assertSessionHas('success');
             
        $this->assertEquals(PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR, $spj->fresh()->status);
        $this->assertNotNull($spj->fresh()->tanggal_dikirim);

        // 3. Verifikator Setujui
        $this->actingAs($verifikator)
             ->post(route('verifikator.spj.approve', $spj->id))
             ->assertRedirect(route('verifikator.spj.index'))
             ->assertSessionHas('success');

        $this->assertEquals(PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA, $spj->fresh()->status);
        $this->assertNotNull($spj->fresh()->tanggal_verifikasi);

        // 4. Bendahara Finalisasi (Selesai)
        $this->actingAs($bendahara)
             ->post(route('bendahara.spj.selesai', $spj->id))
             ->assertRedirect(route('bendahara.spj.index'))
             ->assertSessionHas('success');

        $this->assertEquals(PengajuanSpj::STATUS_SELESAI, $spj->fresh()->status);
        $this->assertNotNull($spj->fresh()->tanggal_finalisasi);
    }

    public function test_verifikator_revisi_workflow()
    {
        $bidang = User::where('role', 'Sekretariat')->first();
        $verifikator = User::where('role', 'Verifikator')->first();

        $spj = PengajuanSpj::create([
            'nomor_spj' => 'SPJ-TEST-002',
            'user_id' => $bidang->id,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
            'sub_kegiatan' => 'ATK',
            'jumlah_uang' => 500000,
            'uraian' => 'Pembelian ATK',
            'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
            'bukti_pembayaran' => 'dummy/path/bukti2.jpg',
        ]);

        $this->actingAs($verifikator)
             ->post(route('verifikator.spj.revisi', $spj->id), [
                 'catatan_verifikator' => 'Bukti pembayaran kabur, tolong foto ulang.',
             ])
             ->assertRedirect(route('verifikator.spj.index'));

        $spj->refresh();
        $this->assertEquals(PengajuanSpj::STATUS_REVISI_VERIFIKATOR, $spj->status);
        $this->assertEquals('Bukti pembayaran kabur, tolong foto ulang.', $spj->catatan_verifikator);

        // Bidang kirim ulang dari revisi
        $this->actingAs($bidang)
             ->post(route('bidang.spj.kirim', $spj->id))
             ->assertRedirect(route('bidang.spj.index'));

        $this->assertEquals(PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR, $spj->fresh()->status);
    }
}
