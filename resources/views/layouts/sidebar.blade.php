@php
    $user = Auth::user();
    $role = $user->role;
    $isBidang = $user->isBidang();
@endphp

<div class="sidebar d-flex flex-column flex-shrink-0 p-3 bg-white border-end shadow-sm">
    <!-- Brand Header -->
    <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none px-2 py-1">
        <div class="me-2 d-flex align-items-center justify-content-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" width="48">
        </div>
        <div>
            <span class="fs-6 fw-bold text-dark d-block tracking-wide">SPJ DISPERSIP</span>
            <small class="text-muted" style="font-size: 0.7rem;">Kota Banjarmasin</small>
        </div>
    </a>

    <hr class="border-secondary opacity-25 my-3">

    <!-- Role Indicator Badge -->
    <div class="px-2 py-2 mb-3 rounded-3 bg-light border">
        <div class="text-muted small" style="font-size: 0.72rem;">PERAN AKTIF</div>
        <div class="fw-bold text-primary small d-flex align-items-center gap-1 mt-0">
            <i class="bi bi-person-badge"></i>
            <span>{{ $role }}</span>
        </div>
    </div>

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
