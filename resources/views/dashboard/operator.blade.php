@extends('layouts.app')

@section('title', 'Dashboard Operator - KursusKu')

@section('content')
<div class="alert alert-info d-flex align-items-center gap-2" role="status">
    <span class="badge text-bg-info">OPERATOR</span>
    <span>Tampilan <strong>Operator</strong>: melihat data, input enrollment, dan mengelola foto Participant. Tidak bisa mengubah/menghapus Course serta menghapus data.</span>
</div>

<div class="card shadow-sm mb-4 border-info">
    <div class="card-header fw-semibold">Menu Operator</div>
    <div class="card-body d-flex flex-wrap gap-2">
        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">Lihat Daftar Course</a>
        <a href="{{ route('participants.index') }}" class="btn btn-outline-primary">Data Participant &amp; Foto</a>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">+ Tambah Enrollment</a>
        <a href="{{ route('enrollments.index') }}" class="btn btn-outline-primary">Laporan Enrollment</a>
    </div>
</div>

@include('dashboard._shared')
@include('dashboard._analytics')
@endsection
