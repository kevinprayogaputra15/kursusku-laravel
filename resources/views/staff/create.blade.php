@extends('layouts.app')

@section('title', 'Tambah Akun Staf')

@section('content')
<div class="container py-4" style="max-width: 760px">
    <h1 class="h3 mb-3">Tambah Akun Staf</h1>
    <form method="POST" action="{{ route('staff.store') }}" class="card shadow-sm" novalidate>
        @csrf
        @include('staff._form')
    </form>
</div>
@endsection
