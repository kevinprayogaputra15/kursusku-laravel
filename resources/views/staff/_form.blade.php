@php $isEdit = isset($staff); $self = $isEdit && $staff->is(auth()->user()); @endphp

<div class="card-body">
    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" id="name" name="name" maxlength="100" value="{{ old('name', $staff->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" id="username" name="username" maxlength="50" value="{{ old('username', $staff->username ?? '') }}"
                   class="form-control @error('username') is-invalid @enderror">
            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" maxlength="150" value="{{ old('email', $staff->email ?? '') }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" @disabled($self)>
            @foreach (['admin' => 'Admin', 'operator' => 'Operator'] as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $staff->role ?? 'operator') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if ($self)
            <input type="hidden" name="role" value="{{ $staff->role }}">
            <div class="form-text text-secondary">Role akun yang sedang login tidak dapat diubah.</div>
        @endif
        @error('role') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="password" class="form-label">Password {{ $isEdit ? 'Baru' : '' }}</label>
            <input type="password" id="password" name="password" autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror">
            <div class="form-text text-secondary">{{ $isEdit ? 'Kosongkan bila tidak ingin mengganti password. ' : '' }}Minimal 8 karakter.</div>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
        </div>
    </div>
</div>
<div class="card-footer d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Akun' }}</button>
    <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
