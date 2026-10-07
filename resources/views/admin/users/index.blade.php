@extends('layouts.app')

@section('title', 'Kelola Data User')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1"><i class="bi bi-people-fill text-danger me-2"></i>Data User</h4>
        <p class="text-muted small mb-0">Manajemen akun pengguna sistem Laporan SPJ.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-person-plus-fill"></i>
            <span>Tambah User Baru</span>
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0 ps-0" placeholder="Cari Nama atau Email...">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <select name="role" class="form-select form-select-sm">
                    <option value="">-- Semua Role --</option>
                    <option value="Administrator" {{ request('role') === 'Administrator' ? 'selected' : '' }}>Administrator</option>
                    <option value="Verifikator" {{ request('role') === 'Verifikator' ? 'selected' : '' }}>Verifikator</option>
                    <option value="Bendahara" {{ request('role') === 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                    <option value="Sekretariat" {{ request('role') === 'Sekretariat' ? 'selected' : '' }}>Sekretariat</option>
                    <option value="BINWAS" {{ request('role') === 'BINWAS' ? 'selected' : '' }}>BINWAS</option>
                    <option value="Pengelolaan Kearsipan" {{ request('role') === 'Pengelolaan Kearsipan' ? 'selected' : '' }}>Pengelolaan Kearsipan</option>
                    <option value="PPKM" {{ request('role') === 'PPKM' ? 'selected' : '' }}>PPKM</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm flex-grow-1">Filter</button>
                @if(request()->hasAny(['q', 'role']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="ps-3" style="width: 50px;">No</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Terdaftar Sejak</th>
                    <th class="text-center pe-3" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr>
                        <td class="ps-3 small text-muted">{{ $users->firstItem() + $index }}</td>
                        <td class="fw-bold text-dark">{{ $user->name }}
                            @if(Auth::id() === $user->id)
                                <span class="badge bg-success-subtle text-success ms-1" style="font-size: 0.65rem;">Anda</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $user->role }}</span>
                        </td>
                        <td class="small">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="text-center pe-3">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline-primary" title="Detail User">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-warning" title="Edit User">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger" title="Hapus User" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->id }}" {{ Auth::id() === $user->id ? 'disabled' : '' }}>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                            <!-- Modal Hapus -->
                            @if (Auth::id() !== $user->id)
                            <div class="modal fade text-start" id="deleteModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-bold text-danger">Hapus Pengguna?</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body small">
                                            Yakin ingin menghapus <strong>{{ $user->name }}</strong>?<br>
                                            <span class="text-muted">Aksi ini tidak dapat dibatalkan.</span>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
