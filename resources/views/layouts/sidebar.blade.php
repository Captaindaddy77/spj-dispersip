@php
    $user = Auth::user();
    $role = $user->role;
    $isBidang = $user->isBidang();
@endphp

<div class="sidebar d-flex flex-column flex-shrink-0 p-3 bg-white border-end shadow-sm" style="overflow-y: auto;">
    <!-- Brand Header -->
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-0 me-md-auto text-dark text-decoration-none px-2 py-1" style="min-height: 48px;">
        <div class="me-2 d-flex align-items-center justify-content-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Banjarmasin" width="48" height="48" style="object-fit: contain;">
        </div>
        <div class="d-flex flex-column justify-content-center">
            <span class="fs-6 fw-bold d-block tracking-wide lh-sm" style="color: #0a4d3c;">SPJ DISPERSIP</span>
            <small class="text-muted lh-sm" style="font-size: 0.72rem;">Kota Banjarmasin</small>
        </div>
    </a>

    <hr class="border-secondary opacity-25 my-3">

    <!-- Nav List Based on Role -->
    <ul class="nav nav-pills flex-column mb-auto gap-1">
        {{-- ================= ADMIN MENU ================= --}}
        @if ($role === \App\Models\User::ROLE_ADMIN)
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-people-fill me-2"></i> Data User
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.spj.index') }}" class="nav-link {{ request()->routeIs('admin.spj.index*') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-folder2-open me-2"></i> Data Pengajuan SPJ
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.spj.history') }}" class="nav-link {{ request()->routeIs('admin.spj.history*') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Pengajuan
                </a>
            </li>

        {{-- ================= USER BIDANG MENU ================= --}}
        @elseif ($isBidang)
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('bidang.spj.create') }}" class="nav-link {{ request()->routeIs('bidang.spj.create') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-plus-circle me-2"></i> Buat Pengajuan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('bidang.spj.index') }}" class="nav-link {{ request()->routeIs('bidang.spj.index') || request()->routeIs('bidang.spj.show') || request()->routeIs('bidang.spj.edit') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-file-earmark-check me-2"></i> Pengajuan Saya
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('bidang.spj.history') }}" class="nav-link {{ request()->routeIs('bidang.spj.history') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Pengajuan
                </a>
            </li>

        {{-- ================= VERIFIKATOR MENU ================= --}}
        @elseif ($role === \App\Models\User::ROLE_VERIFIKATOR)
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('verifikator.spj.index') }}" class="nav-link {{ request()->routeIs('verifikator.spj.index*') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-inbox-fill me-2"></i> Pengajuan Masuk
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('verifikator.spj.history') }}" class="nav-link {{ request()->routeIs('verifikator.spj.history*') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-patch-check-fill me-2"></i> Riwayat Verifikasi
                </a>
            </li>

        {{-- ================= BENDAHARA MENU ================= --}}
        @elseif ($role === \App\Models\User::ROLE_BENDAHARA)
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('bendahara.spj.index') }}" class="nav-link {{ request()->routeIs('bendahara.spj.index*') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-cash-coin me-2"></i> Pengajuan Masuk
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('bendahara.spj.history') }}" class="nav-link {{ request()->routeIs('bendahara.spj.history*') ? 'active bg-primary bg-opacity-10 text-primary fw-semibold' : 'text-dark' }}">
                    <i class="bi bi-journal-check me-2"></i> Riwayat Pengajuan
                </a>
            </li>
        @endif

        {{-- ================= SUBMENU LAPORAN (TERPISAH PER LAPORAN) ================= --}}
        @php
            $menuLaporanList = \App\Http\Controllers\LaporanController::getAllowedReportsForUser($user);
            $isLaporanActive = request()->routeIs('laporan.*');
        @endphp
        <li class="nav-item mt-2 pt-2 border-top">
            <a class="nav-link d-flex align-items-center justify-content-between {{ $isLaporanActive ? 'fw-bold text-success' : 'text-dark' }}"
               data-bs-toggle="collapse"
               href="#submenuLaporan"
               role="button"
               aria-expanded="{{ $isLaporanActive ? 'true' : 'false' }}"
               aria-controls="submenuLaporan"
               style="{{ $isLaporanActive ? 'background-color: #f0f7f4; color: #0a4d3c !important;' : '' }}">
                <span><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan SPJ</span>
                <i class="bi bi-chevron-down small"></i>
            </a>
            <div class="collapse {{ $isLaporanActive ? 'show' : '' }} mt-1" id="submenuLaporan">
                <ul class="nav flex-column ps-3 gap-1">
                    @foreach ($menuLaporanList as $key => $item)
                        <li class="nav-item">
                            <a href="{{ route('laporan.show', $key) }}"
                               class="nav-link py-2 px-3 small {{ request()->routeIs('laporan.show') && request()->route('jenis') === $key ? 'active' : 'text-secondary' }}"
                               style="font-size: 0.83rem;">
                                <i class="bi {{ $item['icon'] }} me-2"></i>{{ $item['menu'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </li>
    </ul>

    <hr class="border-secondary opacity-25 my-3">

    <!-- Logout Action in Sidebar -->
    <div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
