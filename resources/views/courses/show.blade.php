@extends('layouts.app')

@section('title', 'Detail Kursus')

@section('content')
<div class="container py-4">
    {{-- Flash message success sudah ditampilkan oleh layouts/app.blade.php --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Detail Kursus</h1>
            <p class="text-muted mb-0">{{ $course->code }} - {{ $course->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Kembali</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit</a>
            @endif
        </div>
    </div>

    <div class="card shadow-sm">
        <img src="{{ $course->image_url }}" alt="Foto {{ $course->name }}"
             class="w-100" style="max-height: 360px; object-fit: cover; border: 0">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Kode</dt>
                <dd class="col-sm-9">{{ $course->code }}</dd>

                <dt class="col-sm-3">Nama</dt>
                <dd class="col-sm-9">{{ $course->name }}</dd>

                <dt class="col-sm-3">Deskripsi</dt>
                <dd class="col-sm-9">{{ $course->description ?: '-' }}</dd>

                <dt class="col-sm-3">Biaya</dt>
                <dd class="col-sm-9">Rp {{ number_format($course->fee, 0, ',', '.') }}</dd>

                <dt class="col-sm-3">Kuota</dt>
                <dd class="col-sm-9">{{ $course->quota }} peserta ({{ $course->enrollments()->count() }} terdaftar)</dd>

                <dt class="col-sm-3">Tanggal Mulai</dt>
                <dd class="col-sm-9">{{ $course->start_date?->format('d-m-Y') }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><span class="kk-status kk-status-{{ $course->status }}">{{ ucfirst($course->status) }}</span></dd>
            </dl>
        </div>
    </div>
</div>
@endsection
