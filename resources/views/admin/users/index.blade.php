@extends('layouts.app')

@section('title', 'Kelola User Admin — EkskulHub')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Kelola User Admin</h3>
            <p class="text-muted small mb-0">Tambah atau kelola akun pengelola yang memiliki akses login ke dashboard.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary-modern">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah User Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-modern bg-white p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="8%">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Dibuat Pada</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                        <tr>
                            <td class="fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-semibold">
                                {{ $user->name }}
                                @if($user->id === Auth::id())
                                    <span class="badge bg-success ms-1">Sedang Login</span>
                                @endif
                            </td>
                            <td><code>{{ $user->username }}</code></td>
                            <td class="text-muted small">{{ $user->created_at->format('d M Y, H:i') }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-warning" title="Edit User">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if($user->id !== Auth::id())
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->username }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus User">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection