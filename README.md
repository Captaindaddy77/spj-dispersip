# Aplikasi Laporan SPJ — DISPERSIP Kota Banjarmasin

Aplikasi web untuk mengelola dan memantau pengajuan **Surat Pertanggungjawaban (SPJ)** di **Dinas Perpustakaan dan Kearsipan Kota Banjarmasin**.

Project ini dibuat menggunakan **Laravel 10**, **MySQL**, dan **Bootstrap 5** sebagai bagian dari portofolio magang/PKL mahasiswa UNISKA.

---

## 👥 Pengguna Aplikasi (Role)

Aplikasi ini memiliki 7 peran pengguna dengan tugas masing-masing:

1. **Administrator**  
   Mengelola akun pengguna dan pengaturan sistem. Tidak ada pendaftaran umum, semua akun dibuat oleh Admin.
2. **Verifikator**  
   Memeriksa kelengkapan berkas dan bukti SPJ yang diajukan oleh bidang.
3. **Bendahara**  
   Memeriksa nominal anggaran dan memproses pencairan dana hingga selesai.
4. **User Bidang (Pengaju SPJ)**:
   - **Sekretariat**
   - **BINWAS** *(Pembinaan dan Pengawasan)*
   - **Pengelolaan Kearsipan**
   - **PPKM** *(Pengembangan dan Pembudayaan Kearsipan)*  
   *Tugas*: Menginput nomor SPJ dinas secara manual, mengisi kegiatan, jumlah dana, dan mengunggah bukti pembayaran.

---

## 📌 Fitur yang Sudah Selesai Dibuat

1. **Setup Awal & Tampilan**
   - Menggunakan Laravel 10 dan Bootstrap 5 yang rapi dan responsif di HP maupun laptop.
   - Database MySQL `spj_dispersip` sudah terhubung.
2. **Sistem Login & Hak Akses**
   - Login menggunakan email dan password.
   - Halaman otomatis dibatasi sesuai role masing-masing pengguna.
   - Dashboard menampilkan sapaan nama dan role pengguna yang sedang login.
3. **Database Pengajuan SPJ**
   - **Nomor SPJ diinput manual** sesuai nomor resmi dari dinas (bukan nomor otomatis).
   - Sistem mencegah nomor SPJ kembar (harus unik).
   - Nominal uang disimpan rapi dalam format angka numerik untuk memudahkan hitungan anggaran.
   - Status alur SPJ: `DRAFT` ➔ `DIKIRIM KE VERIFIKATOR` ➔ `REVISI` ➔ `DIKIRIM KE BENDAHARA` ➔ `SELESAI`.

---

## 🔑 Akun untuk Uji Coba

Semua akun menggunakan password yang sama: **`password`**

| Role | Email | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@dispersip.test` | `password` |
| **Verifikator** | `verifikator@dispersip.test` | `password` |
| **Bendahara** | `bendahara@dispersip.test` | `password` |
| **Sekretariat** | `sekretariat@dispersip.test` | `password` |
| **BINWAS** | `binwas@dispersip.test` | `password` |
| **Pengelolaan Kearsipan** | `pengelolaan@dispersip.test` | `password` |
| **PPKM** | `ppkm@dispersip.test` | `password` |

---

## 💻 Cara Menjalankan Aplikasi di Komputer

1. Pastikan **Laragon** sudah menyala (Apache & MySQL aktif).
2. Buka folder project:
   ```bash
   cd D:\uniska\laragon\www\spj-dispersip
   ```
3. Jalankan perintah:
   ```bash
   php artisan serve
   ```
4. Buka browser di alamat:
   👉 **`http://127.0.0.1:8000`** atau **`http://spj-dispersip.test`**
