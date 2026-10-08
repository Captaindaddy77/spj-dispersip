<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummySpjSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidangUsers = \App\Models\User::whereIn('role', ['Sekretariat', 'BINWAS', 'Pengelolaan Kearsipan', 'PPKM'])->get();
        $verifikator = \App\Models\User::where('role', 'Verifikator')->first();
        $bendahara = \App\Models\User::where('role', 'Bendahara')->first();

        $statuses = [
            \App\Models\PengajuanSpj::STATUS_DRAFT,
            \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
            \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
            \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
            \App\Models\PengajuanSpj::STATUS_REVISI_BENDAHARA,
            \App\Models\PengajuanSpj::STATUS_SELESAI
        ];

        $kegiatanList = [
            'Pengadaan Alat Tulis Kantor (ATK) dan Barang Cetakan',
            'Belanja Makanan dan Minuman Rapat Koordinasi',
            'Pemeliharaan Kendaraan Dinas Operasional',
            'Perjalanan Dinas Dalam Daerah',
            'Belanja Modal Peralatan dan Mesin',
            'Penyelenggaraan Bimbingan Teknis dan Sosialisasi',
            'Pengadaan Seragam Dinas Pegawai',
            'Pemeliharaan Gedung dan Bangunan Kantor'
        ];

        foreach ($bidangUsers as $user) {
            // Pilih 3 status secara acak agar total data tidak terlalu banyak (sekitar 12 data)
            $randomStatusKeys = array_rand($statuses, 3);
            
            foreach ($randomStatusKeys as $key) {
                $status = $statuses[$key];
                $subKegiatan = $kegiatanList[array_rand($kegiatanList)] . ' Bagian ' . $user->role;
                
                $spj = \App\Models\PengajuanSpj::create([
                    'user_id' => $user->id,
                    'nomor_spj' => 'SPJ/' . strtoupper(substr($user->role, 0, 4)) . '/' . rand(100,999) . '/' . $key . '/' . time(),
                    'tanggal_pengajuan' => now()->subDays(rand(1, 30)),
                    'sub_kegiatan' => $subKegiatan,
                    'jumlah_uang' => rand(10, 100) * 150000,
                    'uraian' => 'Pengajuan biaya untuk ' . strtolower($subKegiatan) . ' tahun anggaran 2026.',
                    'status' => $status
                ]);
                
                $spj->recordRiwayat('Membuat pengajuan');
                
                if ($status !== \App\Models\PengajuanSpj::STATUS_DRAFT) {
                    $spj->recordRiwayat('Mengirim ke Verifikator', \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR);
                }
                
                if ($status === \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR) {
                    $spj->recordRiwayat('Dikembalikan oleh Verifikator', \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR, 'Tolong perbaiki lampiran karena kurang jelas', $verifikator->id ?? null);
                }
                
                if (in_array($status, [
                    \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA, 
                    \App\Models\PengajuanSpj::STATUS_REVISI_BENDAHARA, 
                    \App\Models\PengajuanSpj::STATUS_SELESAI
                ])) {
                    $spj->recordRiwayat('Disetujui oleh Verifikator', \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA, 'Dokumen lengkap dan valid', $verifikator->id ?? null);
                }
                
                if ($status === \App\Models\PengajuanSpj::STATUS_REVISI_BENDAHARA) {
                    $spj->recordRiwayat('Dikembalikan oleh Bendahara', \App\Models\PengajuanSpj::STATUS_REVISI_BENDAHARA, 'Uang tidak sesuai dengan kwitansi', $bendahara->id ?? null);
                }
                
                if ($status === \App\Models\PengajuanSpj::STATUS_SELESAI) {
                    $spj->recordRiwayat('Diselesaikan oleh Bendahara', \App\Models\PengajuanSpj::STATUS_SELESAI, 'Pembayaran telah diproses ke rekening', $bendahara->id ?? null);
                }
            }
        }
    }
}
