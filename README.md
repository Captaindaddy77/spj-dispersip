# Sistem Informasi Laporan SPJ
**Dinas Perpustakaan dan Kearsipan Kota Banjarmasin**

## 📖 Deskripsi Aplikasi
Sistem Informasi Laporan Surat Pertanggungjawaban (SPJ) adalah aplikasi berbasis web yang dirancang khusus untuk mendigitalisasi proses pengajuan, verifikasi, dan finalisasi laporan pengeluaran keuangan (SPJ) di lingkungan Dinas Perpustakaan dan Kearsipan Kota Banjarmasin.

## 🎯 Tujuan Aplikasi
Aplikasi ini bertujuan untuk:
1. Mempercepat dan menertibkan alur birokrasi pengajuan dana SPJ.
2. Meminimalisir kesalahan administrasi melalui sistem validasi dan *tracking* riwayat secara terpusat.
3. Menghindari hilangnya dokumen fisik (bukti pembayaran/nota) berkat fitur unggah dan penyimpanan digital.
4. Memberikan transparansi status pengajuan (Real-time tracking) dari Bidang ke Verifikator hingga Bendahara.

## 💻 Teknologi yang Digunakan
- **Framework:** Laravel 11 (PHP 8.2+)
- **Database:** MySQL 8
- **Frontend/UI:** Bootstrap 5, Bootstrap Icons, Blade Templating
- **Security:** Laravel Authentication, CSRF Protection, Password Hashing

## ⚙️ Requirement
- PHP >= 8.2
- Composer
- MySQL Server
- Web Server (Apache/Nginx) atau menggunakan `php artisan serve` (untuk environment development lokal)

## 🚀 Cara Instalasi
Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal (Development Environment):

1. **Clone repository ini**
   ```bash
   git clone <url-repository>
   cd spj-dispersip
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment**
   ```bash
   copy .env.example .env
   ```
   *(Catatan untuk pengguna Mac/Linux: gunakan `cp .env.example .env`)*

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   Buka file `.env`, lalu atur koneksi database Anda (contoh):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spj_dispersip_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *Pastikan Anda sudah membuat database kosong bernama `spj_dispersip_db` di MySQL Anda.*

6. **Jalankan Migrasi & Seeder**
   Perintah ini akan membuat struktur tabel beserta akun-akun default (Role & User testing).
   ```bash
   php artisan migrate --seed
   ```

7. **Tautkan Folder Storage**
   Agar gambar/bukti pembayaran yang diunggah dapat diakses publik:
   ```bash
   php artisan storage:link
   ```

8. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser pada alamat: `http://localhost:8000`

---

## 👥 Penjelasan Role (Hak Akses)
Aplikasi ini menggunakan 7 jenis peran (role) dengan hak akses yang terisolasi dan spesifik:

1. **Administrator** 
   Monitoring seluruh pergerakan pengajuan SPJ, namun bersifat hanya-baca (ReadOnly). Dapat melakukan CRUD (Create, Read, Update, Delete) pada data akun user.
2. **Verifikator** 
   Bertugas menerima pengajuan SPJ dari setiap bidang. Dapat memeriksa dokumen, menyetujui, atau mengembalikan (revisi) ke bidang terkait jika ada dokumen/bukti yang tidak valid.
3. **Bendahara** 
   Menerima SPJ yang telah diverifikasi (disetujui Verifikator). Bertugas memeriksa untuk tahapan pencairan (finalisasi). Bendahara bisa menyelesaikan pengajuan atau mengembalikannya jika masih ada masalah.
4. **Sekretariat** (User Bidang)
5. **BINWAS** (User Bidang)
6. **Pengelolaan Kearsipan** (User Bidang)
7. **PPKM** (User Bidang)

> **Catatan:** Role *Sekretariat, BINWAS, Pengelolaan Kearsipan,* dan *PPKM* berstatus sebagai **User Bidang**. Masing-masing hanya dapat membuat dan melihat pengajuan milik bidangnya sendiri (data terisolasi satu sama lain).

---

## 🔄 Workflow / Alur Pengajuan SPJ
Alur kerja utama dalam sistem ini adalah:

**1. USER BIDANG (Membuat DRAFT) ➔ 2. VERIFIKATOR (Pemeriksaan Administrasi) ➔ 3. BENDAHARA (Pencairan / Finalisasi)**

* **DRAFT:** User Bidang membuat pengajuan awal (bisa diedit dan dihapus).
* **DIKIRIM_KE_VERIFIKATOR:** User Bidang menekan tombol kirim (setelah mengunggah bukti). Data masuk antrean Verifikator. (User tidak dapat lagi mengedit).
* **DIKIRIM_KE_BENDAHARA:** Jika Verifikator menekan tombol `SETUJUI`, berkas bergeser ke antrean Bendahara.
* **SELESAI:** Jika Bendahara menekan tombol `SELESAIKAN`, pengajuan dinyatakan valid dan dana dicairkan.

### ⚠️ Penjelasan Revisi (Pengembalian)
Kapanpun terjadi kesalahan dokumen:
- **REVISI_VERIFIKATOR:** Verifikator menekan tombol `KEMBALIKAN UNTUK REVISI` dengan menyertakan *Catatan Verifikator*. User Bidang dapat mengedit kembali datanya. Setelah diperbaiki, User Bidang harus mengirim ulang ke Verifikator.
- **REVISI_BENDAHARA:** Bendahara menekan tombol `KEMBALIKAN UNTUK REVISI` dengan menyertakan *Catatan Bendahara*. User Bidang dapat mengedit datanya kembali. Setelah diperbaiki, statusnya otomatis akan menjadi `DIKIRIM_KE_VERIFIKATOR` terlebih dahulu agar diperiksa secara hierarki (tidak melangkahi Verifikator).

---

## 🔐 Akun Testing (Seeder Default)
Gunakan kredensial berikut untuk melakukan testing awal setelah menjalankan `migrate --seed`:

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@dispersip.test` | `password` |
| **Verifikator** | `verifikator@dispersip.test` | `password` |
| **Bendahara** | `bendahara@dispersip.test` | `password` |
| **Sekretariat** | `sekretariat@dispersip.test` | `password` |
| **BINWAS** | `binwas@dispersip.test` | `password` |
| **Pengelolaan Kearsipan** | `pengelolaan@dispersip.test` | `password` |
| **PPKM** | `ppkm@dispersip.test` | `password` |

*(Setiap password telah di-hash di dalam database untuk keamanan)*
