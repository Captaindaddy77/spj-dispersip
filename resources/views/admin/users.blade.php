@extends('layouts.app')

@section('title', 'Data User & Role')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-people-fill text-danger me-2"></i>Data User & Role</h4>
        <p class="text-muted small mb-0">Kelola akun dan hak akses pengguna sistem Laporan SPJ Dispersip.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3">
        <h6 class="fw-bold mb-0 text-dark">Daftar Akun Pengguna Terdaftar</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="ps-3" style="width: 50px;">No</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Role / Peran</th>
                    <th>Kategori</th>
                    <th>Tanggal Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $u)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $u->name }}</td>
                        <td><code>{{ $u->email }}</code></td>
                        <td>
                            <span class="badge {{ $u->isBidang() ? 'badge-role-bidang' : ($u->role === 'Administrator' ? 'badge-role-admin' : ($u->role === 'Verifikator' ? 'badge-role-verifikator' : 'badge-role-bendahara')) }} px-2 py-1">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="small">
                            @if ($u->isBidang())
                                <span class="text-success fw-semibold">User Bidang</span>
                            @else
                                <span class="text-secondary fw-semibold">Staf Manajemen</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $u->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
