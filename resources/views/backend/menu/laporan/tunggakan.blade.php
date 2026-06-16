@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <h5 class="m-0">{{ $title }}</h5>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-download"></i> Export CSV
                </a>
            </div>
            <div class="card-body">
                <small class="text-muted">Snapshot per {{ now()->format('d-m-Y H:i') }} • Menampilkan SKRD dengan status <em>terbit</em> dan <em>kedaluwarsa</em>.</small>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card border-start border-5 border-info">
                    <div class="card-body">
                        <small class="text-muted">Masih ≤ 7 hari ke JT</small>
                        <h4 class="m-0 text-info">{{ $bucket['0-7']->count() }}</h4>
                        <small>Rp {{ number_format($bucket['0-7']->sum('nilai'), 0, ',', '.') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-start border-5 border-warning">
                    <div class="card-body">
                        <small class="text-muted">8 – 30 hari ke JT</small>
                        <h4 class="m-0 text-warning">{{ $bucket['8-30']->count() }}</h4>
                        <small>Rp {{ number_format($bucket['8-30']->sum('nilai'), 0, ',', '.') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-start border-5 border-success">
                    <div class="card-body">
                        <small class="text-muted">&gt; 30 hari ke JT</small>
                        <h4 class="m-0 text-success">{{ $bucket['>30']->count() }}</h4>
                        <small>Rp {{ number_format($bucket['>30']->sum('nilai'), 0, ',', '.') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-start border-5 border-danger">
                    <div class="card-body">
                        <small class="text-muted">Lewat Jatuh Tempo</small>
                        <h4 class="m-0 text-danger">{{ $bucket['lewat_tempo']->count() }}</h4>
                        <small>Rp {{ number_format($bucket['lewat_tempo']->sum('nilai'), 0, ',', '.') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-light d-flex justify-content-between">
            <div><strong>Total tunggakan:</strong> {{ $rows->count() }} SKRD</div>
            <div><strong class="text-danger">Rp {{ number_format($total_tunggakan, 0, ',', '.') }}</strong></div>
        </div>

        <div class="card">
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl">
                    <thead>
                        <tr>
                            <th>Nomor SKRD</th>
                            <th>Layanan</th>
                            <th>Terbit</th>
                            <th>Jatuh Tempo</th>
                            <th class="text-center">Sisa Hari</th>
                            <th>Pemohon</th>
                            <th>Kontak</th>
                            <th>Unit</th>
                            <th class="text-end">Nilai</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td><code>{{ $r['nomor_skrd'] }}</code></td>
                                <td>
                                    @if ($r['layanan'] === 'A')
                                        <span class="badge bg-label-primary">A</span>
                                    @else
                                        <span class="badge bg-label-info">B</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($r['tanggal_terbit'])->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($r['tanggal_jatuh_tempo'])->format('d-m-Y') }}</td>
                                <td class="text-center">
                                    @if ($r['hari_tunggak'] < 0)
                                        <span class="badge bg-label-danger">{{ abs($r['hari_tunggak']) }} hari lewat</span>
                                    @elseif($r['hari_tunggak'] <= 7)
                                        <span class="badge bg-label-warning">{{ $r['hari_tunggak'] }} hari</span>
                                    @else
                                        <span class="badge bg-label-success">{{ $r['hari_tunggak'] }} hari</span>
                                    @endif
                                </td>
                                <td>{{ $r['pemohon'] }}</td>
                                <td>{{ $r['kontak'] }}</td>
                                <td>{{ $r['unit'] }}</td>
                                <td class="text-end">Rp {{ number_format($r['nilai'], 0, ',', '.') }}</td>
                                <td>
                                    @if ($r['status_skrd'] === 'kedaluwarsa')
                                        <span class="badge bg-label-danger">Kedaluwarsa</span>
                                    @else
                                        <span class="badge bg-label-primary">{{ $r['status_skrd'] }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php $routeType = $r['layanan'] === 'A' ? 'sewa' : 'uji'; @endphp
                                    <a href="{{ route('laporan.skrd.cetak', [$routeType, $r['id']]) }}" target="_blank"
                                       class="btn btn-outline-primary btn-sm" title="Cetak SKRD">
                                        <i class="bx bx-printer"></i>
                                    </a>
                                    <a href="{{ route('transaksi-skrd.show', [$routeType, $r['id']]) }}"
                                       class="btn btn-outline-info btn-sm" title="Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="11" class="text-center text-muted">Tidak ada SKRD tertunggak</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>$(document).ready(function(){ $('#tbl').DataTable({pageLength:25, order:[[4,'asc']]}); });</script>
@endsection
