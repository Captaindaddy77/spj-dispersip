# PANDUAN PENGGUNAAN SISTEM INFORMASI PENGAJUAN SPJ
**Dinas Perpustakaan dan Kearsipan (DISPERSIP) Kota Banjarmasin**

---

## 1. PENDAHULUAN
Sistem Informasi Pengajuan SPJ DISPERSIP Kota Banjarmasin merupakan aplikasi berbasis web yang dirancang untuk mempermudah, mempercepat, serta menertibkan proses pengajuan, verifikasi, hingga pencairan Surat Pertanggungjawaban (SPJ) secara berjenjang antar unit kerja.

Aplikasi ini menghubungkan Bidang Pengaju, Verifikator, Bendahara Pengeluaran, dan Administrator dalam satu alur kerja terintegrasi dan akuntabel.

---

## 2. HAK AKSES DAN PERAN PENGGUNA (ROLES)

| No | Peran (Role) | Pengguna / Bagian | Wewenang Utama |
|:--:|:---|:---|:---|
| 1 | **Administrator** | Subbag Kepegawaian / IT Dinas | Manajemen data pengguna (User Management), monitoring seluruh berkas SPJ, pengelolaan arsip riwayat, dan pemeliharaan sistem. |
| 2 | **Bidang Pengaju** | Sekretariat, BINWAS, Pengelolaan Kearsipan, PPKM | Membuat draf pengajuan SPJ, mengunggah bukti/kuitansi, melacak status, dan memperbaiki berkas jika terdapat revisi. |
| 3 | **Verifikator** | Tim Pemeriksa / Verifikasi SPJ | Memeriksa kelengkapan administrasi SPJ, memberikan catatan revisi jika berkas belum lengkap, atau menyetujui dan meneruskan ke Bendahara. |
| 4 | **Bendahara** | Bendahara Pengeluaran | Menerima berkas SPJ yang telah diverifikasi, memeriksa bukti pencairan dana, dan menyelesaikan SPJ (*Selesai / Cair*). |

---

## 3. ALUR KERJA UTAMA (WORKFLOW SPJ)

1. **Pembuatan Pengajuan (Bidang)**:
   - Staf bidang membuat berkas pengajuan SPJ baru (nomor terbuat otomatis).
   - Pengajuan dapat disimpan sebagai **DRAFT** atau langsung dikirim.
2. **Pemeriksaan Administrasi (Verifikator)**:
   - Berkas masuk ke antrian verifikator dengan status **DIKIRIM KE VERIFIKATOR**.
   - Jika berkas belum lengkap: Verifikator mengisi catatan revisi ➔ status berubah menjadi **REVISI VERIFIKATOR** ➔ Bidang memperbaiki dan mengirim ulang.
   - Jika berkas lengkap: Verifikator menyetujui berkas ➔ status berubah menjadi **DIKIRIM KE BENDAHARA**.
3. **Pencairan & Finalisasi (Bendahara)**:
   - Bendahara menerima berkas yang sudah lolos verifikasi.
   - Setelah pencairan diproses, Bendahara menandai pengajuan sebagai **SELESAI**.
4. **Pengarsipan & Pembersihan Otomatis**:
   - Berkas berstatus selesai masuk ke menu Riwayat dan akan tersimpan selama masa retensi 3 hari sebelum dibersihkan otomatis oleh sistem.

---

## 4. PANDUAN PENGGUNAAN BERDASARKAN PERAN

### A. Panduan untuk Bidang Pengaju (Sekretariat / BINWAS / Kearsipan / PPKM)

#### 1. Masuk ke Sistem (Login)
1. Buka peramban (browser) dan akses alamat sistem.
2. Masukkan **Email** dan **Kata Sandi** sesuai akun bidang masing-masing.
3. Klik tombol **Masuk**.

#### 2. Membuat Pengajuan Baru
1. Masuk ke menu **Pengajuan SPJ** pada sidebar.
2. Klik tombol **Buat Pengajuan Baru**.
3. Sistem akan menghasilkan **Nomor SPJ Otomatis** (misal: `SPJ/SEKR/2026/0001`).
4. Lengkapi formulir:
   - **Tanggal Pengajuan**: Pilih tanggal pembuatan dokumen.
   - **Sub Kegiatan**: Pilih kegiatan anggaran yang sesuai.
   - **Jumlah Uang**: Masukkan nominal dana (sistem memformat otomatis tanda ribuan).
   - **Uraian Pengajuan**: Jelaskan rincian keperluan belanja/kegiatan.
   - **Bukti Pembayaran / Kuitansi**: Unggah berkas pendukung format JPG, PNG, atau PDF (maksimal 2 MB).
5. Pilih salah satu tombol:
   - **Simpan sebagai Draft**: Jika data masih ingin disimpan sementara dan belum siap diajukan.
   - **Kirim ke Verifikator**: Jika data dan berkas bukti sudah lengkap dan siap diperiksa.

