@extends('layouts.app')

@section('title', 'Laporan Enrollment')

@section('content')
{{-- Flash message success sudah ditampilkan oleh layouts/app.blade.php --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Laporan Enrollment KursusKu</h1>
        <p class="text-muted mb-0">Data gabungan dari tabel enrollments, participants, dan courses.</p>
    </div>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Tambah Enrollment</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Participant</th>
                        <th>Course</th>
                        <th>Start Date</th>
                        <th>Status</th>
                        @if (auth()->user()->isAdmin())<th>Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td><x-participant-photo :participant="$enrollment->participant" :size="32" class="me-2" />{{ $enrollment->participant->name }}</td>
                        <td>{{ $enrollment->course->name }}</td>
                        <td>{{ $enrollment->course->start_date->format('d/m/Y') }}</td>
                        <td><span class="kk-status kk-status-{{ $enrollment->status }}">{{ $enrollment->status }}</span></td>
                        @if (auth()->user()->isAdmin())
                            <td>
                                <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}"
                                      onsubmit="return confirm('Hapus enrollment ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada enrollment.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
