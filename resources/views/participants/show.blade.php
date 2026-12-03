@extends('layouts.app')

@section('title', 'Detail Participant')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Detail Participant</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary">Kembali</a>
        <a href="{{ route('participants.edit', $participant) }}" class="btn btn-primary">Edit / Ganti Foto</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <x-participant-photo :participant="$participant" :size="160" class="mb-3" />
                <h2 class="h5 mb-1">{{ $participant->name }}</h2>
                <p class="text-secondary mb-0">{{ $participant->email }}</p>
                <p class="text-secondary mb-0">{{ $participant->phone ?: '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm h-100">
            <div class="card-header">Course yang diikuti</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Course</th><th>Mulai</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($participant->enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->course->code }} - {{ $enrollment->course->name }}</td>
                            <td>{{ $enrollment->course->start_date->format('d/m/Y') }}</td>
                            <td><span class="kk-status kk-status-{{ $enrollment->status }}">{{ $enrollment->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum mengikuti course.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
