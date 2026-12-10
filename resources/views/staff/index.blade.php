@extends('layouts.app')

@section('title', 'Akun Staf - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Akun Staf</h1>
        <p class="text-secondary mb-0">Kelola akun Admin dan Operator yang dapat masuk ke KursusKu.</p>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-primary">+ Tambah Akun</a>
</div>

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="GET" action="{{ route('staff.index') }}" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama, username, atau email">
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Cari</button>
        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($staff as $user)
                <tr>
                    <td>
                        <span class="fw-semibold">{{ $user->name }}</span>
                        @if ($user->is(auth()->user())) <span class="badge text-bg-secondary ms-1">Anda</span> @endif
                    </td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge {{ $user->isAdmin() ? 'text-bg-danger' : 'text-bg-info' }}">{{ strtoupper($user->role) }}</span></td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('staff.edit', $user) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            @unless ($user->is(auth()->user()))
                                <form method="POST" action="{{ route('staff.destroy', $user) }}"
                                      onsubmit="return confirm('Hapus akun {{ e($user->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun staf.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $staff->links() }}</div>
@endsection
