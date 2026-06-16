@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header"><h5 class="m-0">{{ $title }}</h5></div>
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <label class="small">Periode dari</label>
                        <input type="date" name="dari" value="{{ $from }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="small">sampai</label>
                        <input type="date" name="sampai" value="{{ $to }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="small">Layanan</label>
                        <select name="layanan" class="form-control form-control-sm select2">
                            <option value="semua" @selected($layanan === 'semua')>Semua</option>
                            <option value="A" @selected($layanan === 'A')>Sewa Alat Berat</option>
                            <option value="B" @selected($layanan === 'B')>Pengujian Material</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small">Status</label>
                        <select name="status" class="form-control form-control-sm select2">
                            <option value="">Semua Status</option>
                            @foreach ($statusOptions as $k => $l)
                                <option value="{{ $k }}" @selected($status === $k)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2"><button type="submit" class="btn btn-primary btn-sm w-100">Terapkan</button></div>
                    <div class="col-md-2">
                        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-success btn-sm w-100">
                            <i class="bx bx-download"></i> Export CSV
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Total Permohonan</small>
                    <h4 class="m-0">{{ $rows->count() }}</h4>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Sewa Alat (A)</small>
                    <h4 class="m-0 text-primary">{{ $byLayanan['A'] }}</h4>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Pengujian (B)</small>
                    <h4 class="m-0 text-info">{{ $byLayanan['B'] }}</h4>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Total Nilai SKRD</small>
                    <h4 class="m-0 text-success">Rp {{ number_format($total, 0, ',', '.') }}</h4>
                </div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>Nomor Reg</th>
                            <th>Pemohon</th>
                            <th>Unit</th>
                            <th>Detail</th>
                            <th class="text-end">Nilai SKRD</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($r['tanggal'])->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if ($r['layanan'] === 'A')
                                        <span class="badge bg-label-primary">A · Sewa</span>
                                    @else
                                        <span class="badge bg-label-info">B · Lab</span>
                                    @endif
                                </td>
                                <td><code>{{ $r['nomor_reg'] }}</code></td>
                                <td>{{ $r['pemohon'] }}</td>
                                <td>{{ $r['unit'] }}</td>
                                <td>{{ $r['detail'] }}</td>
                                <td class="text-end">
                                    @if ($r['nilai_skrd'] > 0)
                                        Rp {{ number_format($r['nilai_skrd'], 0, ',', '.') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-label-secondary">{{ str_replace('_', ' ', $r['status']) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>$(document).ready(function(){ $('#tbl').DataTable({pageLength:25, order:[[0,'desc']]}); });</script>
@endsection
