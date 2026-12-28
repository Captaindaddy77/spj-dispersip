<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Dashboard') - SPJ DISPERSIP Banjarmasin</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-navy: #072c22;
            --accent-green: #0a4d3c;
            --accent-green-light: #0f5c49;
            --accent-gold: #c59b27;
            --bg-canvas: #f4f6f8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            color: #1e293b;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Layout Architecture */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: #ffffff !important;
            border-right: 1px solid #e2e8f0;
            transition: all 0.3s ease-in-out;
            z-index: 1040;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.15rem;
        }

        .sidebar .nav-link {
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #475569;
            transition: all 0.15s ease;
        }

        .sidebar .nav-link:hover {
            color: var(--accent-green);
            background-color: #f0f7f4;
        }

        .sidebar .nav-link.active {
            background-color: #0a4d3c !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(10, 77, 60, 0.25);
        }

        /* Main Content Wrapper */
        .main-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: all 0.3s ease-in-out;
        }

        /* Top Navbar */
        .top-navbar {
            background: #ffffff;
            border-bottom: 2px solid #e8edea;
            border-top: 3px solid #0a4d3c;
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .badge-role-admin { background-color: #dc3545; color: #fff; }
        .badge-role-verifikator { background-color: #087990; color: #fff; }
        .badge-role-bendahara { background-color: #b58105; color: #fff; }
        .badge-role-bidang { background-color: #0a4d3c; color: #fff; }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        /* Mobile Responsive Adjustments */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-wrapper {
                margin-left: 0;
            }
            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1030;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar Backdrop for Mobile -->
        <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

        <!-- Sidebar Component -->
        <aside id="mainSidebar">
            @include('layouts.sidebar')
        </aside>

        <!-- Main Content Area -->
        <div class="main-wrapper">
            <!-- Top Navbar -->
            <header class="top-navbar shadow-sm">
                <div class="container-fluid d-flex align-items-center justify-content-between p-0">
                    <!-- Left: Mobile Toggle & Page Title -->
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
                            <i class="bi bi-list fs-5"></i>
                        </button>
                        <h6 class="mb-0 fw-bold text-dark d-none d-md-inline" style="color: #0a4d3c !important;">
                            Sistem Informasi SPJ
                        </h6>
                    </div>

                    <!-- Right: User Info & Direct Logout Button -->
                    <div class="d-flex align-items-center gap-3">
                        @auth
                            <div class="d-flex align-items-center gap-2 border-end pe-3">
                                <div class="text-end d-none d-md-block">
                                    <div class="fw-bold small text-dark lh-sm">{{ Auth::user()->name }}</div>
                                    <span class="badge {{ Auth::user()->isBidang() ? 'badge-role-bidang' : (Auth::user()->role === 'Administrator' ? 'badge-role-admin' : (Auth::user()->role === 'Verifikator' ? 'badge-role-verifikator' : 'badge-role-bendahara')) }}" style="font-size: 0.7rem;">
                                        {{ Auth::user()->role }}
                                    </span>
                                </div>
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="bi bi-person-fill fs-5"></i>
                                </div>
                            </div>

                            <!-- Tombol Logout pada Navbar -->
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1 px-3 py-1 rounded-2 shadow-sm" title="Keluar dari sistem">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span class="d-none d-sm-inline fw-semibold">Logout</span>
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </header>

            <!-- Main Dynamic Content Container -->
            <main class="flex-grow-1 p-3 p-md-4">
                <div class="container-fluid p-0">
                    {{-- Alert Notifications --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                            <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                            <div>{{ session('error') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm mb-4" role="alert">
                            <i class="bi bi-info-circle-fill fs-5 text-info"></i>
                            <div>{{ session('info') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top py-3 px-4 text-center text-muted small mt-auto">
                <span>&copy; {{ date('Y') }} <strong>Dinas Perpustakaan dan Kearsipan Kota Banjarmasin</strong>. Aplikasi Laporan SPJ.</span>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
            if (backdrop) {
                backdrop.classList.toggle('show');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