#### 3. Mengelola Draft & Indikator Waktu
- Pengajuan berstatus **Draft** memiliki batas retensi sistem selama **7 hari**.
- Pada tabel pengajuan, terdapat indikator *countdown* (hitung mundur waktu) secara *real-time*.
- Jika batas waktu habis saat Anda sedang membuka formulir draf, sistem akan secara otomatis mengarahkan Anda kembali ke halaman daftar.

#### 4. Menindaklanjuti Pengajuan Status Revisi
1. Jika pengajuan berstatus **REVISI VERIFIKATOR**, buka detail pengajuan tersebut.
2. Baca **Catatan Perbaikan dari Verifikator** pada kotak peringatan berwarna merah.
3. Klik tombol **Edit Pengajuan**, perbaiki data atau ganti lampiran sesuai permintaan.
4. Klik tombol **Kirim Ulang ke Verifikator**.

---

### B. Panduan untuk Tim Verifikator

#### 1. Memeriksa Berkas Masuk
1. Masuk ke menu **Verifikasi SPJ**.
2. Tabel menampilkan berkas dengan status **DIKIRIM KE VERIFIKATOR**.
3. Klik tombol **Periksa** (ikon mata) pada salah satu berkas.
4. Periksa kelengkapan administrasi, nominal uang, dan berkas bukti fisik pada panel *Bukti Pembayaran*.

#### 2. Mengambil Keputusan Verifikasi
- **Jika Berkas Belum Sesuai / Tidak Lengkap**:
  1. Klik tombol **Minta Revisi**.
  2. Tuliskan rincian kekurangan secara jelas pada kolom catatan revisi (wajib diisi).
  3. Klik **Kirim Revisi**. Status berkas berubah menjadi **REVISI VERIFIKATOR** dan dikembalikan ke bidang pengaju.
- **Jika Berkas Lengkap & Benar**:
  1. Klik tombol **Setujui & Teruskan**.
  2. Konfirmasi tindakan. Status berkas berubah menjadi **DIKIRIM KE BENDAHARA**.

#### 3. Melihat Riwayat Verifikasi
- Buka menu **Riwayat Verifikasi** untuk melihat seluruh berkas yang pernah diperiksa.

---

### C. Panduan untuk Bendahara Pengeluaran

#### 1. Menerima dan Memproses Berkas
1. Masuk ke menu **Proses SPJ**.
2. Berkas yang tampil adalah berkas yang telah lolos verifikasi (**DIKIRIM KE BENDAHARA**).
3. Klik tombol **Proses / Detail** untuk memeriksa rincian pembayaran dan bukti transfer/kuitansi.

#### 2. Menyelesaikan Pengajuan SPJ
1. Setelah dana berhasil dicairkan dan administrasi SPJ dinyatakan selesai, klik tombol **Tandai Selesai**.
2. Konfirmasi penyelesaian berkas.
3. Status berkas berubah menjadi **SELESAI**, dan berkas otomatis dipindahkan ke menu **Riwayat SPJ**.

---

### D. Panduan untuk Administrator

#### 1. Manajemen Akun Pengguna
1. Buka menu **Manajemen Pengguna**.
2. **Tambah Akun**: Klik *Tambah Pengguna Baru*, isi nama, email, peran (role), dan kata sandi awal.
3. **Reset Kata Sandi**: Jika staf lupa kata sandi, klik tombol *Reset Password* pada baris pengguna terkait.
4. **Nonaktifkan / Hapus Akun**: Klik tombol *Hapus* jika ada mutasi pegawai atau pergantian personil.

#### 2. Monitoring SPJ
1. Buka menu **Monitoring SPJ**.
2. Administrator dapat memantau seluruh proses SPJ di dinas, memfilter berdasarkan Bidang, Rentang Tanggal, maupun Status pengajuan.
3. Membuka menu **Riwayat SPJ** untuk melihat arsip dokumen yang telah selesai.

---

## 5. KEBIJAKAN RETENSI DAN PEMBERSIHAN OTOMATIS DATA

Untuk menjaga kinerja server tetap prima serta mencegah penumpukan berkas sampah/kedaluwarsa, sistem dilengkapi fitur pembersihan otomatis (*Auto-Cleanup*):

1. **Penghapusan Draft Kedaluwarsa (7 Hari)**:
   - Draf pengajuan yang ditinggalkan dan tidak pernah diperbarui selama lebih dari **7 hari** akan dihapus permanen oleh sistem beserta seluruh berkas buktinya dari server.
2. **Pembersihan Arsip Riwayat Selesai (3 Hari)**:
   - Pengajuan yang telah berstatus **SELESAI** akan tetap tersimpan di menu Riwayat selama **3 hari** sejak tanggal finalisasi untuk keperluan pengecekan akhir.
   - Setelah melewati 3 hari, data selesai akan otomatis dibersihkan dari daftar riwayat agar database tetap bersih dan ringan.

---

## 6. KELUAR DARI SISTEM (LOGOUT)
Setelah selesai menggunakan aplikasi, selalu klik tombol **Logout** pada menu profil bagian bawah sidebar demi keamanan akun dan data dinas.
