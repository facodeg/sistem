@extends('backend.layouts.main')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">{{ $title }}</h5>
            <a href="{{ route('audit-log.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th width="200">ID</th><td>{{ $log->id }}</td></tr>
                <tr><th>Waktu</th><td>{{ $log->created_at?->format('Y-m-d H:i:s') }}</td></tr>
                <tr><th>Aksi</th><td><span class="badge bg-info">{{ $log->aksi }}</span></td></tr>
                <tr><th>Entitas</th><td>{{ $log->auditable_type }}</td></tr>
                <tr><th>Entity ID</th><td>{{ $log->auditable_id }}</td></tr>
                <tr><th>User Type</th><td>{{ $log->user_type ?? '-' }}</td></tr>
                <tr><th>User ID</th><td>{{ $log->user_id ?? '-' }}</td></tr>
                <tr><th>IP Address</th><td>{{ $log->ip ?? '-' }}</td></tr>
                <tr><th>User Agent</th><td class="small">{{ $log->user_agent ?? '-' }}</td></tr>
                <tr>
                    <th>Perubahan</th>
                    <td>
                        @if($log->perubahan_json)
                            @if(isset($log->perubahan_json['old']))
                                <h6 class="text-danger">Data Lama:</h6>
                                <pre class="bg-light p-2 small">{{ json_encode($log->perubahan_json['old'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            @endif
                            @if(isset($log->perubahan_json['new']))
                                <h6 class="text-success">Data Baru:</h6>
                                <pre class="bg-light p-2 small">{{ json_encode($log->perubahan_json['new'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            @endif
                            @if(isset($log->perubahan_json['keterangan']))
                                <p class="text-warning">{{ $log->perubahan_json['keterangan'] }}</p>
                            @endif
                        @else
                            <span class="text-muted">Tidak ada data perubahan.</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
