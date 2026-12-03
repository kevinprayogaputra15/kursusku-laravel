@extends('layouts.app')

@section('title', 'Edit Participant')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h3 mb-3">Edit Participant</h1>

        <form method="POST" action="{{ route('participants.update', $participant) }}"
              enctype="multipart/form-data" class="card shadow-sm" novalidate>
            @csrf
            @method('PUT')

            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <x-participant-photo :participant="$participant" :size="96" />
                    <div>
                        <div class="fw-semibold">Foto saat ini</div>
                        <div class="text-secondary small">
                            {{ $participant->hasPhoto() ? 'Foto participant' : 'Belum ada foto (memakai default avatar)' }}
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $participant->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $participant->email) }}"
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">No. HP</label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone', $participant->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Ganti Foto (JPG/JPEG/PNG/WEBP, maks. 2 MB)</label>
                    <input type="file" name="photo" id="photo"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="form-control @error('photo') is-invalid @enderror">
                    @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                @if ($participant->hasPhoto())
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                        <label class="form-check-label" for="remove_photo">Hapus foto (kembali ke default avatar)</label>
                    </div>
                @endif
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('participants.show', $participant) }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
