@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header"><h5 class="m-0">{{ $title }}</h5></div>
            <div class="card-body">
                @include('backend.menu.laporan.partials._filter_periode')
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Jumlah Alat</small>
                    <h4 class="m-0">{{ $rows->count() }}</h4>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Jumlah Permohonan</small>
                    <h4 class="m-0 text-primary">{{ $total_permohonan }}</h4>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Total Nilai SKRD</small>
                    <h4 class="m-0 text-success">Rp {{ number_format($total_nilai, 0, ',', '.') }}</h4>
                </div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Alat</th>
                            <th>Jenis</th>
                            <th>Status</th>
                            <th class="text-center">Jml Permohonan</th>
                            <th class="text-center">Dibayar</th>
                            <th class="text-center">Selesai</th>
                            <th class="text-end">Total Jam</th>
                            <th class="text-end">Total KM</th>
                            <th class="text-end">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td>{{ $r['kode'] }}</td>
                                <td>{{ $r['nama'] }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($r['jenis'])) }}</td>
                                <td><span class="badge bg-label-secondary">{{ $r['status'] }}</span></td>
                                <td class="text-center">{{ $r['jumlah_permohonan'] }}</td>
                                <td class="text-center">{{ $r['jumlah_dibayar'] }}</td>
                                <td class="text-center">{{ $r['jumlah_selesai'] }}</td>
                                <td class="text-end">{{ number_format($r['total_jam'], 1, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($r['total_km'], 1, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($r['total_nilai'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted">Belum ada data alat</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>$(document).ready(function(){ $('#tbl').DataTable({pageLength:25, order:[[9,'desc']]}); });</script>
@endsection
