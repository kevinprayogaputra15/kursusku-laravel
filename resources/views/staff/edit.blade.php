@extends('layouts.app')

@section('title', 'Edit Akun Staf')

@section('content')
<div class="container py-4" style="max-width: 760px">
    <h1 class="h3 mb-3">Edit Akun Staf</h1>
    <form method="POST" action="{{ route('staff.update', $staff) }}" class="card shadow-sm" novalidate>
        @csrf
        @method('PUT')
        @include('staff._form')
    </form>
</div>
@endsection
