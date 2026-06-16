@extends('backend.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">{{ $title }}</h5>
        </div>
        <div class="card-body">
            {{-- Filter --}}
            <form method="GET" class="row g-2 mb-4">
                <div class="col-md-2">
                    <label class="form-label small">Aksi</label>
                    <select name="aksi" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach($aksiOptions as $opt)
                            <option value="{{ $opt }}" {{ ($filters['aksi'] ?? '') === $opt ? 'selected' : '' }}>{{ ucfirst($opt) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Entitas</label>
                    <select name="entity_type" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach($entityOptions as $class => $label)
                            <option value="{{ $class }}" {{ ($filters['entity_type'] ?? '') === $class ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Dari</label>
                    <input type="date" name="dari" class="form-control form-control-sm" value="{{ $filters['dari'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sampai</label>
                    <input type="date" name="sampai" class="form-control form-control-sm" value="{{ $filters['sampai'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">User ID</label>
                    <input type="number" name="user_id" class="form-control form-control-sm" value="{{ $filters['user_id'] ?? '' }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                </div>
            </form>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                            <th>Entitas</th>
                            <th>Entity ID</th>
                            <th>User</th>
                            <th>IP</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td class="text-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td>
                                <span class="badge bg-{{ $log->aksi === 'created' ? 'success' : ($log->aksi === 'deleted' ? 'danger' : ($log->aksi === 'akses_ditolak' ? 'warning' : 'info')) }}">
                                    {{ $log->aksi }}
                                </span>
                            </td>
                            <td>{{ class_basename($log->auditable_type) }}</td>
                            <td>{{ $log->auditable_id }}</td>
                            <td>{{ $log->user_id ?? '-' }}</td>
                            <td class="small">{{ $log->ip }}</td>
                            <td>
                                <a href="{{ route('audit-log.show', $log->id) }}" class="btn btn-xs btn-outline-primary">Lihat</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center text-muted">Tidak ada log.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
