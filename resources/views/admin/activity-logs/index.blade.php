@extends('layouts.app')

@section('title', 'Audit Log - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <span class="text-secondary small text-uppercase">Security &amp; Traceability</span>
        <h1 class="h3 mb-1">Audit Log Aktivitas Staff</h1>
        <p class="text-secondary mb-0">Mencatat siapa melakukan aktivitas, terhadap modul apa, dan kapan.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Kembali ke Dashboard</a>
</div>

<form method="GET" action="{{ route('admin.activity-logs.index') }}" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label" for="action">Action</label>
            <select id="action" name="action" class="form-select">
                <option value="">Semua Action</option>
                @foreach ($actions as $a)
                    <option value="{{ $a }}" @selected(($filters['action'] ?? '') === $a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="module">Module</label>
            <select id="module" name="module" class="form-select">
                <option value="">Semua Module</option>
                @foreach ($modules as $m)
                    <option value="{{ $m }}" @selected(($filters['module'] ?? '') === $m)>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="user_id">User</label>
            <select id="user_id" name="user_id" class="form-select">
                <option value="">Semua Staff</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" @selected((string) ($filters['user_id'] ?? '') === (string) $u->id)>
                        {{ $u->name }} ({{ $u->roleLabel() }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="date">Tanggal</label>
            <input type="date" id="date" name="date" value="{{ $filters['date'] ?? '' }}" class="form-control">
        </div>
    </div>
    <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary">Filter Log</button>
        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Record</th>
                    <th>Deskripsi</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td class="text-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                    <td>
                        @if ($log->user)
                            <div class="fw-semibold">{{ $log->user->name }}</div>
                            <div class="small text-secondary">{{ $log->user->roleLabel() }}</div>
                        @else
                            <div class="fw-semibold">Visitor / akun dihapus</div>
                            <div class="small text-secondary">-</div>
                        @endif
                    </td>
                    <td>
                        <span class="kk-status kk-status-{{ ['CREATE' => 'open', 'UPDATE' => 'registered', 'DELETE' => 'closed'][$log->action] ?? 'draft' }}">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td>{{ $log->module }}</td>
                    <td>{{ $log->record_id ?? '-' }}</td>
                    <td>{{ $log->description }}</td>
                    <td class="text-nowrap">{{ $log->ip_address ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada aktivitas yang sesuai filter.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
    <div class="text-muted small">
        @if ($logs->total() > 0)
            Menampilkan {{ $logs->firstItem() }}-{{ $logs->lastItem() }} dari {{ $logs->total() }} log
        @else
            0 log ditemukan
        @endif
    </div>
    {{ $logs->links() }}
</div>
@endsection
