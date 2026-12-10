@extends('layouts.app')

@section('title', 'Edit Kursus')

@section('content')
<div class="container py-4" style="max-width: 760px">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Edit Kursus</h1>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary">Batal</a>
    </div>

    <form method="POST" action="{{ route('courses.update', $course) }}" class="card shadow-sm" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="mb-3">
                <label for="code" class="form-label">Kode Kursus</label>
                <input type="text" id="code" name="code" maxlength="20"
                       value="{{ old('code', $course->code) }}"
                       class="form-control @error('code') is-invalid @enderror">
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Kursus</label>
                <input type="text" id="name" name="name" maxlength="120"
                       value="{{ old('name', $course->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $course->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="image">Foto Course</label>
                <div class="mb-2">
                    <img id="image-preview" src="{{ $course->image_url }}" alt="Foto {{ $course->name }}"
                         class="img-fluid rounded-3" style="max-height: 200px">
                </div>
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('image') is-invalid @enderror">
                <div class="form-text text-secondary">
                    Kosongkan bila tidak ingin mengganti foto. JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.
                </div>
                @error('image')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                @if ($course->hasImage())
                    <div class="form-check mt-2">
                        <input type="hidden" name="remove_image" value="0">
                        <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                        <label class="form-check-label text-secondary" for="remove_image">Hapus foto saat ini</label>
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="fee" class="form-label">Biaya</label>
                    <input type="number" id="fee" name="fee" min="0"
                           value="{{ old('fee', $course->fee) }}"
                           class="form-control @error('fee') is-invalid @enderror">
                    @error('fee')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="quota" class="form-label">Kuota</label>
                    <input type="number" id="quota" name="quota" min="1" max="500"
                           value="{{ old('quota', $course->quota) }}"
                           class="form-control @error('quota') is-invalid @enderror">
                    @error('quota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date"
                           value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}"
                           class="form-control @error('start_date') is-invalid @enderror">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}"
                                    @selected(old('status', $course->status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="{{ route('courses.show', $course) }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('image')?.addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (file) document.getElementById('image-preview').src = URL.createObjectURL(file);
});
</script>
@endpush
