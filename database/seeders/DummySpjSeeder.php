<?php

namespace Database\Seeders;

use App\Models\PengajuanSpj;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DummySpjSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidangUsers = User::whereIn('role', User::USER_BIDANG_ROLES)->get()->keyBy('role');
        $verifikator = User::where('role', User::ROLE_VERIFIKATOR)->first();
        $bendahara = User::where('role', User::ROLE_BENDAHARA)->first();

        Storage::disk('public')->makeDirectory('bukti_pembayaran');

        $roleCodes = [
            User::ROLE_SEKRETARIAT => 'SEKR',
            User::ROLE_BINWAS => 'BINW',
            User::ROLE_PENGELOLAAN_KEARSIPAN => 'ARSIP',
            User::ROLE_PPKM => 'PPKM',
        ];

        $year = date('Y');
        $datasets = $this->getDummyDatasets();

        foreach ($datasets as $role => $items) {
            $user = $bidangUsers->get($role);
            if (!$user) {
                continue;
            }

            $code = $roleCodes[$role] ?? 'SPJ';

            foreach ($items as $index => $item) {
                $counter = $index + 1;
                $nomorSpj = sprintf('SPJ/%s/%s/%04d', $code, $year, $counter);

                // Lewati jika nomor SPJ sudah ada agar seeder aman dijalankan ulang
                if (PengajuanSpj::where('nomor_spj', $nomorSpj)->exists()) {
                    continue;
                }

                $status = $item['status'];
                $now = Carbon::now();

                $tanggalPengajuan = $now->copy()->subDays($item['days_ago']);
                $createdAt = $tanggalPengajuan->copy()->setTime(9 + ($index % 6), 15 + ($index * 7) % 40);

                $tanggalDikirim = null;
                $tanggalVerifikasi = null;
                $tanggalFinalisasi = null;
                $updatedAt = $createdAt->copy();

                if ($status === PengajuanSpj::STATUS_DRAFT) {
                    $updatedAt = $now->copy()->subHours($item['draft_age_hours'] ?? 12);
                } else {
                    $sentHoursAgo = $item['sent_hours_ago'] ?? (($item['days_ago'] * 24) - 4);
                    $tanggalDikirim = $now->copy()->subHours(max(1, $sentHoursAgo));
                    $updatedAt = $tanggalDikirim->copy();
                }

                if (in_array($status, [
                    PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    PengajuanSpj::STATUS_SELESAI,
                ])) {
                    $verifHoursAgo = $item['verif_hours_ago'] ?? max(2, ($item['sent_hours_ago'] ?? 48) - 18);
                    $tanggalVerifikasi = $now->copy()->subHours($verifHoursAgo);
                    $updatedAt = $tanggalVerifikasi->copy();
                }

                if ($status === PengajuanSpj::STATUS_SELESAI) {
                    // Dijaga < 3 hari agar tidak langsung terhapus oleh cleanupExpiredRecords()
                    $finalHoursAgo = $item['final_hours_ago'] ?? 12;
                    $tanggalFinalisasi = $now->copy()->subHours($finalHoursAgo);
                    $updatedAt = $tanggalFinalisasi->copy();
                }

                // Generate dummy bukti pembayaran (PNG atau PDF)
                $buktiPath = null;
                if ($item['with_bukti'] ?? ($status !== PengajuanSpj::STATUS_DRAFT)) {
                    $format = $item['bukti_format'] ?? 'png';
                    $buktiPath = $this->createDummyBuktiFile(
                        $nomorSpj,
                        $role,
                        $item['vendor'] ?? 'CV. Borneo Mandiri Banjarmasin',
                        $item['jumlah_uang'],
                        $tanggalPengajuan->format('d/m/Y'),
                        $item['sub_kegiatan'],
                        $format
                    );
                }

                $spj = new PengajuanSpj([
                    'user_id' => $user->id,
                    'nomor_spj' => $nomorSpj,
                    'tanggal_pengajuan' => $tanggalPengajuan->toDateString(),
                    'sub_kegiatan' => $item['sub_kegiatan'],
                    'jumlah_uang' => $item['jumlah_uang'],
                    'uraian' => $item['uraian'],
                    'bukti_pembayaran' => $buktiPath,
                    'status' => $status,
                    'catatan_verifikator' => $item['catatan_verifikator'] ?? null,
                    'catatan_bendahara' => $item['catatan_bendahara'] ?? null,
                    'tanggal_dikirim' => $tanggalDikirim,
                    'tanggal_verifikasi' => $tanggalVerifikasi,
                    'tanggal_finalisasi' => $tanggalFinalisasi,
                ]);
                $spj->timestamps = false;
                $spj->created_at = $createdAt;
                $spj->updated_at = $updatedAt;
                $spj->save();

                // Catat riwayat kronologis
                $this->createTimeline($spj, $user, $verifikator, $bendahara, $item, $createdAt, $tanggalDikirim, $tanggalVerifikasi, $tanggalFinalisasi);
            }
        }
    }

    /**
     * Buat timeline riwayat pengajuan yang realistis dan berurutan
     */
    protected function createTimeline(
        PengajuanSpj $spj,
        User $bidangUser,
        ?User $verifikator,
        ?User $bendahara,
        array $item,
        Carbon $createdAt,
        ?Carbon $tanggalDikirim,
        ?Carbon $tanggalVerifikasi,
        ?Carbon $tanggalFinalisasi
    ): void {
        $verifikatorId = $verifikator->id ?? $bidangUser->id;
        $bendaharaId = $bendahara->id ?? $bidangUser->id;

        $this->insertRiwayat($spj, $bidangUser->id, null, PengajuanSpj::STATUS_DRAFT, 'Membuat pengajuan', null, $createdAt);

        if ($spj->status === PengajuanSpj::STATUS_DRAFT) {
            return;
        }

        $hadRevisionCycle = $item['had_revision_cycle'] ?? false;

        if ($hadRevisionCycle && $tanggalDikirim && $tanggalVerifikasi) {
            $firstSent = $createdAt->copy()->addHours(2);
            $firstRevisi = $firstSent->copy()->addHours(6);
            $secondSent = $tanggalDikirim->copy();

            $this->insertRiwayat(
                $spj,
                $bidangUser->id,
                PengajuanSpj::STATUS_DRAFT,
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                'Mengirim ke Verifikator',
                null,
                $firstSent
            );
            $this->insertRiwayat(
                $spj,
                $verifikatorId,
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                'Verifikator mengembalikan',
                $item['catatan_revisi_sebelumnya'] ?? 'Mohon lengkapi rincian nota dan stempel penyedia.',
                $firstRevisi
            );
            $this->insertRiwayat(
                $spj,
                $bidangUser->id,
                PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                'Mengirim ulang ke Verifikator',
                null,
                $secondSent
            );
        } else {
            $this->insertRiwayat(
                $spj,
                $bidangUser->id,
                PengajuanSpj::STATUS_DRAFT,
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                'Mengirim ke Verifikator',
                null,
                $tanggalDikirim ?? $createdAt->copy()->addHours(2)
            );
        }

        if ($spj->status === PengajuanSpj::STATUS_REVISI_VERIFIKATOR) {
            $this->insertRiwayat(
                $spj,
                $verifikatorId,
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                'Verifikator mengembalikan',
                $item['catatan_verifikator'] ?? 'Berkas perlu diperbaiki.',
                $tanggalVerifikasi ?? Carbon::now()->subHours(12)
            );
            return;
        }

        if (in_array($spj->status, [PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA, PengajuanSpj::STATUS_SELESAI])) {
            $this->insertRiwayat(
                $spj,
                $verifikatorId,
                PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                'Pengajuan disetujui',
                $item['catatan_verifikator'] ?? 'Dokumen lengkap dan sesuai ketentuan.',
                $tanggalVerifikasi ?? Carbon::now()->subHours(24)
            );
        }

        if ($spj->status === PengajuanSpj::STATUS_SELESAI) {
            $this->insertRiwayat(
                $spj,
                $bendaharaId,
                PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                PengajuanSpj::STATUS_SELESAI,
                'Pengajuan selesai',
                $item['catatan_bendahara'] ?? 'Berkas valid, dana telah dicairkan.',
                $tanggalFinalisasi ?? Carbon::now()->subHours(6)
            );
        }
    }

    protected function insertRiwayat(
        PengajuanSpj $spj,
        int $userId,
        ?string $statusSebelum,
        string $statusSesudah,
        string $aksi,
        ?string $catatan,
        Carbon $timestamp
    ): void {
        $riwayat = $spj->riwayatPengajuan()->make([
            'user_id' => $userId,
            'status_sebelumnya' => $statusSebelum,
            'status_sesudahnya' => $statusSesudah,
            'aksi' => $aksi,
            'catatan' => $catatan,
        ]);
        $riwayat->timestamps = false;
        $riwayat->created_at = $timestamp;
        $riwayat->updated_at = $timestamp;
        $riwayat->save();
    }

    /**
     * Buat file bukti pembayaran dummy (PNG kwitansi/nota atau PDF)
     */
    protected function createDummyBuktiFile(
        string $nomorSpj,
        string $bidang,
        string $vendor,
        int|float $jumlah,
        string $tanggal,
        string $subKegiatan,
        string $format = 'png'
    ): string {
        $safeSlug = strtolower(str_replace(['/', ' '], '_', $nomorSpj));

        if ($format === 'pdf') {
            $path = "bukti_pembayaran/dummy_{$safeSlug}.pdf";
            if (!Storage::disk('public')->exists($path)) {
                $pdfContent = $this->buildSimplePdf($nomorSpj, $bidang, $vendor, $jumlah, $tanggal, $subKegiatan);
                Storage::disk('public')->put($path, $pdfContent);
            }
            return $path;
        }

        $path = "bukti_pembayaran/dummy_{$safeSlug}.png";
        if (!Storage::disk('public')->exists($path) && function_exists('imagecreatetruecolor')) {
            $width = 760;
            $height = 460;
            $img = imagecreatetruecolor($width, $height);

            $white = imagecolorallocate($img, 255, 255, 255);
            $lightBg = imagecolorallocate($img, 245, 249, 247);
            $primary = imagecolorallocate($img, 10, 77, 60);
            $dark = imagecolorallocate($img, 30, 41, 59);
            $muted = imagecolorallocate($img, 100, 116, 139);
            $border = imagecolorallocate($img, 203, 213, 225);
            $green = imagecolorallocate($img, 22, 163, 74);

            imagefilledrectangle($img, 0, 0, $width, $height, $white);
            imagefilledrectangle($img, 0, 0, $width, 76, $primary);
            imagerectangle($img, 12, 12, $width - 13, $height - 13, $border);

            imagestring($img, 5, 28, 20, 'KWITANSI / BUKTI PEMBAYARAN RESMI', $white);
            imagestring($img, 3, 28, 46, 'DISPERSIP KOTA BANJARMASIN - LAMPIRAN SPJ', $white);

            imagefilledrectangle($img, 28, 94, $width - 28, 340, $lightBg);
            imagerectangle($img, 28, 94, $width - 28, 340, $border);

            $nominalText = 'Rp ' . number_format((float) $jumlah, 0, ',', '.');
            $subRingkas = substr($subKegiatan, 0, 62) . (strlen($subKegiatan) > 62 ? '...' : '');

            imagestring($img, 4, 45, 114, 'Nomor SPJ     : ' . $nomorSpj, $dark);
            imagestring($img, 4, 45, 146, 'Tanggal       : ' . $tanggal, $dark);
            imagestring($img, 4, 45, 178, 'Unit / Bidang : ' . $bidang, $dark);
            imagestring($img, 4, 45, 210, 'Penyedia/Toko : ' . $vendor, $dark);
            imagestring($img, 4, 45, 242, 'Sub Kegiatan  : ' . $subRingkas, $muted);
            imagestring($img, 5, 45, 286, 'TOTAL BAYAR   : ' . $nominalText, $primary);

            // Stempel LUNAS
            imagerectangle($img, 540, 358, 710, 412, $green);
            imagerectangle($img, 543, 361, 707, 409, $green);
            imagestring($img, 5, 588, 377, 'LUNAS', $green);

            imagestring($img, 3, 28, 370, 'Dokumen bukti transaksi dummy untuk keperluan demo aplikasi.', $muted);
            imagestring($img, 3, 28, 392, 'Diverifikasi secara digital melalui Sistem Informasi SPJ DISPERSIP.', $muted);

            ob_start();
            imagepng($img);
            $pngData = ob_get_clean();
            imagedestroy($img);

            if ($pngData !== false) {
                Storage::disk('public')->put($path, $pngData);
            }
        }

        return $path;
    }

    /**
     * Buat file PDF valid sederhana untuk demo lampiran PDF
     */
    protected function buildSimplePdf(
        string $nomorSpj,
        string $bidang,
        string $vendor,
        int|float $jumlah,
        string $tanggal,
        string $subKegiatan
    ): string {
        $escape = static fn(string $text): string => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $nominal = 'Rp ' . number_format((float) $jumlah, 0, ',', '.');
        $subLine = substr($subKegiatan, 0, 70) . (strlen($subKegiatan) > 70 ? '...' : '');

        $lines = [
            'BT',
            '/F1 14 Tf 50 760 Td (' . $escape('LAMPIRAN BUKTI PEMBAYARAN SPJ (PDF)') . ') Tj',
            '/F1 10 Tf 0 -22 Td (' . $escape('Dinas Perpustakaan dan Kearsipan Kota Banjarmasin') . ') Tj',
            '0 -28 Td (' . $escape('Nomor SPJ     : ' . $nomorSpj) . ') Tj',
            '0 -18 Td (' . $escape('Tanggal       : ' . $tanggal) . ') Tj',
            '0 -18 Td (' . $escape('Bidang        : ' . $bidang) . ') Tj',
            '0 -18 Td (' . $escape('Penyedia/Toko : ' . $vendor) . ') Tj',
            '0 -18 Td (' . $escape('Sub Kegiatan  : ' . $subLine) . ') Tj',
            '/F1 12 Tf 0 -26 Td (' . $escape('Total Pembayaran : ' . $nominal . ' (LUNAS)') . ') Tj',
            '/F1 9 Tf 0 -30 Td (' . $escape('Catatan: Dokumen ini adalah lampiran dummy untuk keperluan demonstrasi sistem.') . ') Tj',
            'ET',
        ];
        $stream = implode("\n", $lines);

        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n";
        $objects[] = "4 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream\nendobj\n";
        $objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    /**
     * Daftar lengkap skenario dummy SPJ per bidang (14 data per bidang = 56 data)
     */
    protected function getDummyDatasets(): array
    {
        return [
            User::ROLE_SEKRETARIAT => [
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 1,
                    'draft_age_hours' => 5,
                    'with_bukti' => false,
                    'sub_kegiatan' => 'Penyediaan Bahan Logistik Kantor',
                    'jumlah_uang' => 2450000,
                    'vendor' => 'Toko Sinar Baru Banjarmasin',
                    'uraian' => 'Pembelian kertas HVS A4/F4 40 rim, tinta printer Epson, map arsip, dan alat tulis kantor rutin bulan Desember untuk seluruh staf Sekretariat.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 2,
                    'draft_age_hours' => 30,
                    'with_bukti' => true,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyediaan Peralatan Rumah Tangga',
                    'jumlah_uang' => 1850000,
                    'vendor' => 'UD. Berkah Jaya Banjarmasin',
                    'uraian' => 'Pengadaan perlengkapan kebersihan gedung kantor, tisu, cairan disinfektan, serta isi ulang galon air minum ruang pelayanan dan rapat.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 4,
                    'draft_age_hours' => 108, // Tampil warning badge "Hapus dlm 2 hari"
                    'with_bukti' => true,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Penyediaan Komponen Instalasi Listrik/Penerangan Bangunan Kantor',
                    'jumlah_uang' => 1320000,
                    'vendor' => 'Toko Listrik Cahaya Banua',
                    'uraian' => 'Penggantian lampu LED panel ruang sekretariat, stop kontak, dan kabel roll untuk mendukung kegiatan administrasi akhir tahun.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 1,
                    'sent_hours_ago' => 2, // Terhitung pengajuan hari ini
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyelenggaraan Rapat Koordinasi dan Konsultasi SKPD',
                    'jumlah_uang' => 4250000,
                    'vendor' => 'Catering Banua Lestari',
                    'uraian' => 'Belanja konsumsi snack dan makan siang rapat koordinasi evaluasi kinerja SKPD akhir tahun untuk 65 peserta lintas bidang.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 3,
                    'sent_hours_ago' => 28,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Penyediaan Jasa Komunikasi, Sumber Daya Air dan Listrik',
                    'jumlah_uang' => 6850000,
                    'vendor' => 'PT PLN & PDAM Bandarmasih',
                    'uraian' => 'Pembayaran tagihan listrik gedung utama perpustakaan, air bersih PDAM, dan layanan internet fiber optik periode bulan berjalan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 5,
                    'sent_hours_ago' => 52,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyediaan Jasa Pemeliharaan, Biaya Pemeliharaan, Pajak dan Perizinan Kendaraan Dinas Operasional atau Lapangan',
                    'jumlah_uang' => 3600000,
                    'vendor' => 'Bengkel Resmi Astra Banjarmasin',
                    'uraian' => 'Servis berkala, ganti oli mesin, penggantian kampas rem, dan perpanjangan STNK 2 unit mobil perpustakaan keliling.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 6,
                    'sent_hours_ago' => 96,
                    'verif_hours_ago' => 36,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Fasilitasi Kunjungan Tamu',
                    'jumlah_uang' => 2750000,
                    'vendor' => 'RM Soto Banjar & Snack',
                    'uraian' => 'Jamuan makan siang dan cenderamata daerah untuk rombongan studi tiru Dinas Perpustakaan Kabupaten Tabalong.',
                    'catatan_verifikator' => 'Nota pembelian belum mencantumkan stempel toko dan mohon lampirkan daftar hadir tamu kunjungan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 8,
                    'sent_hours_ago' => 120,
                    'verif_hours_ago' => 48,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyediaan Barang Cetakan dan Penggandaan',
                    'jumlah_uang' => 3150000,
                    'vendor' => 'Percetakan Grafika Banua',
                    'uraian' => 'Cetak spanduk kegiatan, map kop dinas DISPERSIP 500 lembar, serta penggandaan dokumen laporan tahunan.',
                    'catatan_verifikator' => 'Nominal pada kwitansi tertera Rp 3.050.000 sedangkan pengajuan Rp 3.150.000. Harap sesuaikan angka atau unggah ulang bukti.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 9,
                    'sent_hours_ago' => 140,
                    'verif_hours_ago' => 20,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Koordinasi dan Penyusunan Laporan Keuangan Akhir Tahun SKPD',
                    'jumlah_uang' => 5400000,
                    'vendor' => 'Hotel TreePark Banjarmasin',
                    'uraian' => 'Biaya paket ruang rapat dan konsumsi tim penyusun laporan keuangan akhir tahun serta rekonsiliasi aset SKPD.',
                    'catatan_verifikator' => 'Berkas administrasi dan bukti pembayaran telah sesuai.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 11,
                    'sent_hours_ago' => 168,
                    'verif_hours_ago' => 30,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Foto nota kurang jelas dan tanggal transaksi terpotong.',
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pemeliharaan Peralatan dan Mesin Lainnya',
                    'jumlah_uang' => 4950000,
                    'vendor' => 'CV. Teknologi Banua Sejahtera',
                    'uraian' => 'Perawatan rutin 8 unit AC ruang baca umum dan servis 3 unit mesin fotokopi/printer multifungsi kantor.',
                    'catatan_verifikator' => 'Perbaikan lampiran telah diverifikasi dan dinyatakan valid.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 14,
                    'sent_hours_ago' => 190,
                    'verif_hours_ago' => 40,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyusunan Dokumen Perencanaan Perangkat Daerah',
                    'jumlah_uang' => 3900000,
                    'vendor' => 'Percetakan & ATK Kayutangi',
                    'uraian' => 'Penyusunan, penjilidan, dan penggandaan dokumen RKA dan Renja DISPERSIP Kota Banjarmasin.',
                    'catatan_verifikator' => 'Dokumen lengkap, diteruskan ke Bendahara.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 16,
                    'sent_hours_ago' => 240,
                    'verif_hours_ago' => 96,
                    'final_hours_ago' => 4,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyediaan Jasa Pelayanan Umum Kantor',
                    'jumlah_uang' => 9600000,
                    'vendor' => 'PT. Garda Bersih Kalimantan',
                    'uraian' => 'Pembayaran jasa tenaga kebersihan dan keamanan lingkungan gedung kantor DISPERSIP periode bulan sebelumnya.',
                    'catatan_verifikator' => 'Invoice dan berita acara serah terima pekerjaan lengkap.',
                    'catatan_bendahara' => 'Dana telah ditransfer ke rekening penyedia jasa dan SPJ dinyatakan selesai.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 19,
                    'sent_hours_ago' => 300,
                    'verif_hours_ago' => 120,
                    'final_hours_ago' => 18,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Mohon tambahkan bukti foto kegiatan sebelum dan sesudah perbaikan.',
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pemeliharaan/Rehabilitasi Gedung Kantor dan Bangunan Lainnya',
                    'jumlah_uang' => 12500000,
                    'vendor' => 'CV. Karya Konstruksi Banua',
                    'uraian' => 'Perbaikan atap bocor area lobi utama dan pengecatan ulang dinding ruang layanan anggota perpustakaan.',
                    'catatan_verifikator' => 'Dokumentasi perbaikan dan kwitansi bermeterai sudah lengkap.',
                    'catatan_bendahara' => 'Pencairan selesai dan bukti transfer telah diarsipkan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 22,
                    'sent_hours_ago' => 360,
                    'verif_hours_ago' => 140,
                    'final_hours_ago' => 32,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Koordinasi dan Penyusunan Laporan Capaian Kinerja dan Ikhtisar Realisasi Kinerja SKPD',
                    'jumlah_uang' => 3400000,
                    'vendor' => 'RM & Catering Martapura',
                    'uraian' => 'Rapat penyusunan LKjIP dan evaluasi capaian indikator kinerja utama triwulan IV Sekretariat.',
                    'catatan_verifikator' => 'Lengkap dan sesuai pagu.',
                    'catatan_bendahara' => 'SPJ selesai diproses dan dana telah dicairkan.',
                ],
            ],

            User::ROLE_BINWAS => [
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 1,
                    'draft_age_hours' => 8,
                    'with_bukti' => false,
                    'sub_kegiatan' => 'Pengawasan Arsip Dinamis Kewenangan Kabupaten/Kota',
                    'jumlah_uang' => 3800000,
                    'vendor' => 'Tim Audit Kearsipan Internal',
                    'uraian' => 'Biaya perjalanan dinas dalam kota tim pengawasan kearsipan ke 10 SKPD lingkup Pemerintah Kota Banjarmasin.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 3,
                    'draft_age_hours' => 44,
                    'with_bukti' => true,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pembinaan Perpustakaan pada Satuan Pendidikan Dasar di Seluruh Wilayah Kabupaten/Kota sesuai dengan Standar Nasional Perpustakaan',
                    'jumlah_uang' => 4600000,
                    'vendor' => 'Percetakan & Catering Sabilal',
                    'uraian' => 'Penggandaan modul instrumen akreditasi perpustakaan sekolah dasar dan konsumsi kegiatan pendampingan teknis.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 5,
                    'draft_age_hours' => 122, // Warning badge "Hapus dlm 1 hari"
                    'with_bukti' => true,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pemberdayaan Kapasitas Unit Kearsipan dan Lembaga Kearsipan Daerah Kabupaten/Kota',
                    'jumlah_uang' => 2950000,
                    'vendor' => 'Toko Buku & ATK Banjarmasin',
                    'uraian' => 'Pengadaan kit peserta bimbingan teknis pengelolaan arsip dinamis bagi pengelola arsip kelurahan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 1,
                    'sent_hours_ago' => 3, // Hari ini
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pembinaan Perpustakaan pada Satuan Pendidikan Dasar di Seluruh Wilayah Kabupaten/Kota sesuai dengan Standar Nasional Perpustakaan',
                    'jumlah_uang' => 7200000,
                    'vendor' => 'Aula DISPERSIP & Catering Harum',
                    'uraian' => 'Penyelenggaraan Workshop Akreditasi Perpustakaan SD/MI dan SMP/MTs se-Kota Banjarmasin diikuti 50 pengelola perpustakaan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 4,
                    'sent_hours_ago' => 36,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pengawasan Arsip Dinamis Kewenangan Kabupaten/Kota',
                    'jumlah_uang' => 5100000,
                    'vendor' => 'CV. Solusi Cetak Banjar',
                    'uraian' => 'Pencetakan formulir instrumen audit kearsipan (ASKI), banner kegiatan pengawasan, dan laporan hasil pengawasan tahunan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 6,
                    'sent_hours_ago' => 60,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pendidikan dan Pelatihan Pegawai Berdasarkan Tugas dan Fungsi',
                    'jumlah_uang' => 6400000,
                    'vendor' => 'LPK Kompetensi Nusantara',
                    'uraian' => 'Pengiriman 4 staf bidang BINWAS mengikuti pelatihan teknis fungsional arsiparis dan pustakawan tingkat daerah.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 7,
                    'sent_hours_ago' => 104,
                    'verif_hours_ago' => 26,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pemberdayaan Kapasitas Unit Kearsipan dan Lembaga Kearsipan Daerah Kabupaten/Kota',
                    'jumlah_uang' => 4300000,
                    'vendor' => 'Catering Amanah Banjarmasin',
                    'uraian' => 'Konsumsi rapat koordinasi pembinaan unit kearsipan perangkat daerah di lingkungan Pemerintah Kota Banjarmasin.',
                    'catatan_verifikator' => 'Surat tugas narasumber belum dilampirkan pada berkas PDF dan kwitansi belum bermeterai Rp 10.000.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 9,
                    'sent_hours_ago' => 132,
                    'verif_hours_ago' => 42,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Sosialisasi Budaya Baca dan Literasi pada Satuan Pendidikan Dasar dan Masyarakat',
                    'jumlah_uang' => 3500000,
                    'vendor' => 'Toko Alat Peraga Edukasi',
                    'uraian' => 'Pengadaan media sosialisasi literasi dan pembinaan pojok baca di 5 sekolah dasar percontohan.',
                    'catatan_verifikator' => 'Mohon perjelas rincian harga satuan tiap item pada nota toko.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 10,
                    'sent_hours_ago' => 156,
                    'verif_hours_ago' => 16,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pengawasan Arsip Dinamis Kewenangan Kabupaten/Kota',
                    'jumlah_uang' => 8450000,
                    'vendor' => 'Hotel Rattan Inn Banjarmasin',
                    'uraian' => 'Rapat evaluasi dan ekspose hasil pengawasan kearsipan eksternal bersama seluruh pimpinan unit kearsipan SKPD.',
                    'catatan_verifikator' => 'SPPD, daftar hadir, dan tagihan hotel telah sesuai.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 12,
                    'sent_hours_ago' => 180,
                    'verif_hours_ago' => 28,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Tanda tangan pejabat pelaksana teknis kegiatan belum lengkap.',
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pembinaan Perpustakaan pada Satuan Pendidikan Dasar di Seluruh Wilayah Kabupaten/Kota sesuai dengan Standar Nasional Perpustakaan',
                    'jumlah_uang' => 5750000,
                    'vendor' => 'CV. Pustaka Banua',
                    'uraian' => 'Pengadaan buku pedoman pengelolaan perpustakaan sekolah dan klasifikasi DDC untuk 25 sekolah binaan.',
                    'catatan_verifikator' => 'Revisi sudah dipenuhi dan disetujui untuk pencairan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 15,
                    'sent_hours_ago' => 210,
                    'verif_hours_ago' => 44,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Peningkatan Sarana dan Prasarana Disiplin Pegawai',
                    'jumlah_uang' => 2850000,
                    'vendor' => 'Toko Perlengkapan Kantor Jaya',
                    'uraian' => 'Pengadaan papan informasi pengawasan, kartu identitas tim pengawas lapangan, dan rompi kerja tim BINWAS.',
                    'catatan_verifikator' => 'Dokumen valid dan siap diteruskan ke Bendahara.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 17,
                    'sent_hours_ago' => 250,
                    'verif_hours_ago' => 88,
                    'final_hours_ago' => 6,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pembinaan Perpustakaan pada Satuan Pendidikan Dasar di Seluruh Wilayah Kabupaten/Kota sesuai dengan Standar Nasional Perpustakaan',
                    'jumlah_uang' => 9200000,
                    'vendor' => 'Catering & Event Banua',
                    'uraian' => 'Bimbingan teknis peningkatan standar layanan perpustakaan SMP tingkat Kota Banjarmasin selama 2 hari.',
                    'catatan_verifikator' => 'Berkas administrasi lengkap dan disetujui.',
                    'catatan_bendahara' => 'Dana kegiatan telah dicairkan sesuai pengajuan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 20,
                    'sent_hours_ago' => 310,
                    'verif_hours_ago' => 110,
                    'final_hours_ago' => 22,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pengawasan Arsip Dinamis Kewenangan Kabupaten/Kota',
                    'jumlah_uang' => 6750000,
                    'vendor' => 'Tim Penilai Kearsipan Daerah',
                    'uraian' => 'Honorarium narasumber dan tim juri penilaian unit kearsipan terbaik tingkat Kota Banjarmasin.',
                    'catatan_verifikator' => 'Daftar penerima honor dan bukti potong pajak sudah lengkap.',
                    'catatan_bendahara' => 'Transfer honorarium selesai dan SPJ dinyatakan lunas.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 24,
                    'sent_hours_ago' => 380,
                    'verif_hours_ago' => 150,
                    'final_hours_ago' => 38,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Nomor rekening penerima pada lampiran belum terbaca jelas.',
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pemberdayaan Kapasitas Unit Kearsipan dan Lembaga Kearsipan Daerah Kabupaten/Kota',
                    'jumlah_uang' => 4800000,
                    'vendor' => 'Hotel Victoria Banjarmasin',
                    'uraian' => 'Sosialisasi aplikasi SRIKANDI bagi operator surat-menyurat dan arsiparis kecamatan se-Kota Banjarmasin.',
                    'catatan_verifikator' => 'Seluruh dokumen revisi sudah valid.',
                    'catatan_bendahara' => 'Selesai dicairkan dan diarsipkan oleh Bendahara.',
                ],
            ],

            User::ROLE_PENGELOLAAN_KEARSIPAN => [
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 1,
                    'draft_age_hours' => 6,
                    'with_bukti' => false,
                    'sub_kegiatan' => 'Pemeliharaan dan Penyusutan Arsip Dinamis',
                    'jumlah_uang' => 4200000,
                    'vendor' => 'CV. Arsip Nusantara',
                    'uraian' => 'Pembelian boks arsip bebas asam (acid-free) 200 buah, folder arsip, dan label klasifikasi untuk Depo Arsip.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 2,
                    'draft_age_hours' => 36,
                    'with_bukti' => true,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Akuisisi, Pengolahan, Preservasi, dan Akses Arsip Statis',
                    'jumlah_uang' => 3350000,
                    'vendor' => 'Toko Kimia & Lab Kalimantan',
                    'uraian' => 'Pengadaan bahan fumigasi ringan, silica gel, dan kertas pelapis bebas asam untuk preservasi arsip foto sejarah kota.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 4,
                    'draft_age_hours' => 100,
                    'with_bukti' => true,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Penyediaan Informasi, Akses dan Layanan Kearsipan Tingkat Daerah Kabupaten/Kota Melalui JIKN',
                    'jumlah_uang' => 2600000,
                    'vendor' => 'CV. Digital Media Banua',
                    'uraian' => 'Biaya pemeliharaan perangkat pemindai dokumen (scanner A3) untuk unggah metadata arsip ke jaringan JIKN.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 1,
                    'sent_hours_ago' => 4, // Hari ini
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pemeliharaan dan Penyusutan Arsip Dinamis',
                    'jumlah_uang' => 8700000,
                    'vendor' => 'PT. Mitra Pemusnahan Arsip',
                    'uraian' => 'Kegiatan pemusnahan arsip yang telah habis masa retensinya dengan metode pencacahan kertas beserta berita acara resmi.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 3,
                    'sent_hours_ago' => 32,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Peningkatan Peran Serta Masyarakat dalam Penyimpanan, Perawatan, Pelestarian, dan Pendaftaran Naskah Kuno',
                    'jumlah_uang' => 5600000,
                    'vendor' => 'Komunitas Pelestari Naskah Banjar',
                    'uraian' => 'Sosialisasi dan pendataan naskah kuno milik masyarakat serta pemilik koleksi manuskrip di kawasan Kuin dan Kampung Melayu.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 5,
                    'sent_hours_ago' => 58,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Akuisisi, Pengolahan, Preservasi, dan Akses Arsip Statis',
                    'jumlah_uang' => 7400000,
                    'vendor' => 'CV. Borneo Digitalisasi',
                    'uraian' => 'Jasa alih media (digitalisasi) 2.500 lembar arsip statis peta tata kota lama dan dokumen bersejarah Banjarmasin.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 6,
                    'sent_hours_ago' => 98,
                    'verif_hours_ago' => 24,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyediaan Informasi, Akses dan Layanan Kearsipan Tingkat Daerah Kabupaten/Kota Melalui JIKN',
                    'jumlah_uang' => 4100000,
                    'vendor' => 'Toko Komputer & Aksesoris A. Yani',
                    'uraian' => 'Pengadaan 2 unit harddisk eksternal 4TB untuk backup arsip digital JIKN dan kabel LAN ruang server kearsipan.',
                    'catatan_verifikator' => 'Faktur pajak pembelian barang di atas 2 juta belum dilampirkan. Mohon lengkapi faktur dan unggah ulang.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 8,
                    'sent_hours_ago' => 128,
                    'verif_hours_ago' => 40,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pengadaan Mebel',
                    'jumlah_uang' => 6300000,
                    'vendor' => 'UD. Baja Mebel Banjarmasin',
                    'uraian' => 'Pengadaan 3 unit rak besi arsip statis tahan karat untuk penataan depo arsip lantai 2.',
                    'catatan_verifikator' => 'Berita acara serah terima barang belum ditandatangani oleh pengurus barang.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 10,
                    'sent_hours_ago' => 160,
                    'verif_hours_ago' => 18,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pemeliharaan dan Penyusutan Arsip Dinamis',
                    'jumlah_uang' => 5900000,
                    'vendor' => 'CV. Karya Arsip Mandiri',
                    'uraian' => 'Penataan dan pendeskripsian 1.200 berkas arsip inaktif eks SKPD tergabung untuk penyusunan daftar arsip.',
                    'catatan_verifikator' => 'Daftar arsip dan dokumen tagihan sudah diverifikasi.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 12,
                    'sent_hours_ago' => 184,
                    'verif_hours_ago' => 32,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Lampiran rincian volume pekerjaan belum sesuai kontrak.',
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Akuisisi, Pengolahan, Preservasi, dan Akses Arsip Statis',
                    'jumlah_uang' => 11200000,
                    'vendor' => 'CV. Restorasi Dokumen Indonesia',
                    'uraian' => 'Restorasi dan laminasi arsip kertas rapuh serta penjilidan ulang arsip surat keputusan tahun 1980-1995.',
                    'catatan_verifikator' => 'Perbaikan dokumen telah lengkap dan disetujui.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 14,
                    'sent_hours_ago' => 205,
                    'verif_hours_ago' => 45,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Peningkatan Peran Serta Masyarakat dalam Penyimpanan, Perawatan, Pelestarian, dan Pendaftaran Naskah Kuno',
                    'jumlah_uang' => 4750000,
                    'vendor' => 'Catering Lestari Banjar',
                    'uraian' => 'Pameran mini arsip dan naskah kuno daerah dalam rangka hari jadi Kota Banjarmasin.',
                    'catatan_verifikator' => 'Dokumen valid dan diteruskan ke Bendahara.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 17,
                    'sent_hours_ago' => 260,
                    'verif_hours_ago' => 92,
                    'final_hours_ago' => 8,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Akuisisi, Pengolahan, Preservasi, dan Akses Arsip Statis',
                    'jumlah_uang' => 10500000,
                    'vendor' => 'CV. Media Pameran Banua',
                    'uraian' => 'Pengadaan vitrin kaca display arsip sejarah dan pencetakan panel informasi pameran arsip statis.',
                    'catatan_verifikator' => 'Semua bukti transaksi dan dokumentasi terverifikasi.',
                    'catatan_bendahara' => 'Dana pencairan SPJ telah ditransfer ke penyedia.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 21,
                    'sent_hours_ago' => 330,
                    'verif_hours_ago' => 118,
                    'final_hours_ago' => 26,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pemeliharaan dan Penyusutan Arsip Dinamis',
                    'jumlah_uang' => 6250000,
                    'vendor' => 'PT. Pest Control Amanah',
                    'uraian' => 'Layanan pengendalian hama (anti rayap dan fumigasi berkala) pada seluruh ruang penyimpanan depo arsip.',
                    'catatan_verifikator' => 'Sertifikat pelaksanaan pekerjaan dan faktur lengkap.',
                    'catatan_bendahara' => 'SPJ selesai diproses oleh Bendahara.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 25,
                    'sent_hours_ago' => 400,
                    'verif_hours_ago' => 160,
                    'final_hours_ago' => 40,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Kwitansi asli belum di-scan secara penuh.',
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Penyediaan Informasi, Akses dan Layanan Kearsipan Tingkat Daerah Kabupaten/Kota Melalui JIKN',
                    'jumlah_uang' => 3750000,
                    'vendor' => 'CV. Inforindo Banua',
                    'uraian' => 'Pembaruan modul katalog online arsip daerah dan pelatihan input metadata JIKN untuk staf kearsipan.',
                    'catatan_verifikator' => 'Sudah lengkap setelah revisi.',
                    'catatan_bendahara' => 'Pencairan selesai dilaksanakan.',
                ],
            ],

            User::ROLE_PPKM => [
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 1,
                    'draft_age_hours' => 3,
                    'with_bukti' => false,
                    'sub_kegiatan' => 'Pemanfaatan Koleksi Perpustakaan (Cetak/Digital) oleh Masyarakat',
                    'jumlah_uang' => 3600000,
                    'vendor' => 'CV. Gramedia Mitra Banjarmasin',
                    'uraian' => 'Pengadaan koleksi buku fiksi anak, literatur populer, dan referensi keterampilan usaha untuk layanan sirkulasi perpustakaan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 2,
                    'draft_age_hours' => 40,
                    'with_bukti' => true,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pengembangan Literasi Berbasis Inklusi Sosial',
                    'jumlah_uang' => 2900000,
                    'vendor' => 'Toko Bahan Kerajinan Sasirangan',
                    'uraian' => 'Pembelian bahan praktik pelatihan membatik sasirangan dan kerajinan tangan bagi peserta program Transformasi Perpustakaan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DRAFT,
                    'days_ago' => 5,
                    'draft_age_hours' => 116, // Warning badge "Hapus dlm 2 hari"
                    'with_bukti' => true,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Sosialisasi Budaya Baca dan Literasi pada Satuan Pendidikan Dasar dan Masyarakat',
                    'jumlah_uang' => 2250000,
                    'vendor' => 'SPBU & Operasional Perpusling',
                    'uraian' => 'Biaya bahan bakar dan konsumsi tim layanan Perpustakaan Keliling (Perpusling) di Taman Kamboja dan siring Sungai Martapura.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 1,
                    'sent_hours_ago' => 1, // Hari ini
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pemberian Penghargaan Gerakan Budaya Gemar Membaca',
                    'jumlah_uang' => 9800000,
                    'vendor' => 'CV. Trophy & Event Banjarmasin',
                    'uraian' => 'Pengadaan piala, piagam penghargaan, dan hadiah pembinaan bagi pemenang Lomba Bercerita dan Duta Baca Kota Banjarmasin.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 3,
                    'sent_hours_ago' => 30,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pengembangan Perpustakaan di Tingkat Daerah Kabupaten/Kota',
                    'jumlah_uang' => 11500000,
                    'vendor' => 'PT. Penerbit Erlangga',
                    'uraian' => 'Pengadaan 320 eksemplar buku pengayaan koleksi layanan perpustakaan umum daerah dan pojok baca digital.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR,
                    'days_ago' => 5,
                    'sent_hours_ago' => 54,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pengembangan Literasi Berbasis Inklusi Sosial',
                    'jumlah_uang' => 5450000,
                    'vendor' => 'Catering Mama Rizky',
                    'uraian' => 'Konsumsi dan honorarium instruktur kegiatan kelas literasi digital serta pelatihan pemasaran UMKM bagi anggota perpustakaan.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 6,
                    'sent_hours_ago' => 100,
                    'verif_hours_ago' => 22,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Seleksi dan Pengadaan Koleksi Budaya Etnis Nusantara',
                    'jumlah_uang' => 6200000,
                    'vendor' => 'Toko Buku Budaya Banua',
                    'uraian' => 'Pembelian buku-buku sejarah kesultanan Banjar, sastra lisan daerah, dan ensiklopedia budaya Kalimantan Selatan.',
                    'catatan_verifikator' => 'Daftar judul buku dan ISBN pada lampiran faktur belum sesuai dengan jumlah eksemplar di kwitansi.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_REVISI_VERIFIKATOR,
                    'days_ago' => 8,
                    'sent_hours_ago' => 126,
                    'verif_hours_ago' => 38,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Sosialisasi Budaya Baca dan Literasi pada Satuan Pendidikan Dasar dan Masyarakat',
                    'jumlah_uang' => 4400000,
                    'vendor' => 'Percetakan Bintang Borneo',
                    'uraian' => 'Cetak brosur keanggotaan perpustakaan gratis, kartu anggota baru 2.000 pcs, dan poster kampanye gemar membaca.',
                    'catatan_verifikator' => 'Mohon unggah ulang nota yang sudah dibubuhi materai dan tanda tangan penyedia.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 10,
                    'sent_hours_ago' => 154,
                    'verif_hours_ago' => 14,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pemanfaatan Koleksi Perpustakaan (Cetak/Digital) oleh Masyarakat',
                    'jumlah_uang' => 7800000,
                    'vendor' => 'PT. Kubuku Indonesia',
                    'uraian' => 'Perpanjangan lisensi akses e-book dan koleksi perpustakaan digital iBanjarmasin untuk layanan baca daring masyarakat.',
                    'catatan_verifikator' => 'Invoice langganan tahunan dan bukti aktivasi valid.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 12,
                    'sent_hours_ago' => 182,
                    'verif_hours_ago' => 26,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Lampirkan daftar penerima hadiah dan dokumentasi penyerahan.',
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pemberian Penghargaan Gerakan Budaya Gemar Membaca',
                    'jumlah_uang' => 8900000,
                    'vendor' => 'Event Organizer Banua Kreatif',
                    'uraian' => 'Penyelenggaraan Festival Literasi Kota Banjarmasin dan penyerahan penghargaan pemustaka teraktif tahun 2026.',
                    'catatan_verifikator' => 'Kelengkapan revisi sudah diterima dan disetujui.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA,
                    'days_ago' => 14,
                    'sent_hours_ago' => 200,
                    'verif_hours_ago' => 42,
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Pengadaan Peralatan dan Mesin Lainnya',
                    'jumlah_uang' => 12400000,
                    'vendor' => 'CV. Teknologi Informatika Banjar',
                    'uraian' => 'Pengadaan 2 unit komputer kiosk OPAC untuk pencarian katalog buku mandiri pengunjung di ruang baca lantai 1.',
                    'catatan_verifikator' => 'Faktur pembelian, BAST, dan garansi unit lengkap.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 18,
                    'sent_hours_ago' => 270,
                    'verif_hours_ago' => 94,
                    'final_hours_ago' => 10,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pengembangan Perpustakaan di Tingkat Daerah Kabupaten/Kota',
                    'jumlah_uang' => 13600000,
                    'vendor' => 'CV. Pustaka Raya Kalimantan',
                    'uraian' => 'Pengadaan koleksi buku baru, barcode buku, dan perlengkapan pengolahan bahan pustaka untuk 5 sudut baca masyarakat.',
                    'catatan_verifikator' => 'Seluruh dokumen pengadaan telah sesuai standar.',
                    'catatan_bendahara' => 'Dana pencairan sudah ditransfer ke penyedia barang.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 21,
                    'sent_hours_ago' => 340,
                    'verif_hours_ago' => 124,
                    'final_hours_ago' => 24,
                    'bukti_format' => 'png',
                    'sub_kegiatan' => 'Pengembangan Literasi Berbasis Inklusi Sosial',
                    'jumlah_uang' => 5250000,
                    'vendor' => 'Sanggar Kreatif Banjarmasin',
                    'uraian' => 'Kegiatan mendongeng interaktif dan kelas literasi kreatif bagi anak-anak usia sekolah dasar di akhir pekan.',
                    'catatan_verifikator' => 'Kwitansi dan daftar hadir peserta terverifikasi.',
                    'catatan_bendahara' => 'Pencairan selesai dan SPJ ditutup.',
                ],
                [
                    'status' => PengajuanSpj::STATUS_SELESAI,
                    'days_ago' => 24,
                    'sent_hours_ago' => 390,
                    'verif_hours_ago' => 155,
                    'final_hours_ago' => 36,
                    'had_revision_cycle' => true,
                    'catatan_revisi_sebelumnya' => 'Mohon sesuaikan tanggal kwitansi dengan tanggal kegiatan.',
                    'bukti_format' => 'pdf',
                    'sub_kegiatan' => 'Seleksi dan Pengadaan Koleksi Budaya Etnis Nusantara',
                    'jumlah_uang' => 7100000,
                    'vendor' => 'Penerbit & Toko Buku LKiS',
                    'uraian' => 'Pengadaan koleksi naskah sejarah dan buku kebudayaan Nusantara untuk ruang koleksi deposit daerah.',
                    'catatan_verifikator' => 'Dokumen hasil revisi telah diverifikasi dan disetujui.',
                    'catatan_bendahara' => 'Dana telah dicairkan dan dinyatakan selesai.',
                ],
            ],
        ];
    }
}
