<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Laporan SPJ - DISPERSIP Kota Banjarmasin</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0d6efd 100%);
            color: #ffffff;
            padding: 90px 0 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
        }
        .role-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.2s ease-in-out;
            background: #ffffff;
        }
        .role-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            border-color: #cbd5e1;
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <span class="badge bg-primary p-2 rounded-3 fs-6"><i class="bi bi-file-earmark-text"></i></span>
                <span>SPJ DISPERSIP BANJARMASIN</span>
            </a>
            <div class="d-flex align-items-center gap-2 ms-auto">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm px-3">
                        <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login Petugas
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge bg-primary bg-opacity-25 border border-primary text-light px-3 py-2 rounded-pill small mb-3">
                        <i class="bi bi-building me-1"></i> Dinas Perpustakaan dan Kearsipan Kota Banjarmasin
                    </span>
                    <h1 class="display-5 fw-extrabold mb-3 lh-sm">
                        Sistem Informasi Pengelolaan & Laporan SPJ
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        Aplikasi pelaporan Surat Pertanggungjawaban (SPJ) terintegrasi berbasis peran untuk User Bidang, Verifikator, Bendahara, dan Administrator.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-4 fw-semibold text-primary">
                                <i class="bi bi-speedometer2 me-1"></i> Masuk ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4 fw-semibold text-primary">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </a>
                        @endauth
                        <a href="#struktur-role" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-info-circle me-1"></i> Struktur Role & Bidang
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-card p-4 text-white">
                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-success"></i> Sistem Informasi Siap Pakai
                        </h5>
                        <ul class="list-unstyled mb-0 small">
                            <li class="d-flex align-items-start gap-2 mb-3">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Arsitektur Laravel Terpadu</div>
                                    <div class="text-white-50">Laravel Framework, antarmuka Bootstrap 5 responsif, dan database MySQL terstruktur.</div>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2 mb-3">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Otorisasi Berbasis Peran (Multi-User)</div>
                                    <div class="text-white-50">Hak akses terisolasi untuk Bidang (Sekretariat, BINWAS, Kearsipan, PPKM), Verifikator, Bendahara, dan Admin.</div>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <div class="fw-semibold">Alur & Penomoran Otomatis</div>
                                    <div class="text-white-50">Penomoran SPJ auto-increment per bidang, alur verifikasi berkas, hingga pencairan bendahara.</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Struktur Role & Bidang Section -->
    <section id="struktur-role" class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill small fw-semibold mb-2">Role & Wewenang</span>
                <h2 class="fw-bold">Alur Pengguna Aplikasi SPJ</h2>
                <p class="text-muted">Setiap role memiliki tanggung jawab tersendiri dalam tata kelola berkas SPJ</p>
            </div>

            <div class="row g-4">
                <!-- User Bidang -->
                <div class="col-md-6 col-lg-3">
                    <div class="role-card p-4 h-100">
                        <div class="text-success fs-3 mb-2"><i class="bi bi-people-fill"></i></div>
                        <h5 class="fw-bold mb-1">User Bidang</h5>
                        <span class="badge bg-success mb-3">Pengaju SPJ</span>
                        <p class="text-muted small mb-2">Membuat pengajuan dengan nomor otomatis per bidang, rincian sub kegiatan, nominal, serta bukti transaksi:</p>
                        <ul class="text-muted small ps-3 mb-0">
                            <li>Sekretariat</li>
                            <li>BINWAS (Pembinaan & Pengawasan)</li>
                            <li>Pengelolaan Kearsipan</li>
                            <li>PPKM (Pengembangan & Pembudayaan Kearsipan)</li>
                        </ul>
                    </div>
                </div>

                <!-- Verifikator -->
                <div class="col-md-6 col-lg-3">
                    <div class="role-card p-4 h-100">
                        <div class="text-info fs-3 mb-2"><i class="bi bi-clipboard-check-fill"></i></div>
                        <h5 class="fw-bold mb-1">Verifikator</h5>
                        <span class="badge bg-info text-dark mb-3">Pemeriksa</span>
                        <p class="text-muted small mb-0">
                            Memeriksa kelengkapan administrasi dan berkas SPJ yang dikirimkan oleh User Bidang, memberikan catatan revisi jika kurang, atau meneruskan ke Bendahara.
                        </p>
                    </div>
                </div>

                <!-- Bendahara -->
                <div class="col-md-6 col-lg-3">
                    <div class="role-card p-4 h-100">
                        <div class="text-warning fs-3 mb-2"><i class="bi bi-cash-stack"></i></div>
                        <h5 class="fw-bold mb-1">Bendahara</h5>
                        <span class="badge bg-warning text-dark mb-3">Pencairan</span>
                        <p class="text-muted small mb-0">
                            Memeriksa kesesuaian anggaran pengeluaran serta melakukan finalisasi dan pencairan pembayaran SPJ yang telah diverifikasi.
                        </p>
                    </div>
                </div>

                <!-- Administrator -->
                <div class="col-md-6 col-lg-3">
                    <div class="role-card p-4 h-100">
                        <div class="text-danger fs-3 mb-2"><i class="bi bi-gear-fill"></i></div>
                        <h5 class="fw-bold mb-1">Administrator</h5>
                        <span class="badge bg-danger mb-3">Pengelola</span>
                        <p class="text-muted small mb-0">
                            Mengelola data akun pengguna, hak akses peran, serta memelihara konfigurasi sistem dan integrasi data Dispersip Banjarmasin.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-top py-4">
        <div class="container text-center text-muted small">
            <div>&copy; {{ date('Y') }} <strong>Dinas Perpustakaan dan Kearsipan Kota Banjarmasin</strong>.</div>
            <div class="mt-1">Aplikasi Magang Laporan SPJ &bull; Framework Laravel</div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
