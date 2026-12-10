@extends('layouts.app')

@section('title', 'Dashboard Admin - KursusKu')

@section('content')
<div class="alert alert-danger d-flex align-items-center gap-2" role="status">
    <span class="badge text-bg-danger">ADMIN</span>
    <span>Tampilan <strong>Admin</strong>: akses penuh ke seluruh data (tambah, ubah, hapus).</span>
</div>

<div class="card shadow-sm mb-4 border-danger">
    <div class="card-header fw-semibold">Menu Admin</div>
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">Kelola Course (CRUD)</a>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Tambah Course</a>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-primary">Kelola Participant</a>
        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-primary">Laporan &amp; Hapus Enrollment</a>
        <a href="{{ route('enrollments.create') }}" class="btn btn-outline-primary">Tambah Enrollment</a>
        <a href="{{ route('registration.create') }}" class="btn btn-outline-secondary" target="_blank">Form Pendaftaran Publik</a>
    </div>
</div>

@include('dashboard._shared')
@include('dashboard._analytics')
@endsection
