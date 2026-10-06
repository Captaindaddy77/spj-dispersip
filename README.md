# Sistem Informasi Laporan SPJ
### Dinas Perpustakaan dan Kearsipan Kota Banjarmasin

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-8%20Passed-success?style=for-the-badge)

Aplikasi berbasis web untuk tata kelola dan pelaporan Surat Pertanggungjawaban (SPJ) pada **Dinas Perpustakaan dan Kearsipan Kota Banjarmasin**. Dibangun menggunakan framework **Laravel 10** dengan pendekatan multi-role, session authentication terproteksi middleware, serta skema database relasional.

---

## 📌 Fitur Utama yang Telah Diimplementasikan

### 1. Sistem Multi-Role & Autentikasi
Aplikasi mendukung 7 role dengan wewenang terpisah:
- **Administrator**: Pengelola akun dan pengaturan sistem (tidak ada registrasi publik).
- **Verifikator**: Pemeriksa kelengkapan administrasi berkas SPJ.
- **Bendahara**: Pemeriksa anggaran dan finalisasi pencairan dana SPJ.
- **User Bidang** (Pelaksana kegiatan yang mengajukan SPJ):
  1. **Sekretariat**
  2. **BINWAS** *(Pembinaan dan Pengawasan)*
  3. **Pengelolaan Kearsipan**
  4. **PPKM** *(Pengembangan dan Pembudayaan Kearsipan)*

### 2. Skema & Manajemen Pengajuan SPJ
- **Input Manual Nomor SPJ**: Sesuai dengan nomor resmi dinas (tidak dibuat otomatis oleh generator).
- **Constraint Unik**: Memastikan tidak ada duplikasi nomor SPJ.
- **Penyimpanan Nilai Uang Murni Numerik**: Format angka (contoh: `1500000`, bukan format teks) untuk akurasi kalkulasi anggaran.
- **Alur Status SPJ**:
  - `DRAFT` (Status awal)
  - `DIKIRIM_KE_VERIFIKATOR`
  - `REVISI_VERIFIKATOR`
  - `DIKIRIM_KE_BENDAHARA`
  - `REVISI_BENDAHARA`
  - `SELESAI`
- **Relasi Eloquent**:
  - `User hasMany PengajuanSpj`
  - `PengajuanSpj belongsTo User`

### 3. Keamanan & Proteksi Rute
- Custom **RoleMiddleware** untuk membatasi akses halaman berdasarkan role pengguna.
- Session authentication lengkap dengan proteksi CSRF dan session regeneration.
- Password dienkripsi dengan standar hash (`Hash::make`).

---

## 🛠️ Tech Stack & Environment

- **Framework**: Laravel 10.x
- **Bahasa**: PHP 8.1+
- **Database**: MySQL 8.0
- **Frontend / UI**: Blade Template Engine, Bootstrap 5.3, Bootstrap Icons
- **Pengujian**: PHPUnit (Automated Feature Testing)
- **Environment Lokal**: Laragon / Composer / Git

---

## 🔑 Akun Uji Coba Default (Seeder)

Seluruh akun telah disiapkan melalui database seeder dengan password: `password`

| Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@dispersip.test` | `password` | Admin Utama |
| **Verifikator** | `verifikator@dispersip.test` | `password` | Pemeriksa Berkas |
| **Bendahara** | `bendahara@dispersip.test` | `password` | Pencairan Dana |
| **Sekretariat** | `sekretariat@dispersip.test` | `password` | User Bidang |
| **BINWAS** | `binwas@dispersip.test` | `password` | User Bidang |
| **Pengelolaan Kearsipan** | `pengelolaan@dispersip.test` | `password` | User Bidang |
| **PPKM** | `ppkm@dispersip.test` | `password` | User Bidang |

---

## 🚀 Panduan Instalasi Lokal

1. **Clone Repository**:
   ```bash
   git clone <URL_REPOSITORY_ANDA>
   cd spj-dispersip
   ```

2. **Instal Dependensi**:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**:
   Salin berkas `.env.example` ke `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spj_dispersip
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan Migration & Seeder**:
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Pengujian Otomatis**:
   ```bash
   php artisan test
   ```

6. **Jalankan Server**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000` atau via Laragon `http://spj-dispersip.test`.

---

## 👨‍💻 Pengembang
- **Nama**: Project Magang Mahasiswa UNISKA
- **Instansi**: Dinas Perpustakaan dan Kearsipan Kota Banjarmasin
