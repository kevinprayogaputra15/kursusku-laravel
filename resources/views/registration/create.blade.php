@extends('layouts.app')

@section('title', 'Pendaftaran Course - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="mb-3">
            <h1 class="h3 mb-1">Pendaftaran Course</h1>
            <p class="text-secondary mb-0">
                Isi formulir berikut untuk mendaftar. Tidak perlu login.
            </p>
        </div>

        @if ($courses->isEmpty())
            <div class="alert alert-warning">Saat ini belum ada course yang dibuka untuk pendaftaran.</div>
        @endif

        <form method="POST" action="{{ route('registration.store') }}" enctype="multipart/form-data"
              class="card shadow-sm" novalidate>
            @csrf

            <div class="card-body p-4">
                <div class="mb-3">
                    <label for="course_id" class="form-label">Course <span class="text-danger">*</span></label>
                    <select name="course_id" id="course_id"
                            class="form-select @error('course_id') is-invalid @enderror">
                        <option value="">-- Pilih Course --</option>
                        @foreach ($courses as $course)
                            @php($sisa = max($course->quota - $course->enrollments_count, 0))
                            <option value="{{ $course->id }}"
                                    @selected(old('course_id', $selectedCourse) == $course->id)>
                                {{ $course->code }} - {{ $course->name }}
                                (Rp {{ number_format($course->fee, 0, ',', '.') }}, sisa {{ $sisa }} kursi)
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    {{-- Diisi Ajax (resources/js/app.js) saat course dipilih --}}
                    <div id="availability" class="alert alert-secondary mt-2 mb-0 py-2 small">
                        Pilih kursus untuk melihat sisa kursi.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror" maxlength="100" autocomplete="name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" maxlength="120" autocomplete="email">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Jika email sudah pernah terdaftar, data peserta lama akan dipakai.</div>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">No. HP <span class="text-danger">*</span></label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                           class="form-control @error('phone') is-invalid @enderror" maxlength="20" autocomplete="tel"
                           placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-1">
                    <label for="photo" class="form-label">Foto Participant (opsional)</label>
                    <input type="file" name="photo" id="photo"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="form-control @error('photo') is-invalid @enderror">
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    <img id="photo-preview" alt="Pratinjau foto" class="rounded-circle border mt-2 d-none"
                         style="width: 96px; height: 96px; object-fit: cover;">
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">Daftar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('photo');
    const preview = document.getElementById('photo-preview');
    if (!input || !preview) { return; }

    input.addEventListener('change', function () {
        const file = input.files && input.files[0];
        if (!file || !file.type.startsWith('image/')) {
            preview.classList.add('d-none');
            return;
        }
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
});
</script>
@endpush
