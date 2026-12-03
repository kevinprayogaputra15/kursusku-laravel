@extends('layouts.app')

@section('title', 'Data Participant')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Data Participant</h1>
        <p class="text-secondary mb-0">Daftar peserta beserta foto. Foto default tampil bila belum ada foto.</p>
    </div>
    <span class="badge {{ auth()->user()->isAdmin() ? 'text-bg-danger' : 'text-bg-info' }}">
        Login sebagai {{ auth()->user()->roleLabel() }}
    </span>
</div>

<form method="GET" action="{{ route('participants.index') }}" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama atau email">
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Cari</button>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:72px">Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Course</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($participants as $participant)
                <tr>
                    <td><x-participant-photo :participant="$participant" :size="48" /></td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->phone ?: '-' }}</td>
                    <td>{{ $participant->enrollments_count }}</td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('participants.show', $participant) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            <a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-outline-warning">Edit / Foto</a>
                            @if (auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('participants.destroy', $participant) }}"
                                      onsubmit="return confirm('Hapus participant ini beserta enrollment-nya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada participant.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $participants->links() }}</div>
@endsection
