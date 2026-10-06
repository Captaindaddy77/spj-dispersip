@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h4 class="fw-bold mb-3"><i class="bi bi-people-fill text-danger me-2"></i>Kelola User & Role (Khusus Administrator)</h4>
            <p class="text-muted">Halaman ini dilindungi oleh <code>RoleMiddleware</code> dan hanya dapat diakses oleh user ber-role <strong>Administrator</strong>.</p>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (\App\Models\User::all() as $index => $u)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td><span class="badge bg-secondary">{{ $u->role }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
