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
                    <small class="text-muted">Jumlah Jenis Uji</small>
                    <h4 class="m-0">{{ $rows->count() }}</h4>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Total Sampel</small>
                    <h4 class="m-0 text-info">{{ number_format($total_sampel, 0, ',', '.') }}</h4>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Total Nilai Pengujian</small>
                    <h4 class="m-0 text-success">Rp {{ number_format($total_nilai, 0, ',', '.') }}</h4>
                </div></div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header"><strong>Rekap per Kategori</strong></div>
                    <div class="card-body card-datatable table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-center">Jumlah Jenis Uji</th>
                                    <th class="text-end">Total Sampel</th>
                                    <th class="text-end">Total Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($perKategori as $kat => $v)
                                    <tr>
                                        <td>{{ ucfirst($kat) }}</td>
                                        <td class="text-center">{{ $v['jumlah_jenis'] }}</td>
                                        <td class="text-end">{{ number_format($v['total_sampel'], 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($v['total_nilai'], 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><strong>Detail per Jenis Uji</strong></div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Uji</th>
                            <th>Kategori</th>
                            <th>Metode</th>
                            <th>Satuan</th>
                            <th class="text-end">Tarif</th>
                            <th class="text-center">Permohonan</th>
                            <th class="text-end">Total Sampel</th>
                            <th class="text-end">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td>{{ $r['kode'] }}</td>
                                <td>{{ $r['nama'] }}</td>
                                <td><span class="badge bg-label-secondary">{{ $r['kategori'] }}</span></td>
                                <td>{{ $r['metode'] }}</td>
                                <td>{{ $r['satuan'] }}</td>
                                <td class="text-end">Rp {{ number_format($r['tarif'], 0, ',', '.') }}</td>
                                <td class="text-center">{{ $r['jumlah_permohonan'] }}</td>
                                <td class="text-end">{{ $r['total_sampel'] }}</td>
                                <td class="text-end">Rp {{ number_format($r['total_nilai'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">Belum ada data jenis uji</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>$(document).ready(function(){ $('#tbl').DataTable({pageLength:25, order:[[8,'desc']]}); });</script>
@endsection
